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

// A REFAIRE

// Project image galleries
document.querySelectorAll("[data-project-gallery]").forEach((gallery) => {
    const mainImage = gallery.querySelector("[data-gallery-image]");
    const thumbnails = Array.from(gallery.querySelectorAll("[data-gallery-select]"));
    const status = gallery.querySelector("[data-gallery-status]");
    const previousButton = gallery.querySelector("[data-gallery-prev]");
    const nextButton = gallery.querySelector("[data-gallery-next]");

    if (!mainImage || thumbnails.length < 2 || !status || !previousButton || !nextButton) {
        return;
    }

    let currentIndex = 0;

    function selectImage(index) {
        currentIndex = (index + thumbnails.length) % thumbnails.length;
        const selectedThumbnail = thumbnails[currentIndex];

        mainImage.src = selectedThumbnail.dataset.gallerySrc;
        mainImage.alt = selectedThumbnail.dataset.galleryAlt;
        status.textContent = `Image ${currentIndex + 1} sur ${thumbnails.length}`;

        thumbnails.forEach((thumbnail, thumbnailIndex) => {
            thumbnail.setAttribute("aria-pressed", String(thumbnailIndex === currentIndex));
        });
    }

    previousButton.addEventListener("click", () => selectImage(currentIndex - 1));
    nextButton.addEventListener("click", () => selectImage(currentIndex + 1));

    thumbnails.forEach((thumbnail, index) => {
        thumbnail.addEventListener("click", () => selectImage(index));
    });

    gallery.addEventListener("keydown", (event) => {
        if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }

        if (event.key === "ArrowLeft") {
            event.preventDefault();
            selectImage(currentIndex - 1);
        } else if (event.key === "ArrowRight") {
            event.preventDefault();
            selectImage(currentIndex + 1);
        } else if (event.key === "Home") {
            event.preventDefault();
            selectImage(0);
        } else if (event.key === "End") {
            event.preventDefault();
            selectImage(thumbnails.length - 1);
        }
    });
});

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