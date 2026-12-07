<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "User Details";


/* =========================================================
   CHECK USER ID
========================================================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: users.php");
    exit();
}

$id = (int) $_GET["id"];


/* =========================================================
   GET USER
========================================================= */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: users.php");
    exit();
}


/* =========================================================
   GET USER BOOKINGS
========================================================= */

$bookingStmt = $pdo->prepare("
    SELECT
        bookings.id,
        bookings.check_in,
        bookings.check_out,
        bookings.guests,
        bookings.created_at,

        rooms.title AS room_title,
        rooms.price AS room_price,
        rooms.image AS room_image

    FROM bookings

    INNER JOIN rooms
        ON bookings.room_id = rooms.id

    WHERE bookings.email = ?

    ORDER BY bookings.id DESC
");

$bookingStmt->execute([
    $user["email"]
]);

$bookings = $bookingStmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   CALCULATE STATISTICS
========================================================= */

$totalBookings = count($bookings);

$totalSpent = 0;

foreach ($bookings as $booking) {

    $checkIn = new DateTime($booking["check_in"]);
    $checkOut = new DateTime($booking["check_out"]);

    $days = $checkIn->diff($checkOut)->days;

    $totalSpent += $days * (float) $booking["room_price"];
}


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
                User Details
            </h1>

            <p class="text-muted mb-0">
                View user information and booking history.
            </p>

        </div>


        <a
            href="users.php"
            class="btn btn-outline-secondary">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Back to Users

        </a>

    </div>



    <div class="row g-4">


        <!-- =================================================
             USER INFORMATION
        ================================================== -->

        <div class="col-lg-4">


            <div class="card border-0 shadow-sm rounded-4 h-100">


                <div class="card-body p-4 text-center">


                    <!-- USER AVATAR -->

                    <div
                        class="user-details-avatar mx-auto mb-3">

                        <?= htmlspecialchars(
                            strtoupper(
                                substr(
                                    $user["full_name"],
                                    0,
                                    1
                                )
                            ),
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </div>


                    <!-- NAME -->

                    <h3 class="fw-bold mb-1">

                        <?= htmlspecialchars(
                            $user["full_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </h3>


                    <!-- EMAIL -->

                    <p class="text-muted mb-4">

                        <?= htmlspecialchars(
                            $user["email"],
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>

                    </p>


                    <hr>


                    <!-- USER INFO -->

                    <div class="text-start">


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-envelope me-2"></i>
                                Email
                            </span>

                            <strong>
                                <?= htmlspecialchars(
                                    $user["email"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>
                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-calendar me-2"></i>
                                Joined
                            </span>

                            <strong>

                                <?= date(
                                    "d M Y",
                                    strtotime($user["created_at"])
                                ) ?>

                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                <i class="fa-solid fa-circle-check me-2"></i>
                                Status
                            </span>

                            <span class="badge bg-success">
                                Active
                            </span>

                        </div>


                    </div>


                </div>


            </div>


        </div>



        <!-- =================================================
             BOOKING HISTORY
        ================================================== -->

        <div class="col-lg-8">


            <div class="card border-0 shadow-sm rounded-4">


                <div class="card-body p-4">


                    <div
                        class="d-flex justify-content-between align-items-center mb-4">

                        <div>

                            <h4 class="fw-bold mb-1">
                                Booking History
                            </h4>

                            <small class="text-muted">
                                All reservations made by this user
                            </small>

                        </div>


                        <span class="badge bg-primary px-3 py-2">

                            <?= $totalBookings ?>

                            Booking<?= $totalBookings != 1 ? "s" : "" ?>

                        </span>

                    </div>



                    <?php if ($totalBookings > 0): ?>


                        <div class="table-responsive">


                            <table class="table align-middle">


                                <thead>

                                    <tr>

                                        <th>Room</th>

                                        <th>Check In</th>

                                        <th>Check Out</th>

                                        <th>Guests</th>

                                        <th>Total</th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php foreach ($bookings as $booking): ?>


                                    <?php

                                    $checkIn = new DateTime(
                                        $booking["check_in"]
                                    );

                                    $checkOut = new DateTime(
                                        $booking["check_out"]
                                    );

                                    $days = $checkIn->diff(
                                        $checkOut
                                    )->days;

                                    $total =
                                        $days *
                                        (float) $booking["room_price"];

                                    ?>


                                    <tr>


                                        <!-- ROOM -->

                                        <td>

                                            <div
                                                class="d-flex align-items-center gap-3">


                                                <img
                                                    src="../uploads/rooms/<?= htmlspecialchars(
                                                        $booking["room_image"],
                                                        ENT_QUOTES,
                                                        "UTF-8"
                                                    ) ?>"
                                                    width="65"
                                                    height="50"
                                                    class="rounded-3"
                                                    style="object-fit:cover;"
                                                    alt="Room"
                                                >


                                                <div>

                                                    <strong>

                                                        <?= htmlspecialchars(
                                                            $booking["room_title"],
                                                            ENT_QUOTES,
                                                            "UTF-8"
                                                        ) ?>

                                                    </strong>

                                                </div>


                                            </div>

                                        </td>



                                        <!-- CHECK IN -->

                                        <td>

                                            <?= date(
                                                "d M Y",
                                                strtotime(
                                                    $booking["check_in"]
                                                )
                                            ) ?>

                                        </td>



                                        <!-- CHECK OUT -->

                                        <td>

                                            <?= date(
                                                "d M Y",
                                                strtotime(
                                                    $booking["check_out"]
                                                )
                                            ) ?>

                                        </td>



                                        <!-- GUESTS -->

                                        <td>

                                            <span class="badge bg-light text-dark">

                                                <?= (int) $booking["guests"] ?>

                                                <i class="fa-solid fa-user ms-1"></i>

                                            </span>

                                        </td>



                                        <!-- TOTAL -->

                                        <td>

                                            <strong class="text-success">

                                                $<?= number_format(
                                                    $total,
                                                    2
                                                ) ?>

                                            </strong>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                                </tbody>


                            </table>


                        </div>


                    <?php else: ?>


                        <div class="empty-state">

                            <i class="fa-solid fa-calendar-xmark"></i>

                            <h5>
                                No bookings yet
                            </h5>

                            <p>
                                This user hasn't made any reservations.
                            </p>

                        </div>


                    <?php endif; ?>


                </div>


            </div>


        </div>


    </div>



    <!-- =================================================
         STATISTICS
    ================================================== -->

    <div class="row g-4 mt-1">


        <!-- TOTAL BOOKINGS -->

        <div class="col-md-4">


            <div class="card border-0 shadow-sm rounded-4 stat-card">


                <div class="card-body p-4">


                    <div class="d-flex align-items-center gap-3">


                        <div class="stat-icon bg-primary-subtle text-primary">

                            <i class="fa-solid fa-calendar-check"></i>

                        </div>


                        <div>

                            <small class="text-muted">
                                Total Bookings
                            </small>

                            <h3 class="fw-bold mb-0">

                                <?= $totalBookings ?>

                            </h3>

                        </div>


                    </div>


                </div>


            </div>


        </div>



        <!-- TOTAL SPENT -->

        <div class="col-md-4">


            <div class="card border-0 shadow-sm rounded-4 stat-card">


                <div class="card-body p-4">


                    <div class="d-flex align-items-center gap-3">


                        <div class="stat-icon bg-success-subtle text-success">

                            <i class="fa-solid fa-dollar-sign"></i>

                        </div>


                        <div>

                            <small class="text-muted">
                                Total Spent
                            </small>

                            <h3 class="fw-bold text-success mb-0">

                                $<?= number_format(
                                    $totalSpent,
                                    2
                                ) ?>

                            </h3>

                        </div>


                    </div>


                </div>


            </div>


        </div>



        <!-- ACCOUNT STATUS -->

        <div class="col-md-4">


            <div class="card border-0 shadow-sm rounded-4 stat-card">


                <div class="card-body p-4">


                    <div class="d-flex align-items-center gap-3">


                        <div class="stat-icon bg-info-subtle text-info">

                            <i class="fa-solid fa-user-check"></i>

                        </div>


                        <div>

                            <small class="text-muted">
                                Account Status
                            </small>

                            <h3 class="fw-bold text-success mb-0">
                                Active
                            </h3>

                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</div>



<style>


/* =========================================================
   USER DETAILS
========================================================= */

.user-details-avatar {

    width: 110px;
    height: 110px;

    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(
        135deg,
        #2563eb,
        #60a5fa
    );

    color: white;

    font-size: 42px;

    font-weight: 700;

    box-shadow:
        0 10px 25px rgba(37,99,235,.25);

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


.info-row span:first-child {

    color: #6b7280;

}


.table thead th {

    background: #f8fafc;

    border-bottom: 1px solid #e5e7eb;

    font-weight: 600;

    color: #374151;

    padding: 14px;

}


.table tbody td {

    padding: 14px;

}


.stat-card {

    transition: .25s ease;

}


.stat-card:hover {

    transform: translateY(-3px);

}


.stat-icon {

    width: 52px;

    height: 52px;

    border-radius: 14px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 20px;

}


.empty-state {

    text-align: center;

    padding: 50px 20px;

    color: #6b7280;

}


.empty-state i {

    font-size: 45px;

    margin-bottom: 15px;

    opacity: .5;

}


</style>


<?php

require_once "includes/footer.php";

?>