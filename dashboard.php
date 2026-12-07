<?php   

require_once "includes/scroll.php";

require_once "includes/security_headers.php";
require_once "includes/session_init.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$pageTitle = "My Dashboard | Hotel Booking";
$pageDescription = "View and manage your bookings.";

require_once "includes/header.php";
require_once "includes/navbar.php";


/*
|--------------------------------------------------------------------------
| Get User Bookings
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        bookings.*,
        rooms.title,
        rooms.description,
        rooms.price,
        rooms.image
    FROM bookings
    INNER JOIN rooms
        ON bookings.room_id = rooms.id
    WHERE bookings.email = ?
    ORDER BY bookings.check_in DESC
");

$stmt->execute([
    $_SESSION["user_email"]
]);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Booking Statistics
|--------------------------------------------------------------------------
*/

$today = date("Y-m-d H:i");

$totalBookings = count($bookings);
$upcomingCount = 0;
$activeCount = 0;
$completedCount = 0;

foreach ($bookings as $booking) {

    if ($booking["check_out"] <= $today) {

        $completedCount++;

    } elseif (
        $booking["check_in"] <= $today &&
        $today < $booking["check_out"]
    ) {

        $activeCount++;

    } else {

        $upcomingCount++;
    }
}

?>

<section class="dashboard-section">

    <div class="container">

        <!-- HEADER -->
        <div class="dashboard-header">

            <div>

                <span class="welcome-label">
                    <i class="fa-solid fa-hotel"></i>
                    HOTEL BOOKING
                </span>

                <h1>
                    Welcome back,
                    <span>
                        <?= htmlspecialchars(
                            $_SESSION["user_name"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>
                    
                </h1>

                <p>
                    Manage your reservations and view your stay details.
                </p>

            </div>

            <a href="profile.php" class="profile-btn">
                <i class="fa-solid fa-user-pen"></i>
                Edit Profile
            </a>

        </div>


        <!-- STATISTICS -->
        <div class="stats-grid">

            <!-- TOTAL -->
            <div class="stat-card">

                <div class="stat-icon total-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <div>
                    <span>Total Bookings</span>
                    <h2><?= $totalBookings ?></h2>
                </div>

            </div>


            <!-- UPCOMING -->
            <div class="stat-card">

                <div class="stat-icon upcoming-icon">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>

                <div>
                    <span>Upcoming Stays</span>
                    <h2><?= $upcomingCount ?></h2>
                </div>

            </div>


            <!-- ACTIVE -->
            <div class="stat-card">

                <div class="stat-icon active-icon">
                    <i class="fa-solid fa-bed"></i>
                </div>

                <div>
                    <span>Active Stay</span>
                    <h2><?= $activeCount ?></h2>
                </div>

            </div>


            <!-- COMPLETED -->
            <div class="stat-card">

                <div class="stat-icon completed-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <span>Completed</span>
                    <h2><?= $completedCount ?></h2>
                </div>

            </div>

        </div>


        <!-- BOOKINGS HEADER -->
        <div class="bookings-header">

            <div>

                <h2>
                    <i class="fa-solid fa-suitcase-rolling"></i>
                    My Bookings
                </h2>

                <p>
                    Your reservation history
                </p>

            </div>

            <a href="rooms.php" class="new-booking-btn">
                <i class="fa-solid fa-plus"></i>
                New Booking
            </a>

        </div>


        <!-- BOOKINGS -->
        <?php if ($totalBookings > 0): ?>

            <div class="booking-grid">

                <?php foreach ($bookings as $booking): ?>

                    <?php

                    /*
                    |--------------------------------------------------------------------------
                    | Calculate Nights
                    |--------------------------------------------------------------------------
                    */

                    $checkIn = new DateTime($booking["check_in"]);
                    $checkOut = new DateTime($booking["check_out"]);

                    $nights = $checkIn->diff($checkOut)->days;

                    $totalPrice = $nights * (float)$booking["price"];


                    /*
                    |--------------------------------------------------------------------------
                    | Status
                    |--------------------------------------------------------------------------
                    */

                    if ($booking["check_out"] <= $today) {

                        $status = "Completed";
                        $statusClass = "completed";
                        $statusIcon = "fa-circle-check";

                    } elseif (
                        $booking["check_in"] <= $today &&
                        $today < $booking["check_out"]
                    ) {

                        $status = "Active";
                        $statusClass = "active";
                        $statusIcon = "fa-bed";

                    } else {

                        $status = "Upcoming";
                        $statusClass = "upcoming";
                        $statusIcon = "fa-calendar-check";
                    }

                    ?>

                    <div class="booking-card">

                        <!-- ROOM IMAGE -->

                        <div class="booking-image-wrapper">

                            <img
                                src="uploads/rooms/<?= htmlspecialchars(
                                    $booking["image"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                alt="<?= htmlspecialchars(
                                    $booking["title"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                class="booking-image"
                                loading="lazy"
                            >

                            <div class="booking-status <?= $statusClass ?>">

                                <i class="fa-solid <?= $statusIcon ?>"></i>

                                <?= $status ?>

                            </div>

                        </div>


                        <!-- CONTENT -->

                        <div class="booking-content">

                            <div class="booking-title-row">

                                <div>

                                    <span class="room-label">
                                        ROOM
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars(
                                            $booking["title"],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </h3>

                                </div>

                                <div class="price">

                                    $<?= number_format(
                                        $booking["price"],
                                        2
                                    ) ?>

                                    <small>/ night</small>

                                </div>

                            </div>


                            <?php if (!empty($booking["description"])): ?>

                                <p class="booking-description">

                                    <?= htmlspecialchars(
                                        $booking["description"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </p>

                            <?php endif; ?>


                            <!-- DETAILS -->

                            <div class="booking-details">

                                <div class="detail-item">

                                    <div class="detail-icon">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>

                                    <div>

                                        <span>Check In</span>

                                        <h5 class="text-info">
                                           <?= date("d M Y / H:i A", strtotime(htmlspecialchars($booking["check_in"], ENT_QUOTES, 'UTF-8'))) ?>
                                        </h5>

                                    </div>

                                </div>


                                <div class="detail-item">

                                    <div class="detail-icon">
                                        <i class="fa-solid fa-calendar-xmark"></i>
                                    </div>

                                    <div>

                                        <span>Check Out</span>

                                        <h5 class="text-danger">
                                            <?= date("d M Y / H:i A", strtotime(htmlspecialchars($booking["check_out"], ENT_QUOTES, 'UTF-8'))) ?>
                                        </h5>

                                    </div>

                                </div>


                                <div class="detail-item">

                                    <div class="detail-icon">
                                        <i class="fa-solid fa-users"></i>
                                    </div>

                                    <div>

                                        <span>Guests</span>

                                        <strong>
                                            <?= (int)$booking["guests"] ?>
                                            <?= (int)$booking["guests"] === 1 ? "Guest" : "Guests" ?>
                                        </strong>

                                    </div>

                                </div>


                                <div class="detail-item">

                                    <div class="detail-icon">
                                        <i class="fa-solid fa-moon"></i>
                                    </div>

                                    <div>

                                        <span>Duration</span>

                                        <strong>
                                            <?= $nights ?>
                                            <?= $nights === 1 ? "Night" : "Nights" ?>
                                        </strong>

                                    </div>

                                </div>

                            </div>


                            <!-- FOOTER -->

                            <div class="booking-footer">

                                <div>

                                    <span>Total Stay</span>

                                    <strong class="text-success">
                                        $<?= number_format(
                                            $totalPrice,
                                            2
                                        ) ?>
                                    </strong>

                                </div>

                                

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>


            <!-- EMPTY STATE -->

            <div class="empty-bookings">

                <div class="empty-icon">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>

                <h2>
                    No bookings yet
                </h2>

                <p>
                    You haven't made any reservations yet.
                    Start planning your next stay.
                </p>

                <a href="rooms.php" class="new-booking-btn">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    Browse Rooms

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>


<style>

/* =========================================================
   DASHBOARD
========================================================= */

.dashboard-section {
    padding: 120px 0 70px;
    background:
        linear-gradient(
            135deg,
            #f8fafc 0%,
            #ffffff 50%,
            #f8fafc 100%
        );
    min-height: 100vh;
}


/* =========================================================
   HEADER
========================================================= */

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
    margin-bottom: 35px;
}

.welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #b8912c;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.dashboard-header h1 {
    margin: 0;
    font-size: 34px;
    font-weight: 800;
    color: #111827;
}

.dashboard-header h1 span {
    color: #b8912c;
}

.dashboard-header p {
    margin: 8px 0 0;
    color: #6b7280;
    font-size: 15px;
}

.profile-btn,
.new-booking-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    text-decoration: none;
    transition: .3s;
}

.profile-btn {
    padding: 12px 20px;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    color: #374151;
    background: #fff;
    font-weight: 600;
}

.profile-btn:hover {
    color: #fff;
    background: #111827;
    border-color: #111827;
    transform: translateY(-2px);
}


/* =========================================================
   STATS
========================================================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 50px;
}

.stat-card {
    background: #fff;
    border: 1px solid #eef0f3;
    border-radius: 20px;
    padding: 22px;
    display: flex;
    align-items: center;
    gap: 17px;
    box-shadow: 0 8px 25px rgba(15, 23, 42, .06);
    transition: .3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(15, 23, 42, .10);
}

.stat-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.total-icon {
    background: #fff4d6;
    color: #b8912c;
}

.upcoming-icon {
    background: #e8f0ff;
    color: #2563eb;
}

.active-icon {
    background: #e6f8ef;
    color: #15945b;
}

.completed-icon {
    background: #f1f3f5;
    color: #6b7280;
}

.stat-card span {
    color: #6b7280;
    font-size: 13px;
    display: block;
    margin-bottom: 4px;
}

.stat-card h2 {
    margin: 0;
    font-size: 27px;
    font-weight: 800;
    color: #111827;
}


/* =========================================================
   BOOKINGS HEADER
========================================================= */

.bookings-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.bookings-header h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: #111827;
}

.bookings-header h2 i {
    color: #b8912c;
    margin-right: 8px;
}

.bookings-header p {
    margin: 5px 0 0;
    color: #9ca3af;
    font-size: 14px;
}

.new-booking-btn {
    background: linear-gradient(135deg, #f5c94a, #b8912c);
    color: #111827;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 7px 18px rgba(184, 145, 44, .20);
}

.new-booking-btn:hover {
    color: #111827;
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(184, 145, 44, .30);
}


/* =========================================================
   BOOKING GRID
========================================================= */

.booking-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}


/* =========================================================
   BOOKING CARD
========================================================= */

.booking-card {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid #edf0f3;
    box-shadow: 0 10px 35px rgba(15, 23, 42, .07);
    transition: .35s;
}

.booking-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 20px 45px rgba(15, 23, 42, .12);
}


/* =========================================================
   IMAGE
========================================================= */

.booking-image-wrapper {
    height: 230px;
    position: relative;
    overflow: hidden;
}

.booking-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: .5s;
}

.booking-card:hover .booking-image {
    transform: scale(1.05);
}


/* =========================================================
   STATUS
========================================================= */

.booking-status {
    position: absolute;
    top: 0px;
    
    right: 0px;
    padding: 8px 13px;
    border-radius: 0px 10px 0px 0px;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(8px);
}

.booking-status.upcoming {
    height: 48px;
    width: 400px;
    background: rgba(37, 99, 235, .95);
    color: #fff;
}

.booking-status.active {
     height: 48px;
     width: 400px;
    background: rgba(21, 148, 91, .95);
    color: #fff;
}

.booking-status.completed {
    height: 48px;
     width: 400px;
    background: rgba(75, 85, 99, .95);
    color: #fff;
}


/* =========================================================
   CONTENT
========================================================= */

.booking-content {
    padding: 23px;
}

.booking-title-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
}

