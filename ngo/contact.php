<?php
$contactStatus = null;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $firstName = trim((string)($_POST['firstName'] ?? ''));
    $surname = trim((string)($_POST['surname'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $country = trim((string)($_POST['country'] ?? ''));
    $city = trim((string)($_POST['city'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $zip = trim((string)($_POST['zip'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if (strlen($firstName) < 2 || strlen($surname) < 1 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) {
        $contactStatus = ['type' => 'error', 'text' => 'Please complete the required fields with a valid email address.'];
    } else {
        $recipient = 'info@hopefoundation.org';
        $envFile = __DIR__ . '/donation-api/.env';
        if (is_file($envFile)) {
            foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
                [$key, $value] = array_map('trim', explode('=', $line, 2));
                if ($key === 'CONTACT_EMAIL' && $value !== '') $recipient = trim($value, "\"'");
            }
        }
        $subject = 'Website contact from ' . $firstName . ' ' . $surname;
        $body = "Name: $firstName $surname\nEmail: $email\nCountry: $country\nCity: $city\nAddress: $address\nZip: $zip\n\nMessage:\n$message\n";
        $headers = "From: Website <no-reply@hopefoundation.org>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        if (@mail($recipient, $subject, $body, $headers)) {
            $contactStatus = ['type' => 'success', 'text' => 'Thank you. Your message has been sent.'];
        } else {
            $contactStatus = ['type' => 'error', 'text' => 'The email service is temporarily unavailable. Please email us directly.'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="css/contact.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <header class="contact-hero">
        <div class="container hero-content">
            <h1>Contact</h1>
        </div>
    </header>
    <section class="contact-info-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-regular fa-paper-plane"></i>
                        </div>
                        <h3>Reach Out Easily</h3>
                        <p>Have a question or want to learn more? We are always happy to hear from you.</p>
                        <a href="mailto:info@hopefoundation.org">info@hopefoundation.org</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <h3>General Info</h3>
                        <p>Contact our team for general enquiries, information, and assistance.</p>
                        <a href="mailto:info@hopefoundation.org">info@hopefoundation.org</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <h3>Who We Are</h3>
                        <p>Connect with us to discover our community, services, and activities.</p>
                        <a href="mailto:info@hopefoundation.org">info@hopefoundation.org</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-form-section">
        <div class="container">
            <div class="row d-flex justify-content-center g-5">
                <div class="col-lg-9">
                    <div class="form-heading">
                        <p class="section-eyebrow">REACH OUT AND CONNECT</p>
                        <h2>Let's Stay in Touch</h2>
                        <p>Fill in the details below and our team will get back to you.</p>
                    </div>
                    <div class="form-steps">
                        <div class="form-step active">
                            <span class="step-number">1</span>
                            <span>Personal Informations</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="form-step">
                            <span class="step-number">2</span>
                            <span>Service Requested</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="form-step">
                            <span class="step-number">3</span>
                            <span>Contact Informations</span>
                        </div>
                    </div>
                    <?php if ($contactStatus): ?>
                        <div class="alert alert-<?= $contactStatus['type'] === 'success' ? 'success' : 'danger' ?>" role="alert">
                            <?= htmlspecialchars($contactStatus['text']) ?>
                        </div>
                    <?php endif; ?>
                    <form class="contact-form" action="contact.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="firstName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Your name" required>
                            </div>
                            <div class="col-md-4">
                                <label for="surname" class="form-label">Surname</label>
                                <input type="text" class="form-control" id="surname" name="surname" placeholder="Your surname" required>
                            </div>
                            <div class="col-md-4">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Your email address" required>
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Your country</label>
                                <select class="form-select" id="country" name="country" required>
                                    <option value="" selected disabled>Select your country</option>
                                    <option value="India">India</option>
                                    <option value="Thailand">Thailand</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6"><label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="Your city">
                            </div>
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="Your address">
                            </div>
                            <div class="col-md-6">
                                <label for="zip" class="form-label">Zip Code</label>
                                <input type="text" class="form-control" id="zip" name="zip" placeholder="Your zip code">
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn temple-btn">Next<i class="fa-solid fa-arrow-right ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <section class="team-section">
        <div class="container-fluid px-lg-5">
            <div class="row g-0 team-row">
                <div class="col-lg-4">
                    <div class="team-card team-card-orange">
                        <div class="team-image-wrap">
                            <img src="static/5.jpg" alt="Meditation and mindfulness" class="team-image">
                        </div>
                        <h3>Nopawan Poolsawat</h3>
                        <p class="team-description">Dedicated to helping people discover peace, mindfulness, and balance through our community and spiritual practices.</p>
                        <a href="mailto:hello@buddhisttemple.com" class="btn team-btn-dark">Contact Me</i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-center-image">
                        <img src="static/3.jpg" alt="Buddha statue" class="center-buddha-image">
                        <div class="center-image-overlay"></div>
                        <div class="center-image-text">
                            <p>TOGETHER WE GROW</p>
                            <h2>One Team,<br>One Dream</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-card team-card-beige">
                        <div class="team-image-wrap">
                            <img src="static/2.jpg" alt="Woman practising meditation" class="team-image">
                        </div>
                        <h3>Thanya Surisiri</h3>
                        <p class="team-description">Passionate about creating meaningful connections and guiding others toward a calmer, more mindful life.</p>
                        <a href="mailto:info@buddhisttemple.com" class="btn team-btn-dark">Contact Me</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="connect-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <p class="section-eyebrow">FOSTERING CONNECTIONS</p>
                    <h2 class="connect-heading">Reach Out and Connect<br>with Us Now</h2>
                    <p class="connect-description">We value every connection. Whether you have a question or need assistance, we are here to help you find the information you need.</p>
                    <div class="accordion temple-accordion" id="contactAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#responseOne" aria-expanded="true" aria-controls="responseOne"><span>01</span>Prompt Responses</button></h3>
                            <div id="responseOne" class="accordion-collapse collapse show" data-bs-parent="#contactAccordion">
                                <div class="accordion-body">
                                    Our team strives to respond to your questions and enquiries as quickly as possible.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#responseTwo" aria-expanded="false" aria-controls="responseTwo"><span>02</span>Customer-Centric Support</button></h3>
                            <div id="responseTwo" class="accordion-collapse collapse" data-bs-parent="#contactAccordion">
                                <div class="accordion-body">
                                    We listen carefully to your needs and provide thoughtful guidance and helpful information.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#responseThree" aria-expanded="false" aria-controls="responseThree"><span>03</span>Open Collaboration</button></h3>
                            <div id="responseThree" class="accordion-collapse collapse" data-bs-parent="#contactAccordion">
                                <div class="accordion-body">
                                    We welcome ideas, partnerships, and opportunities to work together for the benefit of our community.
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="#contact-form" class="btn temple-btn price-btn">VIEW PRICES<i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <div class="row g-3 stats-row">
                        <div class="col-sm-6">
                            <div class="stat-card">
                                <h3>96<span>%</span></h3>
                                <p>Wisdom and Inner Peace</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="stat-card">
                                <h3>87<span>%</span></h3>
                                <p>Mindful Living Essentials</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="map-container">
                        <iframe title="Map location" src="https://maps.google.com/maps?q=Delhi%20India&t=&z=11&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>