<?php

require_once "includes/security_headers.php";
require_once "includes/session_init.php";
require_once "includes/db.php";
require_once "includes/csrf.php";
require_once "includes/rate_limit.php";

if (!isset($_SESSION["reset_email"])) {
    header("Location: forgot-password.php");
    exit();
}

$message = "";

if (isset($_POST["verify"])) {

    if (!csrf_valid()) {

        $message = "<div class='alert alert-danger text-center'>
                        Your session has expired. Please refresh the page and try again.
                    </div>";

    } else {

    $email = $_SESSION["reset_email"];
    $rateKey = "verify_code:" . strtolower($email) . ":" . client_ip();
    $limit = rate_limit_check($rateKey, 5, 900);

    if (!$limit["allowed"]) {

        $minutes = (int) ceil($limit["retry_after"] / 60);

        $message = "<div class='alert alert-danger text-center'>
                        Too many attempts. Please try again in {$minutes} minute(s).
                    </div>";

    } else {

    $code = implode("", $_POST["code"]);

    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE email = ? AND code = ?");
    $stmt->execute([$email, $code]);

    if ($stmt->rowCount() == 1) {

        $reset = $stmt->fetch(PDO::FETCH_ASSOC);

        if (strtotime($reset["expires_at"]) > time()) {

            rate_limit_reset($rateKey);

            $_SESSION["verified_email"] = $email;

            header("Location: reset-password.php");
            exit();

        } else {

            rate_limit_hit($rateKey, 5, 900);

            $message = "<div class='alert alert-danger text-center'>
                            Code has expired.
                        </div>";
        }

    } else {

        rate_limit_hit($rateKey, 5, 900);

        $message = "<div class='alert alert-danger text-center'>
                        Invalid verification code.
                    </div>";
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

<title>Verify Code</title>
<meta name="description" content="Enter the verification code sent to your email to continue resetting your password.">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:linear-gradient(135deg,#f5f7fa,#c3cfe2);
height:100vh;
display:flex;
justify-content:center;
align-items:center;

}

.card{

width:430px;
border:none;
border-radius:20px;
padding:40px;
box-shadow:0 20px 50px rgba(0,0,0,.15);

}

.lock{

font-size:70px;
text-align:center;

}

.title{

font-size:30px;
font-weight:bold;
text-align:center;

}

.subtitle{

text-align:center;
color:#666;
margin-bottom:30px;

}

.code-box{

display:flex;
justify-content:space-between;

}

.code-box input{

width:55px;
height:60px;
font-size:28px;
font-weight:bold;
text-align:center;
border-radius:12px;
border:2px solid #ddd;

}

.code-box input:focus{

border-color:#ffc107;
box-shadow:none;

}

.btn-warning{

height:50px;
font-size:18px;
font-weight:bold;
border-radius:12px;

}

</style>

</head>

<body>

<div class="card">

<div class="lock">🔐</div>

<div class="title">
Verify Code
</div>

<div class="subtitle">
Enter the 6-digit verification code sent to your email.
</div>

<?= $message; ?>

<form method="POST">

<?= csrf_field() ?>

<div class="code-box mb-4">

<input type="text" name="code[]" maxlength="1" required>
<input type="text" name="code[]" maxlength="1" required>
<input type="text" name="code[]" maxlength="1" required>
<input type="text" name="code[]" maxlength="1" required>
<input type="text" name="code[]" maxlength="1" required>
<input type="text" name="code[]" maxlength="1" required>

</div>
<button
    type="submit"
    name="verify"
    class="btn btn-warning w-100">

    Verify Code

</button>

<div class="text-center mt-4">

    <a
        href="forgot-password.php"
        class="text-decoration-none">

        ← Back

    </a>

</div>

</form>

</div>

<script>

const inputs = document.querySelectorAll(".code-box input");

inputs.forEach((input,index)=>{

    input.addEventListener("input",()=>{

        input.value=input.value.replace(/[^0-9]/g,'');

        if(input.value.length===1 && index<inputs.length-1){

            inputs[index+1].focus();

        }

    });

    input.addEventListener("keydown",(e)=>{

        if(e.key==="Backspace" && input.value==="" && index>0){

            inputs[index-1].focus();

        }

    });

    input.addEventListener("paste",(e)=>{

        e.preventDefault();

        const data=(e.clipboardData || window.clipboardData)
        .getData("text")
        .replace(/\D/g,'');

        if(data.length===6){

            data.split("").forEach((num,i)=>{

                if(inputs[i]){

                    inputs[i].value=num;

                }

            });

            inputs[5].focus();

        }

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/ux-enhancements.js"></script>

</body>
</html>