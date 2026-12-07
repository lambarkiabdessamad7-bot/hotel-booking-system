<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

if(!isset($_GET["id"]) || !is_numeric($_GET["id"])){

    header("Location: users.php");
    exit();

}

$id = (int)$_GET["id"];

$stmt = $pdo->prepare("
SELECT id
FROM users
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

if($stmt->rowCount()==0){

    header("Location: users.php");
    exit();

}

$delete = $pdo->prepare("
DELETE FROM users
WHERE id=?
");

$delete->execute([$id]);

header("Location: users.php?deleted=1");
exit();

?>