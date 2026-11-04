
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
