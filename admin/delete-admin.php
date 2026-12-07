<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if(!isset($_GET["id"]) || !is_numeric($_GET["id"])){

    header("Location: admins.php");
    exit();

}

$id = (int)$_GET["id"];

// Don't allow an admin to delete the account they're currently logged in as.
if($id === (int)$_SESSION["admin_id"]){

    header("Location: admins.php?error=self");
    exit();

}

$totalAdmins = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

// Always keep at least one admin account.
if($totalAdmins <= 1){

    header("Location: admins.php?error=last");
    exit();

}

$stmt = $pdo->prepare("SELECT id FROM admins WHERE id=? LIMIT 1");
$stmt->execute([$id]);

if($stmt->rowCount() > 0){

    $delete = $pdo->prepare("DELETE FROM admins WHERE id=?");
    $delete->execute([$id]);

    header("Location: admins.php?deleted=1");
    exit();

}

header("Location: admins.php");
exit();
