/**
 * assets/js/ux-enhancements.js
 *
 * Progressive-enhancement layer used across the customer-facing site:
 *   1. Adds a show/hide toggle to every password input automatically.
 *   2. Converts the existing server-rendered .alert-danger/.alert-success
 *      messages into SweetAlert2 popups instead of leaving them as plain
 *      inline alerts - no PHP/backend logic changes, this only reads
 *      what the page already rendered.
 *   3. Shows a SweetAlert2 loading state while a form submits.
 *
 * Requires SweetAlert2 to already be loaded (see includes/footer.php
 * and the standalone auth pages).
 */

document.addEventListener("DOMContentLoaded", function () {

    /* ============================================================
       1. Password show / hide toggle
    ============================================================ */

    document.querySelectorAll('input[type="password"]').forEach(function (input) {

        // Skip if already wrapped (avoids double-wrapping on repeated runs).
        if (input.closest(".password-toggle-wrap")) {
            return;
        }

        var wrapper = document.createElement("div");
        wrapper.className = "password-toggle-wrap";
        wrapper.style.position = "relative";

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        input.style.paddingRight = "48px";

        var toggleBtn = document.createElement("button");
        toggleBtn.type = "button";
        toggleBtn.className = "password-toggle-btn";
        toggleBtn.setAttribute("aria-label", "Show password");
        toggleBtn.innerHTML = '<i class="fa-solid fa-eye"></i>';

        toggleBtn.addEventListener("click", function () {

            var showing = input.type === "text";

            input.type = showing ? "password" : "text";

            toggleBtn.innerHTML = showing
                ? '<i class="fa-solid fa-eye"></i>'
                : '<i class="fa-solid fa-eye-slash"></i>';

            toggleBtn.setAttribute("aria-label", showing ? "Show password" : "Hide password");
        });

        wrapper.appendChild(toggleBtn);
    });

    /* ============================================================
       2. Turn existing server-rendered alerts into SweetAlert2 popups
    ============================================================ */

    if (window.Swal) {

        document.querySelectorAll(".alert-danger, .alert-success").forEach(function (box) {

            var text = box.textContent.trim();

            if (!text) {
                return;
            }

            var isSuccess = box.classList.contains("alert-success");

            box.style.display = "none";

            Swal.fire({
                icon: isSuccess ? "success" : "error",
                title: isSuccess ? "Success" : "Something went wrong",
                text: text,
                confirmButtonColor: "#d4af37",
            });
        });
    }

    /* ============================================================
       3. Loading state while a form submits
    ============================================================ */

    document.querySelectorAll("form").forEach(function (form) {

        if (form.hasAttribute("data-no-loading")) {
            return;
        }

        form.addEventListener("submit", function (event) {

            if (form.hasAttribute("novalidate") === false && form.checkValidity && !form.checkValidity()) {
                return;
            }

            if (window.Swal) {
                Swal.fire({
                    title: "Please wait...",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });
            }
        });
    });

});
