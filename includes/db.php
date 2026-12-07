<?php

/**
 * Hide PHP errors/warnings/notices from visitors and log them instead.
 * Applies everywhere, since every page (root and admin) includes this
 * file. Does not change any page's logic - only what happens when an
 * unexpected error occurs.
 */
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../storage/php_errors.log');
error_reporting(E_ALL);

set_exception_handler(function ($e) {
    error_log("Uncaught exception: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    http_response_code(500);
    if (!headers_sent()) {
        header("Content-Type: text/html; charset=UTF-8");
    }
    echo "Something went wrong on our end. Please try again shortly.";
    exit;
});

$host = "localhost";
$port = "3307";
$dbname = "hotel_booking";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(503);
    die("We're unable to connect right now. Please try again in a moment.");
}