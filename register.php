<?php

require_once "includes/security_headers.php";

require_once "includes/session_init.php";

require_once "includes/db.php";
require_once "includes/csrf.php";

$pageTitle = "Register | Hotel Booking";
$pageDescription = "Create a free account to book rooms and manage your reservations.";

require_once "includes/header.php";
require_once "includes/navbar.php";

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(!csrf_valid()){

        $error = "Your session has expired. Please refresh the page and try again.";

    }else{

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if(
        empty($full_name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ){

        $error = "Please fill in all fields.";

    }elseif(mb_strlen($full_name) < 2 || mb_strlen($full_name) > 100){

        $error = "Please enter your full name.";

    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){

        $error = "Invalid email address.";

    }elseif($password != $confirm_password){

        $error = "Passwords do not match.";

    }elseif(
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ){

        $error = "Password must contain at least 8 characters, one uppercase letter, one lowercase letter and one number.";

    }else{

        $check = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email=?
        ");

        $check->execute([$email]);

        if($check->rowCount() > 0){

            $error = "Email already exists.";

        }else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
            INSERT INTO users(full_name,email,password)
            VALUES(?,?,?)
            ");

            $stmt->execute([
                $full_name,
                $email,
                $hash
            ]);

      header("Location: login.php?registered=1");
           exit;

        }

    }

    }

}

?>
<style>
    body{
    
    position:relative;
    width:100%;
    height:100vh;
    background:linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url("assets/images/hotel-bg.jpg") center center/cover no-repeat;
    background-attachment:fixed;

    }
    label{
        font-weight:600;
    }
</style>
<section class="py-5 mt-5">

<div class="container" >

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow border-0 rounded-4 mt-4">

<div class="card-body p-5">

<h2 class="text-center fw-bold mb-4">

Create Account

</h2>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

</div>

<?php endif; ?>

<?php if($success!=""): ?>

<div class="alert alert-success">

<?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>

</div>

<?php endif; ?>

<form method="POST">

<?= csrf_field() ?>

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
name="full_name"
class="form-control"
placeholder="Enter your full name"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email address"
required>

</div>

<div class="mb-3">

<label class="form-label">

Password

</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter your password"
required>

</div>

<div class="mb-4">

<label class="form-label">

Confirm Password

</label>

<input
type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm your password"
required>

</div>

<button
class="btn btn-warning w-100">

Register

</button>

<div class="text-center mt-4">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</section>

<?php require_once "includes/footer.php"; ?>