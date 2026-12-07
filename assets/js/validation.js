/**
 * assets/js/validation.js
 * Lightweight client-side form validation helpers.
 * These are convenience checks only - every form still validates
 * server-side exactly as before, so nothing here changes what the
 * backend accepts.
 */

document.addEventListener("DOMContentLoaded", function () {

    /* Register page: warn (without blocking submission) if the
       confirm-password field doesn't match, mirroring the
       server-side check in register.php. */
    var password = document.querySelector('input[name="password"]');
    var confirmPassword = document.querySelector('input[name="confirm_password"]');

    if (password && confirmPassword) {

        var checkMatch = function () {

            if (confirmPassword.value === "") {
                confirmPassword.setCustomValidity("");
                return;
            }

            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords do not match.");
            } else {
                confirmPassword.setCustomValidity("");
            }
        };

        password.addEventListener("input", checkMatch);
        confirmPassword.addEventListener("input", checkMatch);
    }

    /* Generic Bootstrap-style "was-validated" feedback for any
       form opting in with class="needs-validation". */
    document.querySelectorAll("form.needs-validation").forEach(function (form) {

        form.addEventListener("submit", function (event) {

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add("was-validated");
        });
    });

});
