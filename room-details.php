<?php

require_once "includes/scroll.php";

require_once "includes/security_headers.php";

require_once "includes/session_init.php";

require_once "includes/db.php";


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

    exit();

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


if ($stmt->rowCount() == 0) {

    header("Location: rooms.php");

    exit();

}


$room = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Blocked Room Protection
|--------------------------------------------------------------------------
|
| If admin blocked this room,
| clients cannot access its details page.
|
*/

if ($room["status"] === "Blocked") {

    header("Location: rooms.php");

    exit();

}


/*
|--------------------------------------------------------------------------
| Page SEO
|--------------------------------------------------------------------------
*/

$pageTitle =
    $room["title"] . " | Hotel Booking";


$pageDescription =
    mb_substr(
        strip_tags($room["description"]),
        0,
        160
    );


require_once "includes/header.php";

require_once "includes/navbar.php";

?>


<!-- =========================================================
     ROOM HERO
========================================================= -->

<section
    class="room-hero py-5 mt-5"
    id="bg1"
>


    <div class="container">


        <div class="row align-items-center g-5">


            <!-- ROOM IMAGE -->

            <div class="col-lg-7">


                <div class="hero-image">


                    <img
                        src="uploads/rooms/<?= htmlspecialchars(
                            $room["image"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="<?= htmlspecialchars(
                            $room["title"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="img-fluid rounded-4 shadow-lg w-100"
                        fetchpriority="high"
                    >


                    <!-- STATUS -->

                    <?php if (
                        $room["status"] == "Available"
                    ): ?>


                        <span
                            class="room-status bg-success text-light"
                        >

                            Available

                        </span>


                    <?php else: ?>


                        <span
                            class="room-status bg-danger"
                        >

                            Booked

                        </span>


                    <?php endif; ?>


                </div>


            </div>



            <!-- ROOM INFORMATION -->

            <div class="col-lg-5">


                <div class="room-info-box">


                    <span class="room-category">

                        Luxury Hotel Room

                    </span>


                    <h1
                        class="display-5 fw-bold mt-2 mb-3"
                    >

                        <?= htmlspecialchars(
                            $room["title"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </h1>


                    <p class="lead text-muted">

                        <?= htmlspecialchars(
                            $room["description"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </p>



                    <!-- PRICE -->

                    <div class="price-box mt-4">


                        <h2
                            class="text-warning fw-bold"
                        >

                            $<?= number_format(
                                $room["price"],
                                2
                            ) ?>


                            <small
                                class="text-muted fs-6"
                            >

                                / Night

                            </small>

                        </h2>


                    </div>


                    <hr>



                    <!-- ROOM META -->

                    <div class="room-meta">


                        <div class="meta-item">


                            <i
                                class="fa-solid fa-circle-check text-success"
                            ></i>


                            <span>

                                Status :

                                <strong>

                                    <?= htmlspecialchars(
                                        $room["status"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </strong>

                            </span>


                        </div>



                        <div class="meta-item">


                            <i
                                class="fa-solid fa-shield-halved text-primary"
                            ></i>


                            <span>

                                Secure Booking

                            </span>


                        </div>



                        <div class="meta-item">


                            <i
                                class="fa-solid fa-clock text-warning"
                            ></i>


                            <span>

                                Instant Confirmation

                            </span>


                        </div>



                        <div class="meta-item">


                            <i
                                class="fa-solid fa-ban-smoking text-danger"
                            ></i>


                            <span>

                                Non Smoking Room

                            </span>


                        </div>


                    </div>



                    <!-- BOOK BUTTON -->

                    <?php if (
                        $room["status"] == "Available"
                    ): ?>


                        <?php if (
                            isset($_SESSION["user_id"])
                        ): ?>


                            <a
                                href="booking.php?id=<?= (int) $room["id"] ?>"
                                class="btn btn-warning btn-lg w-100 mt-4"
                            >

                                <i
                                    class="fa-solid fa-calendar-check me-2"
                                ></i>

                                Book Now

                            </a>


                        <?php else: ?>


                            <a
                                href="login.php"
                                class="btn btn-warning btn-lg w-100 mt-4"
                            >

                                <i
                                    class="fa-solid fa-right-to-bracket me-2"
                                ></i>

                                Login To Book

                            </a>


                        <?php endif; ?>


                    <?php else: ?>


                        <button
                            class="btn btn-secondary btn-lg w-100 mt-4"
                            disabled
                        >

                            Unavailable

                        </button>


                    <?php endif; ?>


                </div>


            </div>


        </div>


    </div>


</section>



<!-- =========================================================
     ABOUT ROOM
========================================================= -->

<section
    class="py-5"
    id="bg2"
>


    <div class="container">


        <div class="text-center mb-5">


            <span
                class="text-warning fw-bold"
            >

                LUXURY EXPERIENCE

            </span>


            <h2
                class="fw-bold display-6 mt-2"
            >

                About This Room

            </h2>


            <p
                class="text-muted mx-auto"
                style="max-width:850px;line-height:1.9;"
            >

                <?= nl2br(
                    htmlspecialchars(
                        $room["description"],
                        ENT_QUOTES,
                        'UTF-8'
                    )
                ) ?>

            </p>


        </div>


        <hr class="mb-5">



        <!-- FEATURES -->

        <div class="text-center mb-5">


            <h2 class="fw-bold">

                Room Features

            </h2>


            <p class="text-muted">

                Everything you need for a comfortable and memorable stay.

            </p>


        </div>



        <div class="row g-4">


            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-wifi"></i>


                    <h5>

                        Free WiFi

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-snowflake"></i>


                    <h5>

                        Air Conditioning

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-tv"></i>


                    <h5>

                        Smart TV

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-mug-hot"></i>


                    <h5>

                        Breakfast

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-square-parking"></i>


                    <h5>

                        Parking

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-water-ladder"></i>


                    <h5>

                        Swimming Pool

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-dumbbell"></i>


                    <h5>

                        Fitness Center

                    </h5>


                </div>


            </div>



            <div class="col-lg-3 col-md-6">


                <div class="feature-boxe">


                    <i class="fa-solid fa-bell-concierge"></i>


                    <h5>

                        24/7 Service

                    </h5>


                </div>


            </div>


        </div>


    </div>


</section>



<?php


/*
|--------------------------------------------------------------------------
| Related Rooms
|--------------------------------------------------------------------------
|
| Also hide Blocked rooms from related rooms.
|
*/

$related = $pdo->prepare("
    SELECT *
    FROM rooms
    WHERE id != ?
      AND status != 'Blocked'
    ORDER BY RAND()
    LIMIT 3
");


$related->execute([
    $room["id"]
]);

?>



<!-- =========================================================
     RELATED ROOMS
========================================================= -->

<section class="py-5 bg-light">


    <div class="container">


        <div class="text-center mb-5">


            <span
                class="text-warning fw-semibold text-uppercase"
            >

                More Choices

            </span>


            <h2
                class="fw-bold display-6 mt-2"
            >

                Related Rooms

            </h2>


            <p class="text-muted">

                Explore other premium rooms that might be perfect for your stay.

            </p>


        </div>



        <div class="row">


            <?php while (
                $r = $related->fetch(PDO::FETCH_ASSOC)
            ): ?>


                <div class="col-lg-4 col-md-6 mb-4">


                    <div
                        class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 room-card"
                    >


                        <div class="position-relative">


                            <img
                                src="uploads/rooms/<?= htmlspecialchars(
                                    $r["image"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                class="card-img-top"
                                style="
                                    height:260px;
                                    object-fit:cover;
                                "
                                alt="<?= htmlspecialchars(
                                    $r["title"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                loading="lazy"
                            >



                            <?php if (
                                $r["status"] == "Available"
                            ): ?>


                                <span
                                    class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2"
                                >

                                    Available

                                </span>


                            <?php else: ?>


                                <span
                                    class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2"
                                >

                                    Booked

                                </span>


                            <?php endif; ?>


                        </div>



                        <div
                            class="card-body d-flex flex-column"
                        >


                            <h4
                                class="fw-bold mb-3"
                            >

                                <?= htmlspecialchars(
                                    $r["title"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </h4>



                            <p
                                class="text-muted flex-grow-1"
                            >

                                <?= substr(
                                    htmlspecialchars(
                                        $r["description"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ),
                                    0,
                                    90
                                ) ?>...

                            </p>



                            <div
                                class="d-flex justify-content-between align-items-center mt-3 mb-4"
                            >


                                <div>


                                    <h4
                                        class="text-warning fw-bold mb-0"
                                    >

                                        $<?= number_format(
                                            $r["price"],
                                            2
                                        ) ?>

                                    </h4>


                                    <small
                                        class="text-muted"
                                    >

                                        per night

                                    </small>


                                </div>


                            </div>



                            <a
                                href="room-details.php?id=<?= (int) $r["id"] ?>"
                                class="btn btn-dark w-100 rounded-pill"
                            >

                                <i
                                    class="fa-solid fa-eye me-2"
                                ></i>

                                View Details

                            </a>


                        </div>


                    </div>


                </div>


            <?php endwhile; ?>


        </div>


    </div>


</section>



<?php require_once "includes/footer.php"; ?>