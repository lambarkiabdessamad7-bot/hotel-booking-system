<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: messages.php");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    header("Location: messages.php");
    exit;
}

// Viewing a message marks it as read - the unread badge updates
// automatically on the next page load, nothing to do manually.
if (!$message["is_read"]) {
    $update = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $update->execute([$id]);
    $message["is_read"] = 1;
}

$pageTitle = "View Message";

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<h1 class="page-title">Message Details</h1>

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0 rounded-4">

            <div class="card-body p-4 p-md-5">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                    <div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($message["subject"], ENT_QUOTES, 'UTF-8') ?></h4>
                        <div class="text-muted">
                            <?= htmlspecialchars(date("d M Y, H:i", strtotime($message["created_at"])), ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>

                    <span class="badge bg-secondary">Read</span>

                </div>

                <div class="mb-4">
                    <strong>From:</strong>
                    <?= htmlspecialchars($message["name"], ENT_QUOTES, 'UTF-8') ?>
                    &lt;<a href="mailto:<?= htmlspecialchars($message["email"], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($message["email"], ENT_QUOTES, 'UTF-8') ?></a>&gt;
                </div>

                <div class="message-body mb-4">
                    <?= nl2br(htmlspecialchars($message["message"], ENT_QUOTES, 'UTF-8')) ?>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="messages.php" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Back to Messages
                    </a>

                    <div class="d-flex gap-2">

                        <a href="mailto:<?= htmlspecialchars($message["email"], ENT_QUOTES, 'UTF-8') ?>?subject=Re: <?= rawurlencode($message["subject"]) ?>" class="btn btn-primary">
                            <i class="fa-solid fa-reply me-2"></i>
                            Reply by Email
                        </a>

                        <a
                            href="delete-message.php?id=<?= (int)$message["id"] ?>"
                            class="btn btn-danger"
                            onclick="return confirm('Delete this message?')">
                            <i class="fa-solid fa-trash me-2"></i>
                            Delete
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

.message-body{
    background:#f8f9fa;
    border-radius:14px;
    padding:20px;
    line-height:1.8;
}

</style>

<?php require_once "includes/footer.php"; ?>
