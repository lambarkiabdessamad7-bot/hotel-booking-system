<?php

require_once "../includes/db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once "../vendor/autoload.php";

$pageTitle = "Forgot Password";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "danger";

    } else {

        // Search admin by email
        $stmt = $pdo->prepare("
            SELECT id, username, email
            FROM admins
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        /*
         * Security:
         * We don't reveal whether the email exists or not.
         */
        if ($admin) {

            // Generate 6-digit verification code
            $code = (string) random_int(100000, 999999);

            // Code valid for 10 minutes
            $expiresAt = date("Y-m-d H:i:s", time() + 600);

            // Delete previous codes for this admin
            $delete = $pdo->prepare("
                DELETE FROM admin_password_resets
                WHERE admin_id = ?
            ");

            $delete->execute([$admin["id"]]);

            // Save new code
            $insert = $pdo->prepare("
                INSERT INTO admin_password_resets
                (
                    admin_id,
                    email,
                    code,
                    expires_at
                )
                VALUES (?, ?, ?, ?)
            ");

            $insert->execute([
                $admin["id"],
                $admin["email"],
                $code,
                $expiresAt
            ]);

            // Send email
            $mail = new PHPMailer(true);

            try {

                $mail->isSMTP();

                $mail->Host = "smtp.gmail.com";
                $mail->SMTPAuth = true;

                /*
                 * CHANGE THESE
                 */
                $mail->Username = "YOUR_EMAIL@gmail.com";
                $mail->Password = "YOUR_APP_PASSWORD";

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Sender
                $mail->setFrom(
                    "YOUR_EMAIL@gmail.com",
                    "Hotel Admin"
                );

                // Receiver
                $mail->addAddress($admin["email"]);

                // Email format
                $mail->isHTML(true);

                $mail->Subject = "Hotel Admin - Password Reset Code";

                $mail->Body = "
                    <div style='
                        font-family: Arial, sans-serif;
                        max-width: 600px;
                        margin: auto;
                        padding: 30px;
                        background: #f8f9fa;
                        border-radius: 15px;
                    '>

                        <h2 style='color:#d9a928;'>
                            Hotel Admin
                        </h2>

                        <p>
                            Hello <strong>"
                            . htmlspecialchars(
                                $admin["username"],
                                ENT_QUOTES,
                                "UTF-8"
                            )
                            . "</strong>,
                        </p>

                        <p>
                            We received a request to reset your admin password.
                        </p>

                        <p>
                            Your verification code is:
                        </p>

                        <div style='
                            font-size: 32px;
                            font-weight: bold;
                            letter-spacing: 8px;
                            text-align: center;
                            padding: 20px;
                            margin: 20px 0;
                            background: #ffffff;
                            border-radius: 12px;
                            color: #d9a928;
                        '>
                            $code
                        </div>

                        <p>
                            This code will expire in
                            <strong>10 minutes</strong>.
                        </p>

                        <p style='color:#777;'>
                            If you did not request a password reset,
                            you can safely ignore this email.
                        </p>

                    </div>
                ";

                $mail->AltBody =
                    "Your Hotel Admin password reset code is: " . $code;

                $mail->send();

                /*
                 * Save admin email temporarily in session
                 * for the verification step.
                 */
                session_start();

                $_SESSION["admin_reset_email"] = $admin["email"];

                header("Location: verify-code.php");
                exit;

            } catch (Exception $e) {

                // Remove code if email sending failed
                $delete = $pdo->prepare("
                    DELETE FROM admin_password_resets
                    WHERE admin_id = ?
                ");

                $delete->execute([$admin["id"]]);

                $message = "Unable to send the verification email. Please try again.";
                $messageType = "danger";
            }

        } else {

            /*
             * Same response whether email exists or not.
             */
            $message = "If that email is registered, a verification code has been sent.";
            $messageType = "success";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8") ?>
        | Hotel Admin
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Poppins", sans-serif;

            background:
                radial-gradient(
                    circle at 20% 20%,
                    rgba(255, 193, 7, 0.35),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #fff8df,
                    #f3f4f6
                );

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 25px;
        }

        .forgot-card {
            width: 100%;
            max-width: 470px;

            background: rgba(255,255,255,0.96);

            border-radius: 28px;

            padding: 45px 40px;

            box-shadow:
                0 25px 70px rgba(15,23,42,0.15);

            text-align: center;
        }

        .logo-icon {
            width: 80px;
            height: 80px;

            margin: 0 auto 20px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #f5c400,
                    #d89d00
                );

            color: white;

            font-size: 32px;

            box-shadow:
                0 12px 30px rgba(217,169,40,0.35);
        }

        .forgot-card h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            text-align: left;

            font-weight: 600;
            color: #172033;

            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;

            left: 17px;
            top: 50%;

            transform: translateY(-50%);

            color: #d9a928;
        }

        .form-control {
            height: 54px;

            border-radius: 13px;

            border: 1px solid #d6dbe4;

            padding-left: 48px;

            font-family: "Poppins", sans-serif;

            box-shadow: none;
        }

        .form-control:focus {
            border-color: #d9a928;

            box-shadow:
                0 0 0 4px rgba(217,169,40,0.12);
        }

        .btn-send {
            width: 100%;

            height: 54px;

            border: none;

            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    #ffc107,
                    #e0a800
                );

            color: #111827;

            font-weight: 700;

            font-size: 15px;

            margin-top: 20px;

            transition: 0.3s;
        }

        .btn-send:hover {
            transform: translateY(-2px);

            box-shadow:
                0 10px 25px rgba(217,169,40,0.3);
        }

        .back-login {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin-top: 25px;

            color: #64748b;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;
        }

        .back-login:hover {
            color: #d9a928;
        }

        .alert {
            border-radius: 12px;

            font-size: 14px;
        }

    </style>

</head>

<body>

    <div class="forgot-card">

        <div class="logo-icon">
            <i class="fa-solid fa-key"></i>
        </div>

        <h1>
            Forgot Password?
        </h1>

        <p class="subtitle">
            Enter your admin email to receive a verification code.
        </p>


        <?php if ($message !== ""): ?>

            <div class="alert alert-<?= $messageType ?>">
                <?= htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Admin Email
                </label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your admin email"
                        required
                        autocomplete="email"
                    >

                </div>

            </div>


            <button
                type="submit"
                class="btn-send"
            >

                <i class="fa-solid fa-paper-plane me-2"></i>

                Send Verification Code

            </button>

        </form>


        <a
            href="login.php"
            class="back-login"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Login

        </a>

    </div>

</body>

</html>