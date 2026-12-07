<?php

require_once "includes/security_headers.php";
require_once "includes/session_init.php";
require_once "includes/db.php";
require_once "includes/csrf.php";

/* =========================
   AUTHENTICATION
========================= */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* =========================
   ROOM ID
========================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: rooms.php");
    exit();
}

$id = (int) $_GET["id"];

/* =========================
   GET ROOM
========================= */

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
    exit();
}

/* =========================
   PAGE INFO
========================= */

$pageTitle = "Book " . $room["title"] . " | Hotel Booking";
$pageDescription = "Complete your reservation for " . $room["title"] . ".";

require_once "includes/header.php";
require_once "includes/navbar.php";

/* =========================
   VARIABLES
========================= */

$error = "";
$success = "";

$full_name = $_SESSION["user_name"] ?? "";
$email = $_SESSION["user_email"] ?? "";
$phone = "";
$check_in = "";
$check_out = "";
$guests = 1;

/* =========================
   BOOKING
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* =========================
       CSRF
    ========================= */

    if (!csrf_valid()) {

        $error = "Your session has expired. Please refresh the page and try again.";

    } else {

        /* =========================
           GET FORM DATA
        ========================= */

        $full_name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");

        /*
         * datetime-local returns:
         *
         * 2026-08-10T14:30
         */

        $check_in = trim($_POST["check_in"] ?? "");
        $check_out = trim($_POST["check_out"] ?? "");

        $guests = (int) ($_POST["guests"] ?? 0);

        /* =========================
           VALIDATE DATETIME
        ========================= */

        $checkInDate = DateTime::createFromFormat(
            'Y-m-d\TH:i',
            $check_in
        );

        $checkOutDate = DateTime::createFromFormat(
            'Y-m-d\TH:i',
            $check_out
        );

        $validCheckIn =
            $checkInDate !== false &&
            $checkInDate->format('Y-m-d\TH:i') === $check_in;

        $validCheckOut =
            $checkOutDate !== false &&
            $checkOutDate->format('Y-m-d\TH:i') === $check_out;

        /* =========================
           VALIDATION
        ========================= */

        if (
            empty($full_name) ||
            empty($email) ||
            empty($phone) ||
            empty($check_in) ||
            empty($check_out)
        ) {

            $error = "Please fill in all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Invalid email address.";

        } elseif (!preg_match('/^[0-9+\-\s()]{6,20}$/', $phone)) {

            $error = "Please enter a valid phone number.";

        } elseif (!$validCheckIn || !$validCheckOut) {

            $error = "Please enter valid check-in and check-out date and time.";

        } elseif ($guests < 1 || $guests > 10) {

            $error = "Number of guests must be between 1 and 10.";

        } elseif ($checkInDate >= $checkOutDate) {

            $error = "Check-out must be after Check-in.";

        } elseif ($checkInDate < new DateTime()) {

            $error = "Check-in date and time cannot be in the past.";

        } else {

            /* =========================
               CONVERT TO MYSQL DATETIME
            ========================= */

            $checkInDB = $checkInDate->format("Y-m-d H:i:s");
            $checkOutDB = $checkOutDate->format("Y-m-d H:i:s");

            /* =========================
               CHECK ROOM AVAILABILITY
            ========================= */

            $checkBooking = $pdo->prepare("
                SELECT id
                FROM bookings
                WHERE room_id = ?
                AND check_in < ?
                AND check_out > ?
                LIMIT 1
            ");

            $checkBooking->execute([
                $id,
                $checkOutDB,
                $checkInDB
            ]);

            if ($checkBooking->fetch()) {

                $error = "This room is already booked for the selected date and time. Please choose another time or another room.";

            } else {

                /* =========================
                   INSERT BOOKING
                ========================= */

                $insert = $pdo->prepare("
                    INSERT INTO bookings
                    (
                        room_id,
                        full_name,
                        email,
                        phone,
                        check_in,
                        check_out,
                        guests,
                        created_at
                    )
                    VALUES
                    (?, ?, ?, ?, ?, ?, ?, NOW())
                ");

                $insert->execute([
                    $id,
                    $full_name,
                    $email,
                    $phone,
                    $checkInDB,
                    $checkOutDB,
                    $guests
                ]);

                $success = "Booking completed successfully!";

                /* Clear selected dates after success */
                $check_in = "";
                $check_out = "";
                $phone = "";
                $guests = 1;
            }
        }
    }
}

?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="booking-card shadow-lg border-0 rounded-4 mt-5">

                <!-- HEADER -->

                <div class="booking-header">

                    <h2 class="mb-0 fw-bold">

                        <i class="fa-solid fa-calendar-check me-2"></i>

                        Book Your Stay

                    </h2>

                </div>


                <div class="card-body p-5">

                    <!-- ERROR -->

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger booking-alert">

                            <i class="fa-solid fa-circle-exclamation me-2"></i>

                            <?= htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>

                    <?php endif; ?>


                    <!-- SUCCESS -->

                    <?php if ($success !== ""): ?>

                        <div class="alert alert-success booking-alert">

                            <i class="fa-solid fa-circle-check me-2"></i>

                            <?= htmlspecialchars(
                                $success,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>

                    <?php endif; ?>


                    <!-- ROOM -->

                    <div class="room-preview text-center mb-5">

                        <img
                            src="uploads/rooms/<?= htmlspecialchars(
                                $room["image"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="room-image"
                            alt="<?= htmlspecialchars(
                                $room["title"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            loading="lazy"
                        >

                        <h2 class="fw-bold mt-4">

                            <?= htmlspecialchars(
                                $room["title"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </h2>


                        <p class="text-muted room-description">

                            <?= htmlspecialchars(
                                $room["description"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>


                        <div class="room-price">

                            $<?= number_format(
                                $room["price"],
                                2
                            ) ?>

                            <span>/ Night</span>

                        </div>

                    </div>


                    <!-- FORM -->

                    <form
                        method="POST"
                        id="bookingForm"
                        novalidate
                    >

                        <?= csrf_field() ?>


                        <!-- NAME + EMAIL -->

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">

                                    <i class="fa-solid fa-user me-2"></i>

                                    Full Name

                                </label>

                                <input
                                    type="text"
                                    name="full_name"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $full_name,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    required
                                >

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">

                                    <i class="fa-solid fa-envelope me-2"></i>

                                    Email Address

                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $email,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    required
                                >

                            </div>

                        </div>


                        <!-- PHONE -->

                        <div class="mt-4">

                            <label class="form-label">

                                <i class="fa-solid fa-phone me-2"></i>

                                Phone Number

                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $phone,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                placeholder="+212 6XXXXXXXX"
                                required
                            >

                        </div>


                        <!-- DATE + TIME -->

                        <div class="row g-3 mt-1">

                            <!-- CHECK IN -->

                            <div class="col-md-6">

                                <label class="form-label">

                                    <i class="fa-solid fa-calendar-plus me-2"></i>

                                    Check In

                                </label>

                                <input
                                    type="datetime-local"
                                    id="check_in"
                                    name="check_in"
                                    class="form-control"
                                    min="<?= date("Y-m-d\TH:i") ?>"
                                    value="<?= htmlspecialchars(
                                        $check_in,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    required
                                >

                                <small class="text-muted">

                                    Select date and time

                                </small>

                            </div>


                            <!-- CHECK OUT -->

                            <div class="col-md-6">

                                <label class="form-label">

                                    <i class="fa-solid fa-calendar-minus me-2"></i>

                                    Check Out

                                </label>

                                <input
                                    type="datetime-local"
                                    id="check_out"
                                    name="check_out"
                                    class="form-control"
                                    min="<?= date("Y-m-d\TH:i") ?>"
                                    value="<?= htmlspecialchars(
                                        $check_out,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    required
                                >

                                <small class="text-muted">

                                    Select date and time

                                </small>

                            </div>

                        </div>


                        <!-- GUESTS -->

                        <div class="mt-4">

                            <label class="form-label">

                                <i class="fa-solid fa-users me-2"></i>

                                Guests

                            </label>

                            <select
                                name="guests"
                                class="form-select"
                                required
                            >

                                <?php for ($i = 1; $i <= 10; $i++): ?>

                                    <option
                                        value="<?= $i ?>"
                                        <?= $guests === $i ? "selected" : "" ?>
                                    >

                                        <?= $i ?>

                                        Guest<?= $i > 1 ? "s" : "" ?>

                                    </option>

                                <?php endfor; ?>

                            </select>

                        </div>


                        <!-- SUBMIT -->

                        <button
                            type="submit"
                            class="btn booking-btn w-100 mt-4"
                        >

                            <i class="fa-solid fa-circle-check me-2"></i>

                            Confirm Booking

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<style>

/* =========================
   PAGE
========================= */

body {
    background: #f6f7fb;
}


/* =========================
   CARD
========================= */

.booking-card {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
}


/* =========================
   HEADER
========================= */

.booking-header {
    background: linear-gradient(
        135deg,
        #f6c343,
        #d4a72c
    );

    color: #171717;

    text-align: center;

    padding: 22px;
}

.booking-header h2 {
    font-size: 27px;
}


/* =========================
   ROOM IMAGE
========================= */

.room-preview {
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.room-image {
    width: 100%;
    height: 320px;

    object-fit: cover;

    border-radius: 20px;

    box-shadow:
        0 15px 35px rgba(0,0,0,.12);
}


/* =========================
   ROOM TITLE
========================= */

.room-preview h2 {
    font-size: 30px;
}

.room-description {
    max-width: 600px;
    margin: 10px auto 15px;
    line-height: 1.7;
}


/* =========================
   PRICE
========================= */

.room-price {
    font-size: 32px;
    font-weight: 800;
    color: #d4a72c;
}

.room-price span {
    color: #6b7280;
    font-size: 17px;
    font-weight: 600;
}


/* =========================
   FORM
========================= */

.form-label {
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
}


.form-control,
.form-select {
    height: 54px;

    border-radius: 13px;

    border: 1px solid #dfe3e8;

    padding: 0 16px;

    font-size: 15px;

    transition: .25s;
}


.form-control:focus,
.form-select:focus {

    border-color: #d4a72c;

    box-shadow:
        0 0 0 4px rgba(212,167,44,.15);

}


/* =========================
   DATETIME
========================= */

input[type="datetime-local"] {
    cursor: pointer;
}


/* =========================
   BUTTON
========================= */

.booking-btn {

    height: 58px;

    border: none;

    border-radius: 14px;

    background:
        linear-gradient(
            135deg,
            #f6c343,
            #d4a72c
        );

    color: #171717;

    font-size: 18px;

    font-weight: 800;

    transition: .3s;

}


.booking-btn:hover {

    transform: translateY(-3px);

    box-shadow:
        0 12px 25px rgba(212,167,44,.30);

}


/* =========================
   ALERT
========================= */

.booking-alert {

    border: none;

    border-radius: 14px;

    padding: 16px 20px;

    font-weight: 600;

}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {

    .card-body {
        padding: 25px !important;
    }

    .room-image {
        height: 230px;
    }

    .room-preview h2 {
        font-size: 24px;
    }

    .room-price {
        font-size: 27px;
    }

}

</style>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const checkIn = document.getElementById("check_in");
    const checkOut = document.getElementById("check_out");
    const bookingForm = document.getElementById("bookingForm");


    /* =========================
       CHECK IN CHANGE
    ========================= */

    checkIn.addEventListener("change", function () {

        if (!this.value) {
            return;
        }

        /*
         * Checkout cannot be before check-in.
         */

        checkOut.min = this.value;

        /*
         * If checkout is before/equal to check-in,
         * clear it.
         */

        if (
            checkOut.value &&
            checkOut.value <= this.value
        ) {

            checkOut.value = "";

        }

    });


    /* =========================
       FORM VALIDATION
    ========================= */

    bookingForm.addEventListener("submit", function (e) {

        if (
            checkIn.value === "" ||
            checkOut.value === ""
        ) {

            alert(
                "Please select check-in and check-out date and time."
            );

            e.preventDefault();

            return;

        }


        if (checkIn.value >= checkOut.value) {

            alert(
                "Check-out must be after Check-in."
            );

            e.preventDefault();

            return;

        }

    });


    /*
     * If there is already a check-in value
     * after page reload, update checkout min.
     */

    if (checkIn.value) {

        checkOut.min = checkIn.value;

    }

});

</script>


<?php require_once "includes/footer.php"; ?>