<?php

declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

// (Security + CORS headers are now sent from bootstrap.php, before any config check can fail.)

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
// Work from inside any subfolder (e.g. /donation-api/): strip that folder, and a literal /index.php if present.
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
if (str_starts_with($path, '/index.php')) $path = substr($path, strlen('/index.php'));
$path = rtrim($path, '/') ?: '/';

switch ("$method $path") {

    case 'GET /health':
        json_out(['ok' => true]);

        // Step 1: create order -> website opens Razorpay Checkout with the result
    case 'POST /api/donations/order':
        rate_limit();
        $b = json_body();
        $name = trim((string)($b['name'] ?? ''));
        $email = strtolower(trim((string)($b['email'] ?? '')));
        $phone = isset($b['phone']) ? trim((string)$b['phone']) : null;
        $pan = isset($b['pan']) && $b['pan'] !== '' ? strtoupper(trim((string)$b['pan'])) : null;
        $purpose = isset($b['purpose']) ? substr(trim((string)$b['purpose']), 0, 100) : null;
        $rupees = is_numeric($b['amount'] ?? null) ? (float)$b['amount'] : 0.0;
        $min = (float)env('MIN_DONATION_INR', '100');

        $errors = [];
        if (mb_strlen($name) < 2) $errors[] = 'name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'valid email is required';
        if ($phone && !preg_match('/^\+?[0-9]{10,13}$/', $phone)) $errors[] = 'phone looks invalid';
        if ($pan && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) $errors[] = 'PAN looks invalid';
        if ($rupees < $min) $errors[] = "amount must be at least ₹$min";
        if ($rupees > 10000000) $errors[] = 'amount too large';
        if (abs(($rupees * 100) - round($rupees * 100)) > 0.0001) $errors[] = 'amount has more than two decimal places';
        if ($errors) json_out(['errors' => $errors], 400);

        $rupees = round($rupees, 2);
        $razorpayAmount = (int)round($rupees * 100);
        $order = razorpay_create_order($razorpayAmount, ['purpose' => $purpose ?: 'General donation', 'donor' => mb_substr($name, 0, 60)]);
        db()->prepare('INSERT INTO donations (donor_name,email,phone,pan,amount_paise,currency,purpose,razorpay_order_id) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$name, $email, $phone ?: null, $pan, $rupees, 'INR', $purpose, $order['id']]);
        json_out(['order_id' => $order['id'], 'amount' => $rupees, 'currency' => 'INR', 'key_id' => env('RAZORPAY_KEY_ID')], 201);

        // Step 2: verify the signature Razorpay Checkout returns (instant confirmation for the donor)
    case 'POST /api/donations/verify':
        rate_limit();
        $b = json_body();
        $oid = (string)($b['razorpay_order_id'] ?? '');
        $pid = (string)($b['razorpay_payment_id'] ?? '');
        $sig = (string)($b['razorpay_signature'] ?? '');
        if (!$oid || !$pid || !$sig) json_out(['error' => 'Missing fields'], 400);
        $expected = hash_hmac('sha256', "$oid|$pid", env('RAZORPAY_KEY_SECRET'));
        if (!hash_equals($expected, $sig)) json_out(['error' => 'Invalid signature'], 400);
        $row = mark_paid($oid, $pid);
        if (!$row) json_out(['error' => 'Unknown order'], 404);
        // TODO: send thank-you / receipt email here (mail(), PHPMailer, SES, etc.)
        json_out(['status' => $row['status'], 'receipt_no' => $row['receipt_no'], 'amount' => (float)$row['amount_paise']]);

        // Source of truth: Razorpay -> server webhook
    case 'POST /api/webhooks/razorpay':
        $raw = file_get_contents('php://input');
        if ($raw === false) {
            http_response_code(400);
            exit('Invalid request body');
        }
        $sig = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
        if (!hash_equals(hash_hmac('sha256', $raw, env('RAZORPAY_WEBHOOK_SECRET')), $sig)) {
            http_response_code(400);
            exit('Invalid signature');
        }
        $event = json_decode($raw, true) ?: [];
        $p = $event['payload']['payment']['entity'] ?? null;
        if ($p && !empty($p['order_id'])) {
            $type = $event['event'] ?? '';
            if ($type === 'payment.captured' || $type === 'order.paid') mark_paid($p['order_id'], $p['id']);
            elseif ($type === 'payment.failed') mark_failed($p['order_id'], $p['id']);
        }
        http_response_code(200);
        exit('ok');

        // ---------- Admin ----------
    case 'GET /api/admin/donations':
        require_admin();
        $limit = min(max((int)($_GET['limit'] ?? 50), 1), 500);
        $offset = max((int)($_GET['offset'] ?? 0), 0);
        $status = $_GET['status'] ?? '';
        if ($status !== '' && !in_array($status, ['created', 'paid', 'failed'], true)) json_out(['error' => 'Invalid status'], 400);
        $sql = 'SELECT * FROM donations' . ($status !== '' ? ' WHERE status = :status' : '') . ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
        $st = db()->prepare($sql);
        if ($status !== '') $st->bindValue(':status', $status);
        $st->bindValue(':limit', $limit, PDO::PARAM_INT);
        $st->bindValue(':offset', $offset, PDO::PARAM_INT);
        $st->execute();
        json_out($st->fetchAll());

    case 'GET /api/admin/summary':
        require_admin();
        json_out(db()->query("SELECT COUNT(*) AS paid_count, COALESCE(SUM(amount_paise),0) AS total_inr FROM donations WHERE status='paid'")->fetch());

    case 'GET /api/admin/donations.csv':
        require_admin();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="donations.csv"');
        $out = fopen('php://output', 'w');
        $cols = ['receipt_no', 'donor_name', 'email', 'phone', 'pan', 'amount_paise', 'purpose', 'razorpay_payment_id', 'paid_at'];
        fputcsv($out, $cols);
        foreach (db()->query("SELECT * FROM donations WHERE status='paid' ORDER BY id") as $r) {
            fputcsv($out, array_map(fn($c) => $r[$c], $cols));
        }
        exit;

    default:
        json_out(['error' => 'Not found'], 404);
}
