/**
 * Main JavaScript - Shared functionality across all pages
 * Handles: Dark mode, Mobile menu, Smooth scroll, Header scroll effect
 */

document.addEventListener('DOMContentLoaded', function () {
    initDarkMode();
    initMobileMenu();
    initHeaderScroll();
});

/* ===== Dark Mode ===== */

function initDarkMode() {
    var toggle = document.getElementById('darkModeToggle');
    var body = document.body;
    var icon = toggle ? toggle.querySelector('.toggle-icon') : null;
    var text = toggle ? toggle.querySelector('.toggle-text') : null;

    var savedMode = localStorage.getItem('darkMode');
    if (savedMode === 'enabled') {
        body.classList.add('dark-mode');
        updateToggleUI(icon, text, true);
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            var isDark = body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
            updateToggleUI(icon, text, isDark);
        });
    }
}

function updateToggleUI(icon, text, isDark) {
    if (icon) {
        icon.innerHTML = isDark ? '&#9728;' : '&#9790;';
    }
    if (text) {
        text.textContent = isDark ? 'الوضع النهاري' : 'الوضع الليلي';
    }
}

/* ===== Mobile Menu ===== */

function initMobileMenu() {
    var menuBtn = document.getElementById('mobileMenuBtn');
    var navList = document.getElementById('navList');

    if (!menuBtn || !navList) return;

    menuBtn.addEventListener('click', function () {
        navList.classList.toggle('open');
        menuBtn.classList.toggle('active');
    });

    var navLinks = navList.querySelectorAll('.nav-link');
    for (var i = 0; i < navLinks.length; i++) {
        navLinks[i].addEventListener('click', function () {
            navList.classList.remove('open');
            menuBtn.classList.remove('active');
        });
    }

    document.addEventListener('click', function (e) {
        if (!navList.contains(e.target) && !menuBtn.contains(e.target)) {
            navList.classList.remove('open');
            menuBtn.classList.remove('active');
        }
    });
}

/* ===== Header Scroll Effect ===== */

function initHeaderScroll() {
    var header = document.querySelector('.header');
    if (!header) return;

    var lastScroll = 0;

    window.addEventListener('scroll', function () {
        var currentScroll = window.pageYOffset;

        if (currentScroll > 50) {
            header.style.boxShadow = 'var(--shadow-md)';
        } else {
            header.style.boxShadow = 'none';
        }

        lastScroll = currentScroll;
    });
}
