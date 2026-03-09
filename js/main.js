// Hamburger menu click action displays mobile nav
document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const mobileNav = document.querySelector('.mobile-nav');

    if (!hamburger || !mobileNav) return;
    // toggling the open class when hamburger element is clicked 
    hamburger.addEventListener('click', () => {
        mobileNav.classList.toggle('open');
    });
});