<?php

define('ADMIN_PANEL', true);

require_once __DIR__ . "/../includes/security_headers.php";

if (session_status() === PHP_SESSION_NONE) {

    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isHttps,
    ]);

    session_start();
}

require_once "../includes/db.php";
require_once "../includes/rate_limit.php";


// Already logged in? go straight to the dashboard.
if (isset($_SESSION["admin_id"])) {
    header("Location: index.php");
    exit;
}


// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


$error = "";
$timedOut = isset($_GET["timeout"]);


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrfOk =
        isset($_POST['csrf_token'], $_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);


    if (!$csrfOk) {

        $error = "Your session has expired. Please try again.";

    } else {

        $username = trim($_POST["username"] ?? "");
        $password = trim($_POST["password"] ?? "");


        if (empty($username) || empty($password)) {

            $error = "Please enter your username and password.";

        } else {

            $rateKey = "admin_login:" . strtolower($username) . ":" . client_ip();

            $limit = rate_limit_check($rateKey, 5, 900);


            if (!$limit["allowed"]) {

                $minutes = (int) ceil($limit["retry_after"] / 60);

                $error = "Too many failed login attempts. Please try again in {$minutes} minute(s).";

            } else {

                $stmt = $pdo->prepare("
                    SELECT id, username, password, email
                    FROM admins
                    WHERE username = ?
                    LIMIT 1
                ");

                $stmt->execute([$username]);

                $admin = $stmt->fetch(PDO::FETCH_ASSOC);


                $authenticated = false;


                if ($admin) {

                    $storedPassword = $admin["password"];

                    $looksHashed = (bool) preg_match('/^\$2y\$/', $storedPassword);


                    if ($looksHashed) {

                        $authenticated = password_verify(
                            $password,
                            $storedPassword
                        );

                    } elseif (hash_equals($storedPassword, $password)) {

                        // Legacy plain-text row:
                        // authenticate once, then upgrade it.

                        $authenticated = true;

                        $newHash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $upgrade = $pdo->prepare("
                            UPDATE admins
                            SET password = ?
                            WHERE id = ?
                        ");

                        $upgrade->execute([
                            $newHash,
                            $admin["id"]
                        ]);
                    }
                }


                if ($authenticated) {

                    rate_limit_reset($rateKey);

                    session_regenerate_id(true);


                    $_SESSION["admin_id"] =
                        $admin["id"];

                    $_SESSION["admin_name"] =
                        $admin["username"];

                    $_SESSION["admin_last_activity"] =
                        time();


                    unset($_SESSION['csrf_token']);

                    header("Location: index.php");
                    exit;


                } else {

                    rate_limit_hit(
                        $rateKey,
                        5,
                        900
                    );

                    $error =
                        "Invalid username or password.";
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Admin Login | Hotel Admin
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
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >


    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=2"
    >

</head>


<body class="admin-login-body">


<div class="admin-login-wrap">

    <div class="admin-login-card">


        <div class="admin-login-logo">

            <i class="fa-solid fa-hotel"></i>

        </div>


        <h2>
            Hotel Admin
        </h2>


        <p class="admin-login-subtitle">
            Sign in to manage your hotel
        </p>


        <?php if ($timedOut): ?>

            <div class="alert alert-warning">

                You were signed out due to inactivity.
                Please log in again.

            </div>

        <?php endif; ?>


        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">

                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            autocomplete="off"
        >


            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >


            <!-- USERNAME -->

            <div class="mb-3">

                <label class="form-label">

                    <i class="fa-solid fa-user me-2"></i>

                    Username

                </label>


                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter your admin username"
                    value="<?= htmlspecialchars(
                        $_POST['username'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    required
                    autofocus
                >

            </div>


            <!-- PASSWORD -->

            <div class="mb-2">

                <label class="form-label">

                    <i class="fa-solid fa-lock me-2"></i>

                    Password

                </label>


                <div class="input-group">

                    <input
                        type="password"
                        id="adminPassword"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >


                    <div
                        type="button"
                        class="input-group-text"
                        style="
                            background-color:#e9ecef;
                            border:none;
                            cursor:pointer;
                        "
                        onclick="toggleAdminPassword()"
                    >

                        <i
                            id="adminEyeIcon"
                            class="fa-solid fa-eye"
                        ></i>

                    </div>

                </div>


                <!-- ADDED ONLY THIS -->

                <div class="text-end mt-2 text-center">

                    <a
                        href="forgot-password.php"
                        class="forgot-password-link"
                    >
                        Forgot Password?
                    </a>

                </div>

            </div>


            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                class="btn btn-warning w-100 mt-2"
            >

                <i class="fa-solid fa-right-to-bracket me-2"></i>

                Login

            </button>


        </form>


        <div class="text-center mt-4">

            <a
                href="../index.php"
                class="admin-login-back"
            >

                <i class="fa-solid fa-arrow-left me-1"></i>

                Back to website

            </a>

        </div>


    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


<script>

function toggleAdminPassword(){

    const field =
        document.getElementById("adminPassword");

    const icon =
        document.getElementById("adminEyeIcon");


    if (field.type === "password") {

        field.type = "text";

        icon.classList.replace(
            "fa-eye",
            "fa-eye-slash"
        );

    } else {

        field.type = "password";

        icon.classList.replace(
            "fa-eye-slash",
            "fa-eye"
        );
    }
}

</script>


<style>

.forgot-password-link {

    color: #d9a928;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;
    

    transition: 0.3s;
}


.forgot-password-link:hover {

    color: #a87900;

    text-decoration: underline;
}

</style>


</body>

</html>