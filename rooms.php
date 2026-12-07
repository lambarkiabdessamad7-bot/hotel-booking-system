<?php

require_once "includes/scroll.php";

require_once "includes/security_headers.php";

require_once "includes/db.php";


$pageTitle = "Our Rooms | Hotel Booking";

$pageDescription =
    "Browse our full range of rooms and suites, filter by price and availability.";


require_once "includes/header.php";

require_once "includes/navbar.php";


/*
|--------------------------------------------------------------------------
| Search Filters
|--------------------------------------------------------------------------
*/

$search = $_GET["search"] ?? "";

$status = $_GET["status"] ?? "";

$min = $_GET["min"] ?? "";

$max = $_GET["max"] ?? "";


/*
|--------------------------------------------------------------------------
| Get Rooms
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Blocked rooms are completely hidden from clients.
|
*/

$sql = "
    SELECT *
    FROM rooms
    WHERE status != 'Blocked'
";


$params = [];


/*
|--------------------------------------------------------------------------
| Search By Room Name
|--------------------------------------------------------------------------
*/

if ($search != "") {

    $sql .= " AND title LIKE ?";

    $params[] = "%$search%";
}


/*
|--------------------------------------------------------------------------
| Filter By Status
|--------------------------------------------------------------------------
|
| Only Available / Booked are allowed.
| Blocked is never shown.
|
*/

if (
    $status != "" &&
    in_array(
        $status,
        ["Available", "Booked"],
        true
    )
) {

    $sql .= " AND status = ?";

    $params[] = $status;
}


/*
|--------------------------------------------------------------------------
| Minimum Price
|--------------------------------------------------------------------------
*/

if (
    $min != "" &&
    is_numeric($min)
) {

    $sql .= " AND price >= ?";

    $params[] = $min;
}


/*
|--------------------------------------------------------------------------
| Maximum Price
|--------------------------------------------------------------------------
*/

if (
    $max != "" &&
    is_numeric($max)
) {

    $sql .= " AND price <= ?";

    $params[] = $max;
}


/*
|--------------------------------------------------------------------------
| Order
|--------------------------------------------------------------------------
*/

$sql .= " ORDER BY id DESC";


/*
|--------------------------------------------------------------------------
| Execute Query
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

?>



<!-- =========================================================
     HERO
========================================================= -->

<section class="rooms-hero">

    <div class="overlay"></div>

    <div class="container">

        <div class="hero-content">

            <span class="hero-subtitle">

                LUXURY HOTEL

            </span>


            <h1>

                Discover Our Rooms

            </h1>


            <p>

                Find the perfect room for your unforgettable stay.

            </p>

        </div>

    </div>

</section>



<!-- =========================================================
     ROOMS SECTION
========================================================= -->

<section class="py-5">

    <div class="container">


        <!-- =====================================================
             SEARCH BOX
        ====================================================== -->

        <div class="search-box">


            <h2 class="search-title">

                Find Your Perfect Room

            </h2>


            <p class="text-muted mb-4">

                Search rooms by name, availability and price.

            </p>


            <form
                method="GET"
                class="row g-3 align-items-end"
            >


                <!-- ROOM NAME -->

                <div class="col-lg-4">

                    <label class="form-label">

                        Room Name

                    </label>


                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Room..."
                        value="<?= htmlspecialchars(
                            $search,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                </div>



                <!-- MIN PRICE -->

                <div class="col-lg-2">

                    <label class="form-label">

                        Min Price

                    </label>


                    <input
                        type="number"
                        name="min"
                        class="form-control"
                        placeholder="$0"
                        value="<?= htmlspecialchars(
                            $min,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                </div>



                <!-- MAX PRICE -->

                <div class="col-lg-2">

                    <label class="form-label">

                        Max Price

                    </label>


                    <input
                        type="number"
                        name="max"
                        class="form-control"
                        placeholder="$1000"
                        value="<?= htmlspecialchars(
                            $max,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                </div>



                <!-- STATUS -->

                <div class="col-lg-2">

                    <label class="form-label">

                        Status

                    </label>


                    <select
                        name="status"
                        class="form-select"
                    >

                        <option value="">

                            All

                        </option>


                        <option
                            value="Available"
                            <?= $status == "Available"
                                ? "selected"
                                : "" ?>
                        >

                            Available

                        </option>


                        <option
                            value="Booked"
                            <?= $status == "Booked"
                                ? "selected"
                                : "" ?>
                        >

                            Booked

                        </option>

                    </select>

                </div>



                <!-- SEARCH -->

                <div class="col-lg-1">

                    <button
                        type="submit"
                        class="btn btn-warning w-100"
                    >

                        Search

                    </button>

                </div>



                <!-- RESET -->

                <div class="col-lg-1">

                    <a
                        href="rooms.php"
                        class="btn btn-dark w-100"
                    >

                        Reset

                    </a>

                </div>


            </form>

        </div>



        <!-- =====================================================
             ROOMS
        ====================================================== -->

        <div class="row mt-5">


            <?php if ($stmt->rowCount() > 0): ?>


                <?php while (
                    $room = $stmt->fetch(PDO::FETCH_ASSOC)
                ): ?>


                    <div class="col-lg-4 col-md-6 mb-5">


                        <div class="room-card">


                            <!-- ROOM IMAGE -->

                            <div class="room-image">


                                <img
                                    src="uploads/rooms/<?= htmlspecialchars(
                                        $room["image"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"
                                    alt="<?= htmlspecialchars(
                                        $room["title"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"
                                    loading="lazy"
                                >



                                <!-- STATUS -->

                                <?php if (
                                    $room["status"] == "Available"
                                ): ?>


                                    <span
                                        class="status available"
                                    >

                                        Available

                                    </span>


                                <?php else: ?>


                                    <span
                                        class="status booked"
                                    >

                                        Booked

                                    </span>


                                <?php endif; ?>


                            </div>



                            <!-- ROOM CONTENT -->

                            <div class="room-content">


                                <h3>

                                    <?= htmlspecialchars(
                                        $room["title"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </h3>



                                <p>

                                    <?= htmlspecialchars(
                                        $room["description"],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </p>



                                <!-- ROOM INFO -->

                                <div class="room-info">


                                    <span>

                                        <i class="fa-solid fa-user-group"></i>

                                        2 Guests

                                    </span>


                                    <span>

                                        <i class="fa-solid fa-wifi"></i>

                                        Free WiFi

                                    </span>


                                </div>



                                <!-- FOOTER -->

                                <div class="room-footer">


                                    <div>

                                        <span class="price">

                                            $<?= htmlspecialchars(
                                                $room["price"],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </span>


                                        <small>

                                            / Night

                                        </small>

                                    </div>



                                    <a
                                        href="room-details.php?id=<?= (int) $room["id"]; ?>"
                                        class="btn btn-warning"
                                    >

                                        View Details

                                    </a>


                                </div>


                            </div>


                        </div>


                    </div>


                <?php endwhile; ?>


            <?php else: ?>


                <div class="col-12">


                    <div
                        class="alert alert-warning text-center p-4"
                    >


                        <h4>

                            No Rooms Found

                        </h4>


                        <p>

                            Try another search.

                        </p>


                    </div>


                </div>


            <?php endif; ?>


        </div>


    </div>

</section>



<?php require_once "includes/footer.php"; ?>