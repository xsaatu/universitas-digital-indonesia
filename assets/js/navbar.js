
const navbar = document.querySelector('.navbar');
const hamburger = document.getElementById('hamburger');
const menu = document.getElementById('menu');

// trigger scroll navbar
window.addEventListener('scroll', function () {
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Hamburger menu
hamburger.addEventListener('click', function () {
    menu.classList.toggle('aktif');
});


/* Toggle login dropdown */
document.addEventListener('DOMContentLoaded', function () {
    const loginMenu = document.querySelector('.login-menu');
    const loginTrigger = document.querySelector('.login-trigger');

    if (!loginMenu || !loginTrigger) return;

    loginTrigger.addEventListener('click', function (event) {
        event.stopPropagation();
        const isOpen = loginMenu.classList.toggle('open');
        loginTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (!loginMenu.contains(event.target)) {
            loginMenu.classList.remove('open');
            loginTrigger.setAttribute('aria-expanded', 'false');
        }
    });
});