.room-label {
    color: #b8912c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.booking-title-row h3 {
    margin: 5px 0 0;
    font-size: 22px;
    font-weight: 800;
    color: #111827;
}

.price {
    color: #b8912c;
    font-size: 20px;
    font-weight: 800;
    white-space: nowrap;
}

.price small {
    color: #9ca3af;
    font-size: 11px;
    font-weight: 500;
}

.booking-description {
    color: #6b7280;
    font-size: 13px;
    line-height: 1.6;
    margin: 12px 0 20px;
}


/* =========================================================
   DETAILS
========================================================= */

.booking-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding: 18px 0;
    border-top: 1px solid #eef0f3;
    border-bottom: 1px solid #eef0f3;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.detail-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #f8f5eb;
    color: #b8912c;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.detail-item span {
    display: block;
    color: #9ca3af;
    font-size: 10px;
    margin-bottom: 2px;
}

.detail-item strong {
    color: #374151;
    font-size: 12px;
}


/* =========================================================
   FOOTER
========================================================= */

.booking-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 18px;
}

.booking-footer span {
    display: block;
    color: #9ca3af;
    font-size: 11px;
}

.booking-footer strong {
    display: block;
    color: #111827;
    font-size: 21px;
    margin-top: 2px;
}

.booking-id {
    color: #9ca3af;
    font-size: 11px;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-bookings {
    background: #fff;
    border-radius: 24px;
    padding: 70px 30px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
    border: 1px solid #edf0f3;
}

.empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: #fff5d8;
    color: #b8912c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
}

.empty-bookings h2 {
    font-weight: 800;
    color: #111827;
}

.empty-bookings p {
    color: #6b7280;
    margin-bottom: 25px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .booking-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 768px) {

    .dashboard-section {
        padding-top: 100px;
    }

    .dashboard-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-header h1 {
        font-size: 27px;
    }

    .profile-btn {
        width: 100%;
    }

    .bookings-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .new-booking-btn {
        width: 100%;
    }

}


@media (max-width: 576px) {

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .booking-details {
        grid-template-columns: 1fr;
    }

    .booking-title-row {
        flex-direction: column;
    }

    .booking-image-wrapper {
        height: 200px;
    }

}
h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    
}

</style>


<?php require_once "includes/footer.php"; ?>