/*===== MENU SHOW =====*/
// Function to toggle the visibility of the navigation menu
const toggleMenu = (toggleId, navId) => {
    const toggleButton = document.getElementById(toggleId);
    const navMenu = document.getElementById(navId);

    if (toggleButton && navMenu) {
        toggleButton.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });
    }
};
toggleMenu('nav-toggle', 'nav-menu');

/*==================== REMOVE MENU MOBILE ====================*/
// Function to remove the navigation menu when a link is clicked
const navLinks = document.querySelectorAll('.nav__link');

const linkAction = () => {
    const navMenu = document.getElementById('nav-menu');
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show');
};
navLinks.forEach((link) => link.addEventListener('click', linkAction));

/*==================== SCROLL SECTIONS ACTIVE LINK ====================*/
// Function to highlight the active link based on the current scroll position
const sections = document.querySelectorAll('section[id]');

const scrollActive = () => {
    const scrollPosition = window.scrollY;

    sections.forEach((current) => {
        const sectionHeight = current.offsetHeight;
        const sectionTop = current.offsetTop - 58;
        const sectionId = current.getAttribute('id');
        const sectionLink = document.querySelector(`.nav__menu a[href*=${sectionId}]`);

        if (scrollPosition > sectionTop && scrollPosition <= sectionTop + sectionHeight) {
            sectionLink.classList.add('active-link');
        } else {
            sectionLink.classList.remove('active-link');
        }
    });
};
window.addEventListener('scroll', scrollActive);

