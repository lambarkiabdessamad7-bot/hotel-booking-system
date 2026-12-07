<!-- Scroll Button -->
<button id="scrollBtn" class="scroll-btn" type="button" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<style>
.scroll-btn {
    position: fixed;
    right: 25px;
    bottom: 25px;

    width: 48px;
    height: 48px;

    border: none;
    border-radius: 50%;

    background:goldenrod;
    color: #fff;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 18px;

    cursor: pointer;
    opacity: 0;
    visibility: hidden;

    transform: translateY(15px);
    transition: all .3s ease;

    box-shadow: 0 8px 25px rgba(37, 99, 235, .3);

    z-index: 9999;
}

.scroll-btn.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.scroll-btn:hover {
    background: darkgoldenrod;
    transform: translateY(-4px);
}

.scroll-btn:active {
    transform: scale(.92);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const scrollBtn = document.getElementById("scrollBtn");

    window.addEventListener("scroll", function () {

        if (window.scrollY > 300) {
            scrollBtn.classList.add("show");
        } else {
            scrollBtn.classList.remove("show");
        }

    });

    scrollBtn.addEventListener("click", function () {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    });

});
</script>