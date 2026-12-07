<?php
require_once __DIR__ . "/session_init.php";

$currentFile = basename($_SERVER["PHP_SELF"]);

function nav_link_active(string $page, string $current): string
{
    return $page === $current ? "active" : "";
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-hotel"></i>
            Hotel Booking
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link <?= nav_link_active('index.php', $currentFile) ?>" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= nav_link_active('rooms.php', $currentFile) ?>" href="rooms.php">Rooms</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= nav_link_active('about.php', $currentFile) ?>" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= nav_link_active('contact.php', $currentFile) ?>" href="contact.php">Contact</a>
                </li>

                <?php if (isset($_SESSION["user_id"])): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= nav_link_active('dashboard.php', $currentFile) ?>" href="dashboard.php">
                            <i class="fa-solid fa-gauge me-1"></i>
                            My Dashboard
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="nav-link btn btn-outline-light btn-nav-cta" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket me-1"></i>
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link <?= nav_link_active('login.php', $currentFile) ?>" href="login.php">Login</a>
                    </li>

                    <li class="nav-item ms-lg-2  rounded-3   " style="background-color: rgb(249, 248, 243);">
                        <a class="nav-link btn  btn-nav-cta " href="register.php" style="color: #0d0d0d;">Register</a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>
