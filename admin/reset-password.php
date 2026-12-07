<?php

session_start();

require_once "../includes/db.php";

$pageTitle = "Reset Password";

$message = "";
$messageType = "";

// Make sure the verification code was successfully verified
if (
    !isset($_SESSION["admin_reset_verified"]) ||
    $_SESSION["admin_reset_verified"] !== true ||
    !isset($_SESSION["admin_reset_admin_id"])
) {
    header("Location: forgot-password.php");
    exit;
}

$adminId = (int) $_SESSION["admin_reset_admin_id"];


// Check that admin still exists
$stmt = $pdo->prepare("
    SELECT id, username, email
    FROM admins
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$adminId]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {

    unset(
        $_SESSION["admin_reset_verified"],
        $_SESSION["admin_reset_admin_id"],
        $_SESSION["admin_reset_email"]
    );

    header("Location: forgot-password.php");
    exit;
}


// Handle password reset
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    // Check password length
    if (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $messageType = "danger";

    }

    // Check password confirmation
    elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";
        $messageType = "danger";

    }

    else {

        // Hash new password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        // Update admin password
        $update = $pdo->prepare("
            UPDATE admins
            SET password = ?
            WHERE id = ?
        ");

        $update->execute([
            $hashedPassword,
            $adminId
        ]);


        // Delete used reset codes
        $delete = $pdo->prepare("
            DELETE FROM admin_password_resets
            WHERE admin_id = ?
        ");

        $delete->execute([$adminId]);


        // Clear reset session
        unset(
            $_SESSION["admin_reset_verified"],
            $_SESSION["admin_reset_admin_id"],
            $_SESSION["admin_reset_email"]
        );


        // Success
        $message = "Your password has been changed successfully.";
        $messageType = "success";


        // Redirect to login after 2 seconds
        header("Refresh: 2; url=login.php");
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars(
            $pageTitle,
            ENT_QUOTES,
            "UTF-8"
        ) ?>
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


        .reset-card {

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

            margin-bottom: 30px;
        }


        .admin-name {

            color: #d19b00;

            font-weight: 700;
        }


        .form-group {

            margin-bottom: 18px;

            text-align: left;
        }


        .form-label {

            display: block;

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

            padding-right: 50px;

            font-family: "Poppins", sans-serif;

            box-shadow: none;
        }


        .form-control:focus {

            border-color: #d9a928;

            box-shadow:
                0 0 0 4px rgba(217,169,40,0.12);
        }


        .toggle-password {

            position: absolute;

            right: 16px;

            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #64748b;

            cursor: pointer;
        }


        .toggle-password:hover {

            color: #d9a928;
        }


        .password-rules {

            text-align: left;

            font-size: 12px;

            color: #64748b;

            margin-top: 8px;

            line-height: 1.8;
        }


        .btn-reset {

            width: 100%;

            height: 54px;

            border: none;

            border-radius: 13px;

            margin-top: 8px;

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


        .btn-reset:hover {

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


<div class="reset-card">


    <div class="logo-icon">

        <i class="fa-solid fa-lock"></i>

    </div>


    <h1>

        Reset Password

    </h1>


    <p class="subtitle">

        Create a new password for

        <br>

        <span class="admin-name">

            <?= htmlspecialchars(
                $admin["username"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>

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


    <?php if ($messageType !== "success"): ?>


        <form method="POST">


            <!-- New Password -->

            <div class="form-group">

                <label class="form-label">

                    New Password

                </label>


                <div class="input-wrapper">

                    <i class="fa-solid fa-lock"></i>


                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter new password"
                        minlength="8"
                        required
                    >


                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </div>


                <div class="password-rules">

                    <i class="fa-solid fa-circle-info me-1"></i>

                    Password must contain at least 8 characters.

                </div>

            </div>


            <!-- Confirm Password -->

            <div class="form-group">

                <label class="form-label">

                    Confirm Password

                </label>


                <div class="input-wrapper">

                    <i class="fa-solid fa-lock"></i>


                    <input
                        type="password"
                        name="confirm_password"
                        id="confirm_password"
                        class="form-control"
                        placeholder="Confirm new password"
                        minlength="8"
                        required
                    >


                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('confirm_password', this)"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </div>

            </div>


            <button
                type="submit"
                class="btn-reset"
            >

                <i class="fa-solid fa-key me-2"></i>

                Reset Password

            </button>


        </form>


    <?php else: ?>


        <div class="mt-3">

            <i
                class="fa-solid fa-circle-check text-success"
                style="font-size:45px;"
            ></i>


            <p class="mt-3 text-muted">

                Redirecting you to the admin login...

            </p>

        </div>


    <?php endif; ?>


    <a
        href="login.php"
        class="back-login"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Back to Login

    </a>


</div>


<script>

function togglePassword(id, button) {

    const input = document.getElementById(id);

    const icon = button.querySelector("i");


    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    } else {

        input.type = "password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}

</script>


</body>

</html>