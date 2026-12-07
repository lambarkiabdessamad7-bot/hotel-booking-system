<?php require_once "includes/security_headers.php"; $pageTitle = "Home | Hotel Booking"; $pageDescription = "Experience a luxury stay with premium rooms, world-class amenities, and 24/7 service."; require_once "includes/header.php"; ?>
<?php require_once "includes/navbar.php"; 
require_once "includes/scroll.php";
?>

<section class="hero">

    
 
    <div class="container hero-content ">

        <span class="badge bg-warning text-dark px-3 py-2 mb-3">
            ★ Luxury Hotel
        </span>

        <h1>
            Find Your Perfect Stay
        </h1>

        <p>
            Experience luxury, comfort, and unforgettable moments in our premium hotel.
            Book elegant rooms at the best prices and enjoy world-class services.
        </p>

        <div class="mt-4">

            <a href="rooms.php" class="btn btn-warning btn-lg me-3">
                Book Now
            </a>

            <a href="about.php" class="btn btn-outline-light btn-lg">
                Learn More
            </a>

        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>