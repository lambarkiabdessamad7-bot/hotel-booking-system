<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Manage Admins";

require_once "includes/header.php";
require_once "includes/sidebar.php";

$stmt = $pdo->query("
SELECT id, username, email
FROM admins
ORDER BY id ASC
");

?>

<h1 class="page-title">
Manage Admins
</h1>

<?php if(isset($_GET["deleted"])): ?>

<div class="alert alert-success">
Admin deleted successfully.
</div>

<?php endif; ?>

<?php if(isset($_GET["error"])): ?>

<div class="alert alert-danger">
<?php if($_GET["error"] === "self"): ?>
    You can't delete the admin account you're currently logged in as.
<?php elseif($_GET["error"] === "last"): ?>
    You can't delete the last remaining admin account.
<?php else: ?>
    Something went wrong.
<?php endif; ?>
</div>

<?php endif; ?>

<div class="table-box">

    <table class="table table-hover align-middle">

        <thead class="table-primary">
            <tr>
            
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php while($admin = $stmt->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar" style="width:38px;height:38px;font-size:14px;">
                            <?= htmlspecialchars(strtoupper(substr($admin["username"], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <strong><?= htmlspecialchars($admin["username"], ENT_QUOTES, 'UTF-8') ?></strong>
                        <?php if((int)$admin["id"] === (int)($_SESSION["admin_id"] ?? 0)): ?>
                            
                        <?php endif; ?>
                    </div>
                </td>   

                <td><?= htmlspecialchars($admin["email"] ?? "—", ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <div class="d-flex gap-2">

                        <a href="edit-admin.php?id=<?= (int)$admin["id"] ?>" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <a
                            href="delete-admin.php?id=<?= (int)$admin["id"] ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this admin account?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>

                    </div>
                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php require_once "includes/footer.php"; ?>
