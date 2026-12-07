<?php

require_once "includes/security_headers.php";
require_once "includes/session_init.php";

require_once "includes/db.php";
require_once "includes/csrf.php";
require_once "includes/rate_limit.php";

$message = "";


if (!isset($_SESSION["verified_email"])) {

    header("Location: forgot-password.php");
    exit();

}

$email = $_SESSION["verified_email"];

if (isset($_POST["reset"])) {

    if (!csrf_valid()) {

        $message = "
        <div class='alert alert-danger'>
            Your session has expired. Please refresh the page and try again.
        </div>";

    } else {

    $rateKey = "reset_password:" . strtolower($email) . ":" . client_ip();
    $limit = rate_limit_check($rateKey, 10, 900);

    if (!$limit["allowed"]) {

        $minutes = (int) ceil($limit["retry_after"] / 60);

        $message = "
        <div class='alert alert-danger'>
            Too many attempts. Please try again in {$minutes} minute(s).
        </div>";

    } else {

    rate_limit_hit($rateKey, 10, 900);

    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm_password"]);

    if (empty($password) || empty($confirm)) {

        $message = "
        <div class='alert alert-danger'>
            Please fill in all fields.
        </div>";

    } elseif ($password != $confirm) {

        $message = "
        <div class='alert alert-danger'>
            Passwords do not match.
        </div>";

} elseif (
    strlen($password) < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password)
) {

    $message = "
    <div class='alert alert-danger'>
        Password must contain at least 8 characters, one uppercase letter, one lowercase letter and one number.
    </div>";

} else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->execute([$hashedPassword, $email]);

        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email=?");
        $stmt->execute([$email]);

        unset($_SESSION["verified_email"]);
        unset($_SESSION["reset_email"]);
        session_regenerate_id(true);

        header("Location: login.php?reset");
        exit();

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

<title>Reset Password | Hotel Booking</title>
<meta name="description" content="Choose a new, secure password for your account.">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:
    linear-gradient(rgba(15,23,42,.75),rgba(15,23,42,.75)),
    url("assets/images/hotel-bg.jpg");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    min-height:100vh;

}

.reset-page{

    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

}

.reset-card{

    width:460px;
    background:rgba(255,255,255,.97);
    backdrop-filter:blur(12px);
    border:none;
    border-radius:25px;
    padding:45px;
    box-shadow:0 20px 60px rgba(0,0,0,.35);

}

.logo{

    width:100px;
    height:100px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#FFD700,#C89B3C);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:42px;
    color:#fff;
    box-shadow:0 10px 25px rgba(212,175,55,.45);

}

h2{

    text-align:center;
    margin-top:25px;
    font-weight:bold;
    color:#1f2937;

}

.subtitle{

    text-align:center;
    color:#6b7280;
    margin-bottom:30px;

}

.form-control{

    height:55px;
    border-radius:12px;

}

.form-control:focus{

    border-color:#C89B3C;
    box-shadow:0 0 10px rgba(212,175,55,.35);

}

.btn-reset{

    height:55px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#FFD700,#C89B3C);
    color:#fff;
    font-size:18px;
    font-weight:bold;
    transition:.3s;

}

.btn-reset:hover{

    background:linear-gradient(135deg,#d8b11d,#b68b2d);
    transform:translateY(-2px);

}

.alert{

    border-radius:12px;

}

/* Fix Password Eye positioning */
.password-toggle-wrap {
    position: relative;
    width: 100%;
}

.password-toggle-btn {
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #6b7280;
    cursor: pointer;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.password-toggle-btn:hover {
    color: #C89B3C;
}

</style>

</head>
<body>

<div class="reset-page">

<div class="reset-card">

<div class="logo">

<i class="fa-solid fa-lock"></i>

</div>

<h2>

Reset Password

</h2>

<p class="subtitle">

Enter your new password.

</p>

<?= $message ?>

<form method="POST">
<?= csrf_field() ?>

<div class="mb-3">

<label class="form-label">

New Password

</label>

<div class="password-toggle-wrap">

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Enter new password"
autocomplete="new-password"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Confirm Password

</label>

<div class="password-toggle-wrap">

<input
type="password"
id="confirm_password"
name="confirm_password"
class="form-control"
autocomplete="new-password"
placeholder="Confirm new password"
required>

</div>

</div>

<button
type="submit"
name="reset"
class="btn-reset w-100">

<i class="fa-solid fa-key"></i>

Reset Password

</button>

</form>

</div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {
    // Remove auto-injected eye buttons from external scripts to avoid duplicates
    document.querySelectorAll('.password-toggle-btn').forEach(btn => btn.remove());

    // Create single clean eye button inside the wrapper
    document.querySelectorAll('.password-toggle-wrap').forEach(wrap => {
        const input = wrap.querySelector('input[type="password"]');
        if (!input) return;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'password-toggle-btn';
        btn.innerHTML = '<i class="fa-solid fa-eye"></i>';

        btn.addEventListener('click', function () {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.querySelector('i').className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });

        wrap.appendChild(btn);
    });
});

document.querySelector("form").addEventListener("submit",function(e){

    if(!this.checkValidity()){
        return;
    }

    const btn=document.querySelector(".btn-reset");

    btn.disabled=true;

    btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> Updating...';

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/ux-enhancements.js"></script>

</body>

</html>