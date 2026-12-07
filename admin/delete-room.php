<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if(!isset($_GET["id"]) || !is_numeric($_GET["id"])){
    header("Location: rooms.php");
    exit;
}

$id = (int)$_GET["id"];

$stmt = $pdo->prepare("SELECT image FROM rooms WHERE id=?");
$stmt->execute([$id]);

$room = $stmt->fetch(PDO::FETCH_ASSOC);

if($room){

    $imagePath = "../uploads/rooms/".basename($room["image"]);

    if(file_exists($imagePath)){
        unlink($imagePath);
    }

    $delete = $pdo->prepare("DELETE FROM rooms WHERE id=?");
    $delete->execute([$id]);

}

header("Location: rooms.php");
exit;

?>