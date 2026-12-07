<?php
/**
 * includes/csrf.php
 *
 * Shared CSRF helpers for the customer-facing pages (login, register,
 * booking, password reset flow). Mirrors the same approach already
 * used in admin/includes/auth.php, kept as a separate small file here
 * since these pages don't share one common "logged in" guard the way
 * the admin pages do.
 *
 * Assumes a session has already been started by the including page.
 */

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

if (!function_exists('csrf_valid')) {
    function csrf_valid(): bool
    {
        return
            isset($_POST['csrf_token'], $_SESSION['csrf_token']) &&
            hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }
}
