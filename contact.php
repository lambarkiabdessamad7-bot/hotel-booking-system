<?php
require_once "includes/scroll.php";
require_once "includes/security_headers.php";
require_once "includes/session_init.php";
require_once "includes/db.php";
require_once "includes/csrf.php";
require_once "includes/rate_limit.php";

$pageTitle = "Contact Us | Hotel Booking";
$pageDescription = "Get in touch with our team - address, phone, email, and a contact form.";

require_once "includes/header.php";
require_once "includes/navbar.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid()) {

        $error = "Your session has expired. Please refresh the page and try again.";

    } else {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (mb_strlen($message) > 5000) {

        $error = "Your message is too long.";

    } else {

        $rateKey = "contact_form:" . client_ip();
        $limit = rate_limit_check($rateKey, 5, 900);

        if (!$limit["allowed"]) {

            $minutes = (int) ceil($limit["retry_after"] / 60);
            $error = "You've sent several messages recently. Please try again in {$minutes} minute(s).";

        } else {

            rate_limit_hit($rateKey, 5, 900);

            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$name, $email, $subject, $message]);

            $success = "Thank you - your message has been sent. We'll get back to you soon.";
        }
    }

    }
}

?>

<section class="rooms-hero">

    <div class="container">

        <div class="hero-content">

            <span class="hero-subtitle">
                GET IN TOUCH
            </span>

            <h1>
                Contact Us
            </h1>

            <p>
                We'd love to hear from you. Reach out with any questions about
                your stay, a reservation, or anything else.
            </p>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <div class="row g-4 mb-5">

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-solid fa-location-dot"></i>
                    <h5>Our Address</h5>
                    <p>123 Ocean Boulevard,<br>Marrakesh, Morocco 40000</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-solid fa-phone"></i>
                    <h5>Phone Number</h5>
                    <p>
                        <a href="tel:+212500000000">+212 5 00 00 00 00</a><br>
                        <a href="tel:+212600000000">+212 6 00 00 00 00</a>
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-solid fa-envelope"></i>
                    <h5>Email Address</h5>
                    <p>
                        <a href="mailto:info@hotelbooking.com">info@hotelbooking.com</a><br>
                        <a href="mailto:reservations@hotelbooking.com">reservations@hotelbooking.com</a>
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-solid fa-clock"></i>
                    <h5>Reception Hours</h5>
                    <p>Open 24/7<br>Front desk always staffed</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-solid fa-utensils"></i>
                    <h5>Restaurant Hours</h5>
                    <p>Breakfast: 7:00 – 10:30<br>Dinner: 19:00 – 23:00</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-box">
                    <i class="fa-brands fa-whatsapp"></i>
                    <h5>WhatsApp</h5>
                    <p><a href="https://wa.me/212600000000" target="_blank" rel="noopener">+212 6 00 00 00 00</a></p>
                </div>
            </div>

        </div>

        <div class="row g-5 align-items-stretch">

            <div class="col-lg-6">

                <div class="contact-form-box h-100">

                    <span class="section-title">
                        SEND A MESSAGE
                    </span>

                    <h2 class="mb-3">
                        We'll Get Back To You
                    </h2>

                    <p class="text-muted mb-4">
                        Fill in the form below and our team will get back to
                        you as soon as possible.
                    </p>

                    <?php if ($error !== ""): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <?php if ($success !== ""): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST">

                        <?= csrf_field() ?>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="contactName" class="form-label fw-semibold">Full Name</label>
                                <input type="text" id="contactName" name="name" class="form-control" placeholder="Your name" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="contactEmail" class="form-label fw-semibold">Email Address</label>
                                <input type="email" id="contactEmail" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label for="contactSubject" class="form-label fw-semibold">Subject</label>
                            <input type="text" id="contactSubject" name="subject" class="form-control" placeholder="How can we help?" value="<?= htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="contactMessage" class="form-label fw-semibold">Message</label>
                            <textarea id="contactMessage" name="message" class="form-control" rows="5" placeholder="Write your message here..." required><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100">
                            <i class="fa-solid fa-paper-plane me-2"></i>
                            Send Message
                        </button>

                    </form>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="map-box h-100">

                    <iframe
                        src="https://maps.google.com/maps?q=Marrakesh%2C%20Morocco&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;min-height:420px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Hotel location map">
                    </iframe>

                </div>

            </div>

        </div>

    </div>

</section>

<style>

.section-title{
    display:inline-block;
    color:#c9a227;
    font-size:15px;
    font-weight:700;
    letter-spacing:3px;
    margin-bottom:15px;
}

.contact-info-box{
    background:#fff;
    border-radius:18px;
    padding:30px 25px;
    height:100%;
    box-shadow:0 10px 30px rgba(17,24,39,.08);
    transition:.3s;
}

.contact-info-box:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 45px rgba(17,24,39,.14);
}

.contact-info-box i{
    width:55px;
    height:55px;
    border-radius:50%;
    background:linear-gradient(135deg,#f5c94a,#b8912c);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    margin-bottom:18px;
}

.contact-info-box h5{
    font-weight:700;
    margin-bottom:8px;
}

.contact-info-box p{
    color:#6b7280;
    margin:0;
    line-height:1.7;
}

.contact-info-box a{
    color:#6b7280;
}

.contact-info-box a:hover{
    color:#b8912c;
}

.contact-form-box{
    background:#fff;
    border-radius:20px;
    padding:40px;
    box-shadow:0 10px 30px rgba(17,24,39,.08);
}

.map-box{
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(17,24,39,.08);
    min-height:420px;
}

@media(max-width:768px){

    .contact-form-box{
        padding:25px;
    }

}

</style>

<?php require_once "includes/footer.php"; ?>
