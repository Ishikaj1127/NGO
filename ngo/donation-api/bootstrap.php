<?php

declare(strict_types=1);

// ---------- .env loader ----------
(function () {
    $file = __DIR__ . '/.env';
    if (!is_file($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $key = trim($k);
        $value = trim($v);
        if (strlen($value) >= 2) {
            $quote = $value[0];
            if (($quote === '"' || $quote === "'") && substr($value, -1) === $quote) {
                $value = substr($value, 1, -1);
            }
        }
        $_ENV[$key] = $value;
    }
})();

function env(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
        return (string)$_ENV[$key];
    }
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return (string)$value;
    }
    return $default;
}

// ---------- CORS + security headers ----------
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowedOrigins = array_filter(array_map(
    'trim',
    explode(',', env('ALLOWED_ORIGINS', '') ?? '')
));
if ($origin !== '' && in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
    header('Access-Control-Allow-Headers: Content-Type, X-API-Key, X-Razorpay-Signature');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code($origin === '' || in_array($origin, $allowedOrigins, true) ? 204 : 403);
    exit;
}

foreach (['RAZORPAY_KEY_ID', 'RAZORPAY_KEY_SECRET', 'DB_NAME', 'DB_USER'] as $k) {
    if (!env($k)) {
        http_response_code(500);
        header('Content-Type: application/json');
        exit(json_encode(['error' => "Server misconfigured: $k"]));
    }
}

// ---------- helpers ----------
function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false) json_out(['error' => 'Invalid request body'], 400);
    if (strlen($raw) > 10240) json_out(['error' => 'Payload too large'], 413);
    $d = json_decode($raw ?: '', true);
    if (!is_array($d) && $raw !== '') json_out(['error' => 'Invalid JSON'], 400);
    return is_array($d) ? $d : [];
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env('DB_HOST', '127.0.0.1'),
        env('DB_PORT', '3307'),
        env('DB_NAME')
    );
    try {
        $pdo = new PDO($dsn, env('DB_USER'), env('DB_PASS', ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        json_out(['error' => 'Service temporarily unavailable'], 503);
    }
    return $pdo;
}

function rate_limit(int $max = 10, int $windowSec = 900): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $now = time();
    $pdo = db();
    $lockName = 'rate_limit:' . hash('sha256', $ip);
    $lock = $pdo->prepare('SELECT GET_LOCK(?, 3)');
    $lock->execute([$lockName]);
    if ((int)$lock->fetchColumn() !== 1) {
        json_out(['error' => 'Service temporarily unavailable'], 503);
    }
    try {
        $pdo->prepare('DELETE FROM rate_limit WHERE ts < ?')->execute([$now - $windowSec]);
        $st = $pdo->prepare('SELECT COUNT(*) FROM rate_limit WHERE ip = ?');
        $st->execute([$ip]);
        if ((int)$st->fetchColumn() >= $max) json_out(['error' => 'Too many requests'], 429);
        $pdo->prepare('INSERT INTO rate_limit (ip, ts) VALUES (?, ?)')->execute([$ip, $now]);
    } finally {
        $pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$lockName]);
    }
}

function razorpay_create_order(int $amountPaise, array $notes): array
{
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    if ($ch === false) {
        error_log('Razorpay cURL initialization failed');
        json_out(['error' => 'Could not create payment order'], 502);
    }
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_USERPWD => env('RAZORPAY_KEY_ID') . ':' . env('RAZORPAY_KEY_SECRET'),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode(['amount' => $amountPaise, 'currency' => 'INR', 'notes' => $notes]),
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    if ($res === false) {
        error_log('Razorpay order request failed: ' . $curlError);
        json_out(['error' => 'Could not create payment order'], 502);
    }
    $data = json_decode((string)$res, true);
    if ($code !== 200 || !isset($data['id'])) {
        error_log('Razorpay order error: ' . $res);
        json_out(['error' => 'Could not create payment order'], 502);
    }
    return $data;
}

// Idempotent: safe to call from both /verify and the webhook. Row lock prevents double-processing.
function mark_paid(string $orderId, string $paymentId): ?array
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $st = $pdo->prepare('SELECT * FROM donations WHERE razorpay_order_id = ? FOR UPDATE');
        $st->execute([$orderId]);
        $row = $st->fetch();
        if (!$row) {
            $pdo->rollBack();
            return null;
        }
        if ($row['status'] !== 'paid') {
            $receipt = sprintf('DON-%s-%06d', date('Y'), $row['id']);
            $pdo->prepare("UPDATE donations SET status='paid', razorpay_payment_id=?, receipt_no=?, paid_at=NOW() WHERE id=?")
                ->execute([$paymentId, $receipt, $row['id']]);
            $st->execute([$orderId]);
            $row = $st->fetch();
        }
        $pdo->commit();
        return $row;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function mark_failed(string $orderId, string $paymentId): void
{
    db()->prepare("UPDATE donations SET status='failed', razorpay_payment_id=? WHERE razorpay_order_id=? AND status='created'")
        ->execute([$paymentId, $orderId]);
}

function require_admin(): void
{
    if (!hash_equals((string)env('ADMIN_API_KEY'), $_SERVER['HTTP_X_API_KEY'] ?? '')) json_out(['error' => 'Unauthorized'], 401);
}
