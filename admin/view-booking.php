<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Booking Details";


/* =========================================================
   CHECK BOOKING ID
========================================================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location: bookings.php");
    exit();

}

$id = (int) $_GET["id"];


/* =========================================================
   GET BOOKING
========================================================= */

$stmt = $pdo->prepare("
    SELECT
        bookings.*,
        rooms.title AS room_title,
        rooms.description AS room_description,
        rooms.price AS room_price,
        rooms.image AS room_image
    FROM bookings
    INNER JOIN rooms
        ON bookings.room_id = rooms.id
    WHERE bookings.id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$booking = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$booking) {

    header("Location: bookings.php");
    exit();

}


/* =========================================================
   CALCULATE TOTAL
========================================================= */

$checkIn = new DateTime($booking["check_in"]);
$checkOut = new DateTime($booking["check_out"]);

$days = $checkIn->diff($checkOut)->days;

$total = $days * (float) $booking["room_price"];


/* =========================================================
   HEADER + SIDEBAR
========================================================= */

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>


<div class="container-fluid py-4">


    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="page-title mb-1">
                Booking Details
            </h1>

            <p class="text-muted mb-0">
                View reservation information.
            </p>

        </div>


        <a
            href="bookings.php"
            class="btn btn-outline-secondary">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Back to Bookings

        </a>

    </div>



    <div class="row g-4">


        <!-- =================================================
             CUSTOMER
        ================================================== -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4 text-center">


                    <div class="booking-avatar mx-auto mb-3">

                        <?= htmlspecialchars(
                            strtoupper(
                                substr(
                                    $booking["full_name"],
                                    0,
                                    1
                                )
                            ),
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>


                    <h3 class="fw-bold">

                        <?= htmlspecialchars(
                            $booking["full_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </h3>


                    <p class="text-muted mb-4">

                        <?= htmlspecialchars(
                            $booking["email"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </p>


                    <hr>


                    <div class="text-start">


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-phone me-2"></i>
                                Phone
                            </span>

                            <strong>

                                <?= htmlspecialchars(
                                    $booking["phone"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>

                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-users me-2"></i>
                                Guests
                            </span>

                            <strong>

                                <?= (int) $booking["guests"] ?>

                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-calendar me-2"></i>
                                Booking Date
                            </span>

                            <strong>

                                <?= date(
                                    "d M Y",
                                    strtotime($booking["created_at"])
                                ) ?>

                            </strong>

                        </div>


                    </div>


                </div>

            </div>

        </div>



        <!-- =================================================
             BOOKING INFORMATION
        ================================================== -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">


                    <h4 class="fw-bold mb-4">

                        Reservation Information

                    </h4>


                    <!-- ROOM -->

                    <div class="d-flex align-items-center gap-3 mb-4">


                        <img
                            src="../uploads/rooms/<?= htmlspecialchars(
                                $booking["room_image"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            width="120"
                            height="80"
                            class="rounded-3"
                            style="object-fit:cover;"
                            alt="Room"
                        >


                        <div>

                            <h5 class="fw-bold mb-1">

                                <?= htmlspecialchars(
                                    $booking["room_title"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>

                            </h5>


                            <p class="text-muted mb-0">

                                <?= htmlspecialchars(
                                    $booking["room_description"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>

                            </p>

                        </div>


                    </div>


                    <hr>


                    <!-- DATES -->

                    <div class="row g-4 mt-2">


                        <div class="col-md-6">

                            <div class="booking-box">

                                <small class="text-muted">
                                    Check In
                                </small>

                                <h5 class="fw-bold mb-0 text-info">

                                    <?= date(
                                        "d M Y / H:i A",
                                        strtotime($booking["check_in"])
                                    ) ?>

                                </h5>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="booking-box">

                                <small class="text-muted">
                                    Check Out
                                </small>

                                <h5 class="fw-bold mb-0 text-danger">

                                    <?= date(
                                        "d M Y / H:i A",
                                        strtotime($booking["check_out"])
                                    ) ?>

                                </h5>

                            </div>

                        </div>


                    </div>


                    <!-- PAYMENT -->

                    <div class="row g-4 mt-2">


                        <div class="col-md-4">

                            <div class="booking-box">

                                <small class="text-muted">
                                    Nights
                                </small>

                                <h4 class="fw-bold">

                                    <?= $days ?>

                                </h4>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="booking-box">

                                <small class="text-muted">
                                    Price / Night
                                </small>

                                <h4 class="fw-bold">

                                    $<?= number_format(
                                        $booking["room_price"],
                                        2
                                    ) ?>

                                </h4>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="booking-box">

                                <small class="text-muted">
                                    Total
                                </small>

                                <h4 class="fw-bold text-success">

                                    $<?= number_format(
                                        $total,
                                        2
                                    ) ?>

                                </h4>

                            </div>

                        </div>


                    </div>


                </div>

            </div>

        </div>


    </div>


</div>



<style>

.booking-avatar {

    width: 90px;
    height: 90px;

    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(
        135deg,
        #f59e0b,
        #fbbf24
    );

    color: white;

    font-size: 36px;

    font-weight: 700;

}


.info-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;

    padding: 14px 0;

    border-bottom: 1px solid #eef0f3;

}


.info-row:last-child {

    border-bottom: none;

}


.info-row span {

    color: #6b7280;

}


.booking-box {

    background: #f8fafc;

    border-radius: 14px;

    padding: 18px;

    height: 100%;

}


</style>



<?php require_once "includes/footer.php"; ?>

</body>

</html>