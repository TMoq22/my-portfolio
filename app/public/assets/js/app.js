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
  autoRaf: true,
});

// Listen for the scroll event and log the event data
// lenis.on('scroll', (e) => {
//   console.log(e);
// });