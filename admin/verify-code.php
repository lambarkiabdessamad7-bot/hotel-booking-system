<?php

session_start();

require_once "../includes/db.php";

$pageTitle = "Verify Code";

$message = "";
$messageType = "";

// Make sure admin requested a password reset
if (!isset($_SESSION["admin_reset_email"])) {
    header("Location: forgot-password.php");
    exit;
}

$email = $_SESSION["admin_reset_email"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $code = trim($_POST["code"] ?? "");

    // Validate code format
    if (!preg_match('/^\d{6}$/', $code)) {

        $message = "Please enter a valid 6-digit verification code.";
        $messageType = "danger";

    } else {

        // Get latest reset code
        $stmt = $pdo->prepare("
            SELECT *
            FROM admin_password_resets
            WHERE email = ?
            ORDER BY id DESC
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $reset = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reset) {

            $message = "Verification code not found. Please request a new code.";
            $messageType = "danger";

        } elseif ($reset["code"] !== $code) {

            $message = "Incorrect verification code.";
            $messageType = "danger";

        } elseif (strtotime($reset["expires_at"]) < time()) {

            $message = "This verification code has expired. Please request a new one.";
            $messageType = "danger";

        } else {

            // Code is correct
            $_SESSION["admin_reset_verified"] = true;
            $_SESSION["admin_reset_admin_id"] = (int) $reset["admin_id"];

            // Redirect to password reset page
            header("Location: reset-password.php");
            exit;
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

        .verify-card {
            width: 100%;
            max-width: 470px;

            background: rgba(255,255,255,0.97);

            border-radius: 28px;

            padding: 45px 40px;

            text-align: center;

            box-shadow:
                0 25px 70px rgba(15,23,42,0.15);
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

            font-size: 30px;

            box-shadow:
                0 12px 30px rgba(217,169,40,0.35);
        }

        h1 {
            font-size: 30px;
            font-weight: 700;

            color: #0f172a;

            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;

            font-size: 14px;

            line-height: 1.7;

            margin-bottom: 25px;
        }

        .email {
            font-weight: 600;
            color: #d19b00;
            word-break: break-all;
        }

        .code-input {
            width: 100%;

            height: 65px;

            border: 1px solid #d6dbe4;

            border-radius: 14px;

            text-align: center;

            font-size: 28px;

            font-weight: 700;

            letter-spacing: 10px;

            color: #172033;

            outline: none;
        }

        .code-input:focus {
            border-color: #d9a928;

            box-shadow:
                0 0 0 4px rgba(217,169,40,0.12);
        }

        .btn-verify {
            width: 100%;

            height: 54px;

            border: none;

            border-radius: 13px;

            margin-top: 20px;

            background:
                linear-gradient(
                    135deg,
                    #ffc107,
                    #e0a800
                );

            color: #111827;

            font-weight: 700;

            font-size: 15px;

            transition: .3s;
        }

        .btn-verify:hover {
            transform: translateY(-2px);

            box-shadow:
                0 10px 25px rgba(217,169,40,0.3);
        }

        .back-link {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin-top: 25px;

            color: #64748b;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;
        }

        .back-link:hover {
            color: #d9a928;
        }

        .alert {
            border-radius: 12px;

            font-size: 14px;
        }

    </style>

</head>

<body>

    <div class="verify-card">

        <div class="logo-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <h1>
            Verify Code
        </h1>

        <p class="subtitle">

            We sent a 6-digit verification code to:

            <br>

            <span class="email">
                <?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>
            </span>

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

            <input
                type="text"
                name="code"
                class="code-input"
                placeholder="000000"
                maxlength="6"
                minlength="6"
                pattern="[0-9]{6}"
                inputmode="numeric"
                autocomplete="one-time-code"
                required
            >


            <button
                type="submit"
                class="btn-verify"
            >

                <i class="fa-solid fa-check me-2"></i>

                Verify Code

            </button>

        </form>


        <a
            href="forgot-password.php"
            class="back-link"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Request a new code

        </a>

    </div>

</body>

</html>