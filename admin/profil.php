<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "My Profile";

require_once "includes/header.php";
require_once "includes/sidebar.php";


/*
|--------------------------------------------------------------------------
| Admin ID
|--------------------------------------------------------------------------
*/

$id = (int) ($_SESSION["admin_id"] ?? 0);

if ($id <= 0) {

    header("Location: login.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| Get Admin
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM admins
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$admin) {

    header("Location: index.php");
    exit();

}


$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| Update Profile
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();


    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        empty($username) ||
        empty($email)
    ) {

        $error = "Please fill in all required fields.";

    }

    elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error = "Invalid email address.";

    }

    else {


        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Email
        |--------------------------------------------------------------------------
        */

        $check = $pdo->prepare("
            SELECT id
            FROM admins
            WHERE email = ?
            AND id != ?
            LIMIT 1
        ");

        $check->execute([
            $email,
            $id
        ]);


        if ($check->fetch()) {

            $error = "Email already exists.";

        }

        else {


            /*
            |--------------------------------------------------------------------------
            | Update With New Password
            |--------------------------------------------------------------------------
            */

            if (!empty($password)) {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                $update = $pdo->prepare("
                    UPDATE admins
                    SET
                        username = ?,
                        email = ?,
                        password = ?
                    WHERE id = ?
                ");


                $update->execute([
                    $username,
                    $email,
                    $hashedPassword,
                    $id
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Update Without Changing Password
            |--------------------------------------------------------------------------
            */

            else {

                $update = $pdo->prepare("
                    UPDATE admins
                    SET
                        username = ?,
                        email = ?
                    WHERE id = ?
                ");


                $update->execute([
                    $username,
                    $email,
                    $id
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Update Session
            |--------------------------------------------------------------------------
            */

            $_SESSION["admin_name"] = $username;


            /*
            |--------------------------------------------------------------------------
            | Success Message
            |--------------------------------------------------------------------------
            */

            $success = "Profile updated successfully.";


            /*
            |--------------------------------------------------------------------------
            | Refresh Admin Data
            |--------------------------------------------------------------------------
            */

            $stmt->execute([$id]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        }

    }

}

?>


<!-- =========================================================
     PAGE TITLE
========================================================= -->

<h1 class="page-title">

    My Profile

</h1>



<!-- =========================================================
     PROFILE CARD
========================================================= -->

<div class="row justify-content-center">

    <div class="col-lg-7">


        <div class="card shadow border-0 rounded-4">


            <div class="card-body p-4">


                <!-- =================================================
                     ERROR MESSAGE
                ================================================= -->

                <?php if ($error !== ""): ?>

                    <div class="alert alert-danger rounded-3">

                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>

                <?php endif; ?>



                <!-- =================================================
                     SUCCESS MESSAGE
                ================================================= -->

                <?php if ($success !== ""): ?>

                    <div class="alert alert-success rounded-3">

                        <?= htmlspecialchars(
                            $success,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>

                <?php endif; ?>



                <!-- =================================================
                     FORM
                ================================================= -->

                <form
                    method="POST"
                    autocomplete="off"
                >

                    <?= csrf_field() ?>



                    <!-- =================================================
                         USERNAME
                    ================================================= -->

                    <div class="mb-3">


                        <label class="form-label">

                            Username

                        </label>


                        <input
                            type="text"
                            name="username"
                            class="form-control admin-input"
                            value="<?= htmlspecialchars(
                                $admin["username"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            placeholder="Enter your username"
                            required
                        >


                    </div>



                    <!-- =================================================
                         EMAIL
                    ================================================= -->

                    <div class="mb-3">


                        <label class="form-label">

                            Email

                        </label>


                        <input
                            type="email"
                            name="email"
                            class="form-control admin-input"
                            value="<?= htmlspecialchars(
                                $admin["email"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            placeholder="Enter your email"
                            required
                        >


                    </div>



                    <!-- =================================================
                         NEW PASSWORD
                    ================================================= -->

                    <div class="mb-4">


                        <label class="form-label">

                            New Password

                        </label>


                        <div class="password-wrapper">


                            <input
                                type="password"
                                name="password"
                                id="profilePassword"
                                class="form-control admin-input"
                                placeholder="Leave empty to keep current password"
                                autocomplete="new-password"
                            >


                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword(
                                    'profilePassword',
                                    this
                                )"
                                aria-label="Show password"
                            >

                                <i class="fa-solid fa-eye"></i>

                            </button>


                        </div>


                        <small class="text-muted">

                            Leave this field empty if you don't want
                            to change your password.

                        </small>


                    </div>



                    <!-- =================================================
                         BUTTONS
                    ================================================= -->

                    <div
                        class="d-flex justify-content-between align-items-center"
                    >


                        <a
                            href="index.php"
                            class="btn btn-secondary rounded-pill px-4"
                        >

                            <i
                                class="fa-solid fa-arrow-left me-2"
                            ></i>

                            Back

                        </a>



                        <button
                            type="submit"
                            class="btn btn-warning rounded-pill px-4"
                        >

                            <i
                                class="fa-solid fa-floppy-disk me-2"
                            ></i>

                            Save Changes

                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>

</div>



<!-- =========================================================
     STYLE
========================================================= -->

<style>

.admin-input {

    min-height: 58px;

    border-radius: 50px;

    padding-left: 20px;

    padding-right: 20px;

    border: 1px solid #d9dee7;

    font-size: 16px;

    transition: all .2s ease;

}


.admin-input:focus {

    border-color: #dcae2f;

    box-shadow:
        0 0 0 3px
        rgba(220, 174, 47, .12);

}


.password-wrapper {

    position: relative;

}


.password-wrapper .admin-input {

    padding-right: 55px;

}


.password-toggle {

    position: absolute;

    right: 16px;

    top: 50%;

    transform: translateY(-50%);

    border: none;

    background: transparent;

    color: #718096;

    font-size: 18px;

    cursor: pointer;

    padding: 5px;

    z-index: 10;

}


.password-toggle:hover {

    color: #1f2937;

}


.password-toggle:focus {

    outline: none;

    box-shadow: none;

}


</style>



<!-- =========================================================
     PASSWORD SHOW / HIDE
========================================================= -->

<script>

function togglePassword(inputId, button) {

    const input =
        document.getElementById(inputId);

    const icon =
        button.querySelector("i");


    if (!input) {
        return;
    }


    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove(
            "fa-eye"
        );

        icon.classList.add(
            "fa-eye-slash"
        );

        button.setAttribute(
            "aria-label",
            "Hide password"
        );

    }

    else {

        input.type = "password";

        icon.classList.remove(
            "fa-eye-slash"
        );

        icon.classList.add(
            "fa-eye"
        );

        button.setAttribute(
            "aria-label",
            "Show password"
        );

    }

}

</script>



<?php

require_once "includes/footer.php";

?>