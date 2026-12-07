<?php


require_once "../includes/scroll.php";
require_once "includes/auth.php";

require_once "../includes/db.php";

require_once "includes/notifications.php";



$pageTitle = "Notifications";



require_once "includes/header.php";

require_once "includes/sidebar.php";



$notifications = get_admin_notifications($pdo, (int)$_SESSION["admin_id"], 50);



// Viewing this page marks everything as read - the badge returns to

// zero automatically on the next page load.

notifications_mark_viewed((int)$_SESSION["admin_id"]);



?>



<h1 class="page-title">Notifications</h1>



<div class="table-box">



    <?php if (empty($notifications["items"])): ?>



        <div class="p-4 text-center text-muted">

            <i class="fa-regular fa-bell-slash fa-2x mb-3 d-block"></i>

            No notifications yet.

        </div>



    <?php else: ?>



        <div class="list-group list-group-flush">



            <?php foreach ($notifications["items"] as $item): ?>



                <a href="<?= htmlspecialchars($item["link"], ENT_QUOTES, 'UTF-8') ?>"

                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 <?= $item["is_unread"] ? "notification-unread" : "" ?>">



                    <div class="notification-icon">

                        <i class="fa-solid <?= htmlspecialchars($item["icon"], ENT_QUOTES, 'UTF-8') ?>"></i>

                    </div>



                    <div class="flex-grow-1">

                        <div><?= $item["text"] ?></div>

                        <small class="text-muted"><?= htmlspecialchars(date("d M Y, H:i", strtotime($item["time"])), ENT_QUOTES, 'UTF-8') ?></small>

                    </div>



                    <?php if ($item["is_unread"]): ?>

                        <span class="badge bg-primary rounded-pill">New</span>

                    <?php endif; ?>



                </a>



            <?php endforeach; ?>



        </div>



    <?php endif; ?>



</div>



<style>



.notification-icon{

    width:42px;

    height:42px;

    border-radius:50%;

    background:#eef2ff;

    color:#4f6bed;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}



.notification-unread{

    background:#f8faff;

}



</style>



<?php require_once "includes/footer.php"; ?>