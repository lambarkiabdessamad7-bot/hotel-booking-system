<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if(!isset($_GET["id"]) || !is_numeric($_GET["id"])){

    header("Location: bookings.php");
    exit;

}

$id = (int)$_GET["id"];

/* رجع الغرفة Available قبل حذف الحجز */

$stmt = $pdo->prepare("SELECT room_id FROM bookings WHERE id=?");
$stmt->execute([$id]);

$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if($booking){

    $update = $pdo->prepare("
    UPDATE rooms
    SET status='Available'
    WHERE id=?
    ");

    $update->execute([$booking["room_id"]]);

    $delete = $pdo->prepare("
    DELETE FROM bookings
    WHERE id=?
    ");

    $delete->execute([$id]);

}

header("Location: bookings.php");
exit;