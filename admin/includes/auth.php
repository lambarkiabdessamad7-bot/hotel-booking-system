<?php


if (!defined('ADMIN_PANEL')) {
    define('ADMIN_PANEL', true);
}

require_once __DIR__ . "/../../includes/security_headers.php";

if (session_status() === PHP_SESSION_NONE) {

    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isHttps,
    ]);
    session_start();
}

/* ============================================================
   Idle session timeout (30 minutes of inactivity)
============================================================ */
const ADMIN_SESSION_TIMEOUT = 1800; // seconds

if (isset($_SESSION['admin_id'])) {

    if (
        isset($_SESSION['admin_last_activity']) &&
        (time() - $_SESSION['admin_last_activity']) > ADMIN_SESSION_TIMEOUT
    ) {
        $_SESSION = [];
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit;
    }

    $_SESSION['admin_last_activity'] = time();
}

/* ============================================================
   Require an authenticated admin
============================================================ */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* ============================================================
   CSRF helpers
============================================================ */
if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(): void
    {
        $valid =
            isset($_POST['csrf_token'], $_SESSION['csrf_token']) &&
            hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);

        if (!$valid) {
            http_response_code(403);
            die('Your session has expired or this form was submitted incorrectly. Please go back and try again.');
        }
    }
}
