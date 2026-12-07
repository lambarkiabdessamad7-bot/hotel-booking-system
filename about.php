<?php
require_once "includes/scroll.php";
require_once "includes/security_headers.php";

require_once "includes/db.php";

$pageTitle = "About Us | Hotel Booking";
$pageDescription = "Learn about our story, our team, and what makes our hotel special.";

require_once "includes/header.php";
require_once "includes/navbar.php";

?>

<link rel="stylesheet" href="assets/css/about.css">

<section class="about-hero">

    <div class="overlay"></div>

    <div class="container">

        <div class="hero-content">

            <span class="hero-subtitle">
                Welcome To Luxury Hotel
            </span>

            <h1>
                About Our Hotel
            </h1>

            <p>
                Experience luxury, comfort and unforgettable hospitality.
                Our mission is to make every guest feel at home while enjoying
                world-class services and elegant accommodation.
            </p>

        </div>

    </div>

</section>

<section class="our-story py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <img
                    src="assets/images/about-hotel.png"
                    class="img-fluid rounded shadow-lg"
                    alt="Exterior view of our hotel"
                    loading="lazy">

            </div>

            <div class="col-lg-6">

                <span class="section-title">
                    OUR STORY
                </span>

                <h2>
                    Luxury Hotel Since 2010
                </h2>

                <p>

                    Our hotel has welcomed thousands of travelers from around
                    the world. We combine elegance, comfort and exceptional
                    service to provide unforgettable experiences.

                </p>

                <p>

                    Whether you are traveling for business or leisure, our
                    dedicated team is committed to making every stay special.

                </p>

                <div class="about-features">

                    <div>

                        ✔ Luxury Rooms

                    </div>

                    <div>

                        ✔ Free Wi-Fi

                    </div>

                    <div>

                        ✔ Swimming Pool

                    </div>

                    <div>

                        ✔ Restaurant

                    </div>

                    <div>

                        ✔ Airport Transfer

                    </div>

                    <div>

                        ✔ 24/7 Reception

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<section class="why-us py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-title">
                WHY CHOOSE US
            </span>

            <h2>
                Experience The Difference
            </h2>

        </div>

        <div class="row">

            <div class="col-lg-4 mb-4">

                <div class="feature-box">

                    <i class="fa-solid fa-bed"></i>

                    <h4>Luxury Rooms</h4>

                    <p>
                        Elegant rooms designed for maximum comfort and relaxation.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="feature-box">

                    <i class="fa-solid fa-utensils"></i>

                    <h4>Fine Dining</h4>

                    <p>
                        Delicious international cuisine prepared by expert chefs.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="feature-box">

                    <i class="fa-solid fa-spa"></i>

                    <h4>Spa & Wellness</h4>

                    <p>
                        Relax and recharge with premium spa treatments.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="statistics">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3">

                <h2>120+</h2>

                <p>Luxury Rooms</p>

            </div>

            <div class="col-md-3">

                <h2>3500+</h2>

                <p>Happy Guests</p>

            </div>

            <div class="col-md-3">

                <h2>15+</h2>

                <p>Years Experience</p>

            </div>

            <div class="col-md-3">

                <h2>24/7</h2>

                <p>Customer Support</p>

            </div>

        </div>

    </div>

</section>

<section class="team py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-title">
                OUR TEAM
            </span>

            <h2>

                Meet Our Professionals

            </h2>

        </div>

        <div class="row">

            <div class="col-lg-4 mb-4">

                <div class="team-card">

                    <img src="assets/images/manager.png" class="img-fluid" alt="Michael Johnson, Hotel Manager" loading="lazy">

                    <h4>Michael Johnson</h4>

                    <span>Hotel Manager</span>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="team-card">

                    <img src="assets/images/receptionist.png" class="img-fluid" alt="Emma Williams, Reception Manager" loading="lazy">

                    <h4>Emma Williams</h4>

                    <span>Reception Manager</span>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="team-card">

                    <img src="assets/images/chef.png" class="img-fluid" alt="David Brown, Executive Chef" loading="lazy">

                    <h4>David Brown</h4>

                    <span>Executive Chef</span>

                </div>

            </div>

        </div>

    </div>

</section>
<section class="testimonials py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-title">

                TESTIMONIALS

            </span>

            <h2>

                What Our Guests Say

            </h2>

        </div>

        <div class="row">

            <div class="col-lg-4 mb-4">

                <div class="testimonial-card">

                    <i class="fa-solid fa-quote-left quote"></i>

                    <p>

                        The best hotel experience I've ever had.
                        Everything was perfect from check-in to check-out.

                    </p>

                    <h5>

                        John Smith

                    </h5>

                    <span>

                        Business Traveler

                    </span>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="testimonial-card">

                    <i class="fa-solid fa-quote-left quote"></i>

                    <p>

                        Beautiful rooms, amazing food and excellent customer service.

                    </p>

                    <h5>

                        Sarah Johnson

                    </h5>

                    <span>

                        Tourist

                    </span>

                </div>

            </div>

            <div class="col-lg-4 mb-4">

                <div class="testimonial-card">

                    <i class="fa-solid fa-quote-left quote"></i>

                    <p>

                        Luxury at its finest.
                        Highly recommended for families and couples.

                    </p>

                    <h5>

                        Michael Brown

                    </h5>

                    <span>

                        Guest

                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <h2>

                Book Your Dream Stay Today

            </h2>

            <p>

                Discover elegance, comfort and unforgettable experiences at Luxury Hotel.

            </p>

            <a href="rooms.php" class="btn btn-warning btn-lg">

                Explore Rooms

            </a>

        </div>

    </div>

</section>

<?php

require_once "includes/footer.php";

?>