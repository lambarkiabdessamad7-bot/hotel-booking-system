<?php

require_once "includes/auth.php";
require_once "../includes/db.php";
require_once "includes/upload.php";

$pageTitle = "Add Room";

require_once "includes/header.php";
require_once "includes/sidebar.php";

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    verify_csrf();

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $status = $_POST["status"];

    $hasImage = !empty($_FILES["image"]["name"]);

    if(
        empty($title) ||
        empty($description) ||
        empty($price) ||
        empty($status) ||
        !$hasImage
    ){

        $error = "Please fill all fields.";

    }elseif(!is_numeric($price) || $price <= 0){

        $error = "Please enter a valid price.";

    }elseif(!in_array($status, ["Available", "Booked"], true)){

        $error = "Please select a valid status.";

    }else{

        $upload = handle_room_image_upload($_FILES["image"], "../uploads/rooms");

        if(!$upload["ok"]){

            $error = $upload["error"];

        }else{

        $image = $upload["filename"];

        $stmt = $pdo->prepare("
        INSERT INTO rooms(title,description,price,status,image)
        VALUES(?,?,?,?,?)
        ");

        $stmt->execute([
            $title,
            $description,
            $price,
            $status,
            $image
        ]);

        $success = "Room added successfully.";

        }

    }

}

?>

<h1 class="page-title">

Add New Room

</h1>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

</div>

<?php endif; ?>

<?php if($success!=""): ?>

<div class="alert alert-success">

<?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>

</div>

<?php endif; ?>

<div class="table-box">

<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>

<div class="mb-3">

<label class="form-label">

Room Title

</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Price

</label>

<input
type="number"
name="price"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select">

<option value="Available">

Available

</option>

<option value="Booked">

Booked

</option>

</select>

</div>

<div class="mb-4">

<label class="form-label">

Image

</label>

<input
type="file"
name="image"
class="form-control"
accept=".jpg,.jpeg,.png"
required>

</div>

<button
class="btn btn-warning">

<i class="fa-solid fa-plus"></i>

Add Room

</button>

<a
href="rooms.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

<?php require_once "includes/footer.php"; ?>