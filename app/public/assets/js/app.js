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

