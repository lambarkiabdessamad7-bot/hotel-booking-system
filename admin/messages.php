<?php


require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Messages";

require_once "includes/header.php";
require_once "includes/sidebar.php";

/* ===========================
   Search
=========================== */

$search = trim($_GET["search"] ?? "");

/* ===========================
   Pagination
=========================== */

$perPage = 10;
$page = isset($_GET["page"]) && is_numeric($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $perPage;

$where = "";
$params = [];

if ($search !== "") {
    $where = "WHERE name LIKE ? OR email LIKE ? OR subject LIKE ?";
    $like = "%{$search}%";
    $params = [$like, $like, $like];
}

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM contact_messages {$where}");
$totalStmt->execute($params);
$totalMessages = (int) $totalStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalMessages / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$stmt = $pdo->prepare("
    SELECT id, name, email, subject, is_read, created_at
    FROM contact_messages
    {$where}
    ORDER BY created_at DESC
    LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$unreadCount = (int) $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <h1 class="page-title mb-0">
        Messages
        <?php if ($unreadCount > 0): ?>
            <span class="badge bg-danger rounded-pill align-middle"><?= $unreadCount ?> unread</span>
        <?php endif; ?>
    </h1>

    <form method="GET" class="d-flex gap-2">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search name, email, subject..."
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <?php if ($search !== ""): ?>
            <a href="messages.php" class="btn btn-outline-secondary">
                <i class="fa-solid fa-xmark"></i>
            </a>
        <?php endif; ?>
    </form>

</div>

<?php if (isset($_GET["deleted"])): ?>
    <div class="alert alert-success">Message deleted successfully.</div>
<?php endif; ?>

<div class="table-box">

    <table class="table table-hover align-middle">

        <thead class="table-info">
            <tr>
                <th>Status</th>
                <th>From</th>
                <th>Subject</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($messages) === 0): ?>

            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    No messages found.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($messages as $msg): ?>

                <tr class="<?= $msg["is_read"] ? "" : "fw-semibold" ?>">

                    <td>
                        <?php if ($msg["is_read"]): ?>
                            <span class="badge bg-secondary">Read</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Unread</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($msg["name"], ENT_QUOTES, 'UTF-8') ?>
                        <div class="text-muted small fw-normal"><?= htmlspecialchars($msg["email"], ENT_QUOTES, 'UTF-8') ?></div>
                    </td>

                    <td><?= htmlspecialchars($msg["subject"], ENT_QUOTES, 'UTF-8') ?></td>

                    <td class="fw-normal"><?= htmlspecialchars(date("d M Y, H:i", strtotime($msg["created_at"])), ENT_QUOTES, 'UTF-8') ?></td>

                    <td>
                        <div class="d-flex gap-2">

                            <a href="view-message.php?id=<?= (int)$msg["id"] ?>" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            <a
                                href="delete-message.php?id=<?= (int)$msg["id"] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this message?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                        </div>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php if ($totalPages > 1): ?>

    <nav class="mt-4">
        <ul class="pagination justify-content-center">

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <li class="page-item <?= $i === $page ? "active" : "" ?>">
                    <a class="page-link" href="messages.php?page=<?= $i ?><?= $search !== "" ? "&search=" . urlencode($search) : "" ?>">
                        <?= $i ?>
                    </a>
                </li>

            <?php endfor; ?>

        </ul>
    </nav>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
