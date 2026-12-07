<?php
/**
 * includes/security_headers.php
 *
 * Sends baseline HTTP security headers. Included as the very first
 * thing on every entry-point page (root pages and admin pages) -
 * before any HTML output, so the headers always make it to the
 * response.
 *
 * Safe to include multiple times / from multiple layers (header()
 * calls simply overwrite the same header name), and has no effect
 * on page behavior or markup.
 */

if (!headers_sent()) {

    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("Referrer-Policy: strict-origin-when-cross-origin");

    // Legacy header, ignored by modern browsers but harmless to send
    // for older clients / defense in depth.
    header("X-XSS-Protection: 1; mode=block");

    // Content-Security-Policy: allow the CDNs this project already
    // depends on (Bootstrap, Font Awesome, Google Fonts, Chart.js),
    // plus a Google Maps embed on the contact page. 'unsafe-inline'
    // is required because several existing pages use inline <style>
    // and <script> blocks (e.g. admin dashboard charts, the contact
    // form) - tightening that further would mean rewriting those
    // pages' markup, which is out of scope for a compatibility-first
    // hardening pass.
    header(
        "Content-Security-Policy: " .
        "default-src 'self'; " .
        "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; " .
        "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; " .
        "font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com; " .
        "img-src 'self' data: https:; " .
        "frame-src https://maps.google.com https://www.google.com; " .
        "connect-src 'self'; " .
        "object-src 'none'; " .
        "base-uri 'self'; " .
        "form-action 'self'"
    );

    if (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    ) {
        header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
    }
}
