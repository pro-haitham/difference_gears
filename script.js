document.addEventListener("DOMContentLoaded", () => {
    const contactBtn = document.getElementById("contactBtn");

    contactBtn.addEventListener("click", () => {
        alert("Thank you for reaching out! Please contact us at: info@differencegears.com");
    });
});
document.addEventListener("DOMContentLoaded", () => {
    const fadeElements = document.querySelectorAll(".fade-in");

    function checkFade() {
        const triggerBottom = window.innerHeight * 0.9;

        fadeElements.forEach(el => {
            const boxTop = el.getBoundingClientRect().top;

            if (boxTop < triggerBottom) {
                el.classList.add("show");
            }
        });
    }

    window.addEventListener("scroll", checkFade);
    checkFade(); // run on load
});

document.addEventListener("DOMContentLoaded", () => {
    const fadeElements = document.querySelectorAll(".fade-in");

    function checkFade() {
        const triggerBottom = window.innerHeight * 0.9;

        fadeElements.forEach(el => {
            const boxTop = el.getBoundingClientRect().top;

            if (boxTop < triggerBottom) {
                el.classList.add("show");
            }
        });
    }

    window.addEventListener("scroll", checkFade);
    checkFade(); // Run on load
});