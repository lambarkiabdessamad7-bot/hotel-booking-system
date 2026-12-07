<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Edit User";

require_once "includes/header.php";
require_once "includes/sidebar.php";


/*
|--------------------------------------------------------------------------
| Check User ID
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET["id"]) ||
    !is_numeric($_GET["id"])
) {

    header("Location: users.php");
    exit();

}


$id = (int) $_GET["id"];


/*
|--------------------------------------------------------------------------
| Get User
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);


if (!$stmt->fetch(PDO::FETCH_ASSOC)) {

    header("Location: users.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| Fetch User Again
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| Update User
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();


    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        empty($full_name) ||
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
            FROM users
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
            | Update With Password
            |--------------------------------------------------------------------------
            */

            if (!empty($password)) {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                $update = $pdo->prepare("
                    UPDATE users
                    SET
                        full_name = ?,
                        email = ?,
                        password = ?
                    WHERE id = ?
                ");


                $update->execute([
                    $full_name,
                    $email,
                    $hashedPassword,
                    $id
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Update Without Password
            |--------------------------------------------------------------------------
            */

            else {

                $update = $pdo->prepare("
                    UPDATE users
                    SET
                        full_name = ?,
                        email = ?
                    WHERE id = ?
                ");


                $update->execute([
                    $full_name,
                    $email,
                    $id
                ]);

            }


            $success = "User updated successfully.";


            /*
            |--------------------------------------------------------------------------
            | Refresh User
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                SELECT *
                FROM users
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

        }

    }

}

?>


<!-- =========================================================
     PAGE TITLE
========================================================= -->

<h1 class="page-title">

    Edit User

</h1>



<!-- =========================================================
     FORM
========================================================= -->

<div class="row justify-content-center">

    <div class="col-lg-7">


        <div class="card shadow border-0 rounded-4">


            <div class="card-body p-4">


                <!-- ERROR -->

                <?php if ($error !== ""): ?>

                    <div class="alert alert-danger rounded-3">

                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>

                <?php endif; ?>



                <!-- SUCCESS -->

                <?php if ($success !== ""): ?>

                    <div class="alert alert-success rounded-3">

                        <?= htmlspecialchars(
                            $success,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>

                <?php endif; ?>



                <form
                    method="POST"
                    autocomplete="off"
                >

                    <?= csrf_field() ?>



                    <!-- =================================================
                         FULL NAME
                    ================================================= -->

                    <div class="mb-3">


                        <label class="form-label">

                            Full Name

                        </label>


                        <input
                            type="text"
                            name="full_name"
                            class="form-control admin-input"
                            value="<?= htmlspecialchars(
                                $user["full_name"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            placeholder="Enter full name"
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
                                $user["email"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            placeholder="Enter email address"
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
                                id="userPassword"
                                class="form-control admin-input"
                                placeholder="Leave empty to keep current password"
                                autocomplete="new-password"
                            >


                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword(
                                    'userPassword',
                                    this
                                )"
                                aria-label="Show password"
                            >

                                <i class="fa-solid fa-eye"></i>

                            </button>


                        </div>


                        <small class="text-muted">

                            Leave this field empty if you don't want
                            to change the password.

                        </small>


                    </div>



                    <!-- =================================================
                         BUTTONS
                    ================================================= -->

                    <div
                        class="d-flex justify-content-between align-items-center"
                    >


                        <a
                            href="users.php"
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