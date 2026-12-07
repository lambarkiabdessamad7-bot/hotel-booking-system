<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: messages.php");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $pdo->prepare("SELECT id FROM contact_messages WHERE id = ? LIMIT 1");
$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    $delete = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $delete->execute([$id]);
}

header("Location: messages.php?deleted=1");
exit;
