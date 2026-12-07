<?php

require_once "includes/security_headers.php";

require_once "includes/session_init.php";

if(isset($_SESSION["user_id"])){
    header("Location: dashboard.php");
    exit();
}

require_once "includes/db.php";
require_once "includes/csrf.php";
require_once "includes/rate_limit.php";

$message = "";

if(isset($_GET["registered"])){
    $message = '
    <div class="alert alert-success">
        Registration completed successfully. Please login.
    </div>';
}

if(isset($_GET["reset"])){
    $message = '
    <div class="alert alert-success">
        Password has been reset successfully.
    </div>';
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(!csrf_valid()){

        $message = '
        <div class="alert alert-danger">
            Your session has expired. Please refresh the page and try again.
        </div>';

    }else{

    $email = strtolower(trim($_POST["email"]));
    $password = trim($_POST["password"]);

    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)){

        $message = '
        <div class="alert alert-danger">
            Please enter a valid email and password.
        </div>';

    }else{

    $rateKey = "login:" . $email . ":" . client_ip();
    $limit = rate_limit_check($rateKey, 5, 900);

    if(!$limit["allowed"]){

        $minutes = (int) ceil($limit["retry_after"] / 60);

        $message = '
        <div class="alert alert-danger">
            Too many failed login attempts. Please try again in ' . $minutes . ' minute(s).
        </div>';

    }else{

        $stmt = $pdo->prepare("
            SELECT id,full_name,email,password
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password,$user["password"])){

                rate_limit_reset($rateKey);

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];

                header("Location: dashboard.php");
                exit();

        }else{

            rate_limit_hit($rateKey, 5, 900);

            $message = '
            <div class="alert alert-danger">
                Invalid email or password.
            </div>';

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

<meta name="description" content="Sign in to your account to manage bookings and view your stay history.">

<title>Login | Hotel Booking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php require_once "includes/navbar.php"; ?>

<div class="login-page">

<div class="container">

<div class="row justify-content-center align-items-center min-vh-100">

<div class="col-lg-5 col-md-7">

<div class="login-card">

<div class="logo">

<i class="fa-solid fa-hotel"></i>

</div>

<h2>Welcome Back</h2>

<p class="subtitle">
Sign in to your Hotel Booking account
</p>

<?= $message ?>

<form method="POST" id="loginForm">

<?= csrf_field() ?>

<div class="mb-3">

<label class="form-label">

<i class="fa-solid fa-envelope me-2"></i>

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email"
value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
required>

</div>

<div class="mb-4">

<label class="form-label">

<i class="fa-solid fa-lock me-2"></i>

Password

</label>


<input
type="password"
id="password"
name="password"
class="form-control "
placeholder="Enter your password"
required>

</div>

<button
type="submit"
name="login"
id="loginBtn"
class="btn btn-login w-100">

<i class="fa-solid fa-right-to-bracket me-2"></i>

<span id="btnText">
Login
</span>

</button>

</form>

<div class="text-center mt-4">

<a href="forgot-password.php" class="forgot">
Forgot Password?
</a>

</div>

<hr>

<div class="text-center">

Don't have an account?

<a href="register.php" class="register">

Register

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>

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

.login-page{
    min-height:100vh;
    display:flex;
    align-items:center;
}

.login-card{
    background:rgba(255,255,255,.97);
    backdrop-filter:blur(12px);
    border:none;
    border-radius:25px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,.35);
    animation:fade .7s ease;
}

.logo{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#FFD700,#C89B3C);
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
    font-size:38px;
    box-shadow:0 10px 25px rgba(212,175,55,.35);
}

h2{
    margin-top:20px;
    text-align:center;
    font-weight:700;
}

.subtitle{
    text-align:center;
    color:#6c757d;
    margin-bottom:30px;
}

.form-label{
    font-weight:600;
}

.form-control{
    height:55px;
    border-radius:12px;
}

.form-control:focus{
    border-color:#C89B3C;
    box-shadow:0 0 0 .2rem rgba(200,155,60,.2);
}

.btn-login{
    height:55px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#FFD700,#C89B3C);
    color:#fff;
    font-weight:700;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
}

.forgot,
.register{
    color:#C89B3C;
    text-decoration:none;
    font-weight:600;
}

.forgot:hover,
.register:hover{
    color:#9d7421;
}

.alert{
    border-radius:12px;
}

@keyframes fade{

from{
opacity:0;
transform:translateY(25px);
}

to{
opacity:1;
transform:translateY(0);
}

}

@media(max-width:768px){

.login-card{
padding:30px;
}

}

</style>

<script>

function togglePassword(){

const password=document.getElementById("password");
const eye=document.getElementById("eyeIcon");

if(password.type==="password"){

password.type="text";
eye.classList.replace("fa-eye","fa-eye-slash");

}else{

password.type="password";
eye.classList.replace("fa-eye-slash","fa-eye");

}

}

document.getElementById("loginForm").addEventListener("submit",function(){

document.getElementById("loginBtn").disabled=true;
document.getElementById("btnText").textContent="Logging in...";

});

</script>

</body>

</html>