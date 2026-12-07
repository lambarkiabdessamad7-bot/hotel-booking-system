<?php

require_once "includes/security_headers.php";

require_once "includes/session_init.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";
require_once "includes/csrf.php";

$pageTitle = "My Profile | Hotel Booking";
$pageDescription = "View and update your account details.";

require_once "includes/header.php";
require_once "includes/navbar.php";

$id = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT id, full_name, email FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: logout.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid()) {

        $error = "Your session has expired. Please refresh the page and try again.";

    } else {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"] ?? "");

    if (empty($full_name) || empty($email)) {

        $error = "Please fill in all required fields.";

    } elseif (mb_strlen($full_name) < 2 || mb_strlen($full_name) > 100) {

        $error = "Please enter your full name.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (
        !empty($password) && (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        )
    ) {

        $error = "Password must contain at least 8 characters, one uppercase letter, one lowercase letter and one number.";

    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);

        if ($check->rowCount() > 0) {

            $error = "That email is already used by another account.";

        } else {

            if (!empty($password)) {

                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $update = $pdo->prepare("UPDATE users SET full_name=?, email=?, password=? WHERE id=?");
                $update->execute([$full_name, $email, $hashed, $id]);

            } else {

                $update = $pdo->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
                $update->execute([$full_name, $email, $id]);
            }

            $_SESSION["user_name"] = $full_name;
            $_SESSION["user_email"] = $email;

            $success = "Profile updated successfully.";

            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    }
}

?>

<section class="py-5 profile-section mt-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 mt-3">

            <h2 class="fw-bold mb-0">My Profile</h2>

            <a href="dashboard.php" class="btn btn-outline-dark rounded-pill">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back to Dashboard
            </a>

        </div>

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <div class="profile-avatar mx-auto mb-3">
                                <?= htmlspecialchars(strtoupper(substr($user["full_name"], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <h5 class="fw-bold mb-0"><?= htmlspecialchars($user["full_name"], ENT_QUOTES, 'UTF-8') ?></h5>
                            <small class="text-muted"><?= htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>

                        <?php if ($error !== ""): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <?php if ($success !== ""): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <form method="POST">

                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="full_name" class="form-label fw-semibold">Full Name</label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    class="form-control"
                                    value="<?= htmlspecialchars($user["full_name"], ENT_QUOTES, 'UTF-8') ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8') ?>"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">New Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Leave empty to keep your current password"
                                    autocomplete="new-password">
                                <small class="text-muted">
                                    At least 8 characters, with an uppercase letter, a lowercase letter and a number.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-warning btn-lg w-100">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Save Changes
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<style>

.profile-avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    background:linear-gradient(135deg,#f5c94a,#b8912c);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:36px;
    font-weight:700;
}

</style>

<?php require_once "includes/footer.php"; ?>
