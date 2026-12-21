/* navbar */

const hamburger = document.querySelector(".burger-menu");
const navBar = document.querySelector(".navbar");

if (hamburger && navBar) {
    hamburger.addEventListener("click", () => {
        const isOpen = navBar.classList.toggle("active");
        hamburger.setAttribute("aria-expanded", String(isOpen));
        hamburger.setAttribute("aria-label", isOpen ? "Fermer le menu" : "Ouvrir le menu");
        document.body.classList.toggle("no-scroll", isOpen);
    });
}

// Initialize Lenis

const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    direction: 'vertical',
    gestureDirection: 'vertical',
    smooth: true,
    mouseMultiplier: 1,
    smoothTouch: false,
    touchMultiplier: 2,
    infinite: false,
    // A enlever en prod
    respectReducedMotion: false
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

// Loader
// window.addEventListener('load', function () {
//     const loader = document.getElementById('loader');
//     setTimeout(function () {
//         loader.classList.add('hide');
//         setTimeout(function () {
//             loader.style.display = 'none';
//         }, 300);
//     }, 300);
// });