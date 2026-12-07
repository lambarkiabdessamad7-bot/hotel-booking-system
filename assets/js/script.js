/**
 * assets/js/script.js
 * Site-wide interactivity for the customer-facing pages.
 * Loaded on every page via includes/footer.php.
 */

document.addEventListener("DOMContentLoaded", function () {

    /* Shrink/darken the fixed navbar slightly once the page is
       scrolled, for a bit more contrast against page content. */
    var navbar = document.querySelector(".navbar.fixed-top");

    if (navbar) {

        var onScroll = function () {
            if (window.scrollY > 40) {
                navbar.classList.add("navbar-scrolled");
            } else {
                navbar.classList.remove("navbar-scrolled");
            }
        };

        window.addEventListener("scroll", onScroll);
        onScroll();
    }

    /* Bootstrap tooltip support, in case any page adds
       data-bs-toggle="tooltip" elements. */
    if (window.bootstrap && bootstrap.Tooltip) {

        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

});
