<?php

require_once "includes/auth.php";
require_once "../includes/db.php";
require_once "includes/upload.php";

$pageTitle = "Edit Room";

require_once "includes/header.php";
require_once "includes/sidebar.php";


/*
|--------------------------------------------------------------------------
| Check Room ID
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET["id"]) ||
    !is_numeric($_GET["id"])
) {

    header("Location: rooms.php");
    exit;
}


$id = (int) $_GET["id"];


/*
|--------------------------------------------------------------------------
| Get Room
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM rooms
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$room = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$room) {

    header("Location: rooms.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Messages
|--------------------------------------------------------------------------
*/

$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| Update Room
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();


    $title = trim($_POST["title"] ?? "");

    $description = trim(
        $_POST["description"] ?? ""
    );

    $price = $_POST["price"] ?? "";

    $status = $_POST["status"] ?? "";


    $image = $room["image"];


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        empty($title) ||
        empty($description) ||
        empty($price) ||
        empty($status)
    ) {

        $error = "Please fill all fields.";

    }


    elseif (
        !is_numeric($price) ||
        $price <= 0
    ) {

        $error = "Please enter a valid price.";

    }


    elseif (
        !in_array(
            $status,
            ["Available", "Blocked"],
            true
        )
    ) {

        $error = "Please select a valid status.";

    }


    else {

        $uploadFailed = false;


        /*
        |--------------------------------------------------------------------------
        | Upload New Image
        |--------------------------------------------------------------------------
        */

        if (
            !empty($_FILES["image"]["name"])
        ) {

            $upload = handle_room_image_upload(
                $_FILES["image"],
                "../uploads/rooms"
            );


            if (!$upload["ok"]) {

                $error = $upload["error"];

                $uploadFailed = true;

            }

            else {

                $image = $upload["filename"];

            }
        }


        /*
        |--------------------------------------------------------------------------
        | Update Database
        |--------------------------------------------------------------------------
        */

        if (!$uploadFailed) {

            $update = $pdo->prepare("
                UPDATE rooms
                SET
                    title = ?,
                    description = ?,
                    price = ?,
                    status = ?,
                    image = ?
                WHERE id = ?
            ");


            $update->execute([
                $title,
                $description,
                $price,
                $status,
                $image,
                $id
            ]);


            $success =
                "Room updated successfully.";


            /*
            |--------------------------------------------------------------------------
            | Refresh Room Data
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                SELECT *
                FROM rooms
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);

            $room =
                $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}

?>


<h1 class="page-title">

    Edit Room

</h1>


<?php if ($error !== ""): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars(
            $error,
            ENT_QUOTES,
            "UTF-8"
        ) ?>

    </div>

<?php endif; ?>


<?php if ($success !== ""): ?>

    <div class="alert alert-success">

        <?= htmlspecialchars(
            $success,
            ENT_QUOTES,
            "UTF-8"
        ) ?>

    </div>

<?php endif; ?>


<div class="table-box">


    <form
        method="POST"
        enctype="multipart/form-data"
    >


        <?= csrf_field() ?>


        <!-- ROOM TITLE -->

        <div class="mb-3">

            <label class="form-label">

                Room Title

            </label>


            <input
                type="text"
                name="title"
                class="form-control"
                value="<?= htmlspecialchars(
                    $room["title"],
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
                required
            >

        </div>


        <!-- DESCRIPTION -->

        <div class="mb-3">

            <label class="form-label">

                Description

            </label>


            <textarea
                name="description"
                class="form-control"
                rows="5"
                required
            ><?= htmlspecialchars(
                $room["description"],
                ENT_QUOTES,
                "UTF-8"
            ) ?></textarea>

        </div>


        <!-- PRICE -->

        <div class="mb-3">

            <label class="form-label">

                Price

            </label>


            <input
                type="number"
                name="price"
                class="form-control"
                value="<?= htmlspecialchars(
                    $room["price"],
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
                min="0.01"
                step="0.01"
                required
            >

        </div>


        <!-- STATUS -->

        <div class="mb-3">

            <label class="form-label">

                Status

            </label>


            <select
                name="status"
                class="form-select"
                required
            >

                <option
                    value="Available"
                    <?= $room["status"] === "Available"
                        ? "selected"
                        : "" ?>
                >

                    Available

                </option>


                <option
                    value="Blocked"
                    <?= $room["status"] === "Blocked"
                        ? "selected"
                        : "" ?>
                >

                    Blocked

                </option>

            </select>


            <div class="form-text">

                <i class="fa-solid fa-circle-info me-1"></i>

                Blocked rooms cannot be reserved by clients.

            </div>

        </div>


        <!-- CURRENT IMAGE -->

        <div class="mb-3">

            <label class="form-label">

                Current Image

            </label>


            <br>


            <img
                src="../uploads/rooms/<?= htmlspecialchars(
                    $room["image"],
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
                width="180"
                height="130"
                class="rounded shadow mb-3"
                style="object-fit: cover;"
                alt="Room image"
            >

        </div>


        <!-- CHANGE IMAGE -->

        <div class="mb-4">

            <label class="form-label">

                Change Image

            </label>


            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png"
            >

        </div>


        <!-- BUTTONS -->

        <button
            type="submit"
            class="btn btn-warning"
        >

            <i class="fa-solid fa-floppy-disk me-1"></i>

            Save Changes

        </button>


        <a
            href="rooms.php"
            class="btn btn-secondary"
        >

            <i class="fa-solid fa-arrow-left me-1"></i>

            Back

        </a>


    </form>


</div>


<?php require_once "includes/footer.php"; ?>