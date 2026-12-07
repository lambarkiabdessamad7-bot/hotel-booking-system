<?php
/**
 * includes/session_init.php
 *
 * Hardened session bootstrap for the customer-facing pages.
 * Replaces a raw session_start() call - use exactly the same
 * $_SESSION keys afterward (user_id, user_email, reset_email,
 * verified_email, csrf_token, etc.) with no renaming.
 *
 * - Sets secure cookie flags (HttpOnly, SameSite, Secure when HTTPS).
 * - Adds a 30-minute inactivity timeout that logs the visitor out
 *   automatically (mirrors the same idea already used for admins).
 *
 * Safe to include multiple times per request via require_once, and
 * safe even if a session was already started elsewhere first.
 */


if (session_status() === PHP_SESSION_NONE) {

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isHttps,
    ]);

    session_start();
}

const SITE_SESSION_TIMEOUT = 1800; // 30 minutes

// Only time out sessions that actually represent a logged-in user -
// anonymous visitors browsing rooms/about/etc. aren't affected.
if (isset($_SESSION['user_id'])) {

    if (
        isset($_SESSION['last_activity']) &&
        (time() - $_SESSION['last_activity']) > SITE_SESSION_TIMEOUT
    ) {
        $_SESSION = [];
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit;
    }

    $_SESSION['last_activity'] = time();
}
