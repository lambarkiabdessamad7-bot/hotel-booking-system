<?php
if (!defined('ADMIN_PANEL')) {
    http_response_code(403);
    exit('Direct access not permitted.');
}

require_once __DIR__ . "/notifications.php";

$adminName   = $_SESSION["admin_name"] ?? "Administrator";
$currentPage = basename($_SERVER["PHP_SELF"]);

/**
 * Returns "active" when $page matches the currently requested file,
 * so the sidebar highlight always matches whatever page is open.
 */
function nav_active(string $page, string $currentPage): string
{
    return $page === $currentPage ? "active" : "";
}

$unreadMessages = (int) $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

$notifications = get_admin_notifications($pdo, (int)($_SESSION["admin_id"] ?? 0), 8);
$unreadNotifications = $notifications["unread_count"];
?>
<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-crown"></i>

        <h2>Hotel Admin</h2>

    </div>

    <ul>

        <li>
            <a href="index.php" class="<?= nav_active('index.php', $currentPage) ?>">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="rooms.php" class="<?= nav_active('rooms.php', $currentPage) ?>">
                <i class="fa-solid fa-bed"></i>
                Rooms
            </a>
        </li>

        <li>
            <a href="bookings.php" class="<?= nav_active('bookings.php', $currentPage) ?>">
                <i class="fa-solid fa-calendar-check"></i>
                Bookings
            </a>
        </li>

        <li>
            <a href="users.php" class="<?= nav_active('users.php', $currentPage) ?>">
                <i class="fa-solid fa-users"></i>
                Users
            </a>
        </li>

        <li>
            <a href="admins.php" class="<?= nav_active('admins.php', $currentPage) ?>">
                <i class="fa-solid fa-user-shield"></i>
                Admins
            </a>
        </li>

        <li>
            <a href="messages.php" class="<?= nav_active('messages.php', $currentPage) ?>">
                <i class="fa-solid fa-envelope"></i>
                Messages
                <?php if ($unreadMessages > 0): ?>
                    <span class="sidebar-badge"><?= $unreadMessages ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li>
            <a href="notifications.php" class="<?= nav_active('notifications.php', $currentPage) ?>">
                <i class="fa-solid fa-bell"></i>
                Notifications
                <?php if ($unreadNotifications > 0): ?>
                    <span class="sidebar-badge"><?= $unreadNotifications ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li>
            <a href="profil.php" class="<?= nav_active('profil.php', $currentPage) ?>">
                <i class="fa-solid fa-id-badge"></i>
                Profile
            </a>
        </li>
        

        <li>
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<div class="main-content">

    <div class="topbar">

        <div class="topbar-left">

            <h2 class="topbar-page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?></h2>

        </div>

        <div class="topbar-right">

            <div class="dropdown">

                <button class="notification-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <?php if ($unreadNotifications > 0): ?>
                        <span class="notification-count"><?= $unreadNotifications ?></span>
                    <?php endif; ?>
                </button>

                <div class="dropdown-menu dropdown-menu-end notification-dropdown">

                    <div class="notification-dropdown-header">
                        Notifications
                        <?php if ($unreadNotifications > 0): ?>
                            <span class="badge bg-primary rounded-pill"><?= $unreadNotifications ?> new</span>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($notifications["items"])): ?>

                        <div class="notification-dropdown-empty">
                            <i class="fa-regular fa-bell-slash mb-2 d-block"></i>
                            No notifications yet.
                        </div>

                    <?php else: ?>

                        <?php foreach ($notifications["items"] as $item): ?>

                            <a href="<?= htmlspecialchars($item["link"], ENT_QUOTES, 'UTF-8') ?>" class="notification-dropdown-item <?= $item["is_unread"] ? "notification-unread" : "" ?>">
                                <i class="fa-solid <?= htmlspecialchars($item["icon"], ENT_QUOTES, 'UTF-8') ?>"></i>
                                <div>
                                    <div><?= $item["text"] ?></div>
                                    <small><?= htmlspecialchars(date("d M, H:i", strtotime($item["time"])), ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                            </a>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    <a href="notifications.php" class="notification-dropdown-footer">
                        View All Notifications
                    </a>

                </div>

            </div>

            <div class="admin-profile">

                <div class="admin-avatar">
                    <?= htmlspecialchars(strtoupper(substr($adminName, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div>
                    <h6><?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?></h6>
                    <small>Administrator</small>
                </div>

            </div>

        </div>

    </div>
