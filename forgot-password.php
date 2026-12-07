<?php

require_once "includes/security_headers.php";
require_once "includes/session_init.php";

require_once "includes/db.php";
require_once "includes/csrf.php";
require_once "includes/rate_limit.php";
require_once "vendor/autoload.php";

$stmt = $pdo->prepare("
DELETE FROM password_resets
WHERE expires_at < NOW()
");
$stmt->execute();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if (isset($_POST["send_code"])) {

    if (!csrf_valid()) {

        $message = "<div class='alert alert-danger'>
            Your session has expired. Please refresh the page and try again.
        </div>";

    } else {

    $email = strtolower(trim($_POST["email"]));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<div class='alert alert-danger'>
            Please enter a valid email address.
        </div>";

    } else {

    $rateKey = "forgot_password:" . strtolower($email) . ":" . client_ip();
    $limit = rate_limit_check($rateKey, 5, 900);

    if (!$limit["allowed"]) {

        $minutes = (int) ceil($limit["retry_after"] / 60);

        $message = "<div class='alert alert-danger'>
            Too many requests. Please try again in {$minutes} minute(s).
        </div>";

    } else {

    rate_limit_hit($rateKey, 5, 900);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() == 1) {

        $code = random_int(100000, 999999);

        $expires = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);

        $stmt = $pdo->prepare("INSERT INTO password_resets(email,code,expires_at) VALUES(?,?,?)");
        $stmt->execute([$email,$code,$expires]);

        $mail = new PHPMailer(true);

        $mailConfig = require "includes/mail_config.php";

        try{

            $mail->isSMTP();
            $mail->Host = $mailConfig["host"];
            $mail->SMTPAuth = true;
            $mail->Username = $mailConfig["username"];
            $mail->Password = $mailConfig["password"];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $mailConfig["port"];

            $mail->setFrom($mailConfig["from_email"], $mailConfig["from_name"]);
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Hotel Booking - Password Reset";

            $mail->Body = "
            <div style='font-family:Arial;padding:30px;background:#f4f4f4'>
                <div style='max-width:500px;margin:auto;background:white;padding:30px;border-radius:15px'>

                    <h2 style='color:#f4b400;text-align:center'>
                        Hotel Booking
                    </h2>

                    <p>Hello,</p>

                    <p>You requested to reset your password.</p>

                    <p style='text-align:center;font-size:35px;
                    font-weight:bold;
                    letter-spacing:8px;
                    color:#f4b400'>
                        $code
                    </p>

                    <p style='text-align:center'>
                        This code will expire in <b>10 minutes</b>.
                    </p>

                    <hr>

                    <small>
                    If you didn't request a password reset, please ignore this email.
                    </small>

                </div>
            </div>";

            $mail->send();

            $_SESSION["reset_email"] = $email;

            header("Location: verify-code.php");
            exit();

        }catch(Exception $e){

            error_log("Password reset email failed for {$email}: " . $mail->ErrorInfo);

            $message="<div class='alert alert-danger'>
            We couldn't send the reset email right now. Please try again shortly.
            </div>";

        }

    }else{

        $message="<div class='alert alert-success'>
        If that email is registered, a verification code has been sent.
        </div>";

    }

    }

    }

    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="Reset your password by requesting a verification code by email.">
<title>Forgot Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
}

body{

   background:
    linear-gradient(rgba(15,23,42,.75),rgba(15,23,42,.75)),
    url("assets/images/hotel-bg.jpg");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    min-height:100vh;
display:flex;
justify-content:center;
align-items:center;

}

.card{

width:550px;
height: 600px; ;
border:none;
border-radius:20px;
padding:50px;
box-shadow:0 20px 50px rgba(0,0,0,.35);

}

.icon{

width:90px;
height:90px;
background:#ffc107;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
margin:auto;
font-size:40px;
color:white;

}

.title{

text-align:center;
font-size:30px;
font-weight:bold;
margin-top:20px;

}

.subtitle{

text-align:center;
color:#777;
margin-bottom:30px;

}

.form-control{

height:55px;
border-radius:12px;
font-size:16px;

}

.form-control:focus{

box-shadow:none;
border-color:#ffc107;

}

.btn-warning{

height:55px;
font-size:18px;
font-weight:bold;
border-radius:12px;
transition:.3s;

}

.btn-warning:hover{

transform:translateY(-2px);

}

.back{

text-align:center;
margin-top:20px;

}

.back a{

text-decoration:none;

}

</style>

</head>

<body>

<div class="card">

<div class="icon">

<i class="fa-solid fa-envelope"></i>

</div>

<div class="title">

Forgot Password

</div>

<div class="subtitle">

Enter your email to receive your verification code.

</div>

<?= $message ?>

<form method="POST">

<?= csrf_field() ?>

<div class="mb-3">

<label class="form-label">

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<button
type="submit"
name="send_code"
class="btn btn-warning w-100">

<i class="fa-solid fa-paper-plane"></i>

Send Verification Code

</button>

</form>

<div class="back">

<a href="login.php">

<i class="fa-solid fa-arrow-left"></i>

Back to Login

</a>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/ux-enhancements.js"></script>

</body>

</html>