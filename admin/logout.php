<?php
/**
 * admin/logout.php
 *
 * Destroys the admin session and returns to the admin login page.
 * Separate from the site-wide ../logout.php so an admin logging out
 * always lands back on admin/login.php instead of the customer login.
 */

require_once __DIR__ . "/../includes/security_headers.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];
session_unset();
session_destroy();

header("Location: login.php");
exit;
