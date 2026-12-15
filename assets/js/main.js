// QuickPOS landing page: mobile menu, header shadow, plan pre-fill.
(function () {
    'use strict';

    var header = document.querySelector('.site-header');
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');

    function closeMenu() {
        if (!toggle || !nav) return;
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
    }

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            nav.classList.toggle('is-open', !open);
        });

        // Close after choosing a link, or on Escape.
        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) closeMenu();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeMenu();
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) closeMenu();
        });
    }

    // Border under the header once the page scrolls.
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Pricing CTA: jump to Contact with the chosen plan in the message box.
    var message = document.getElementById('message');
    document.querySelectorAll('[data-plan]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (message && message.value.trim() === '') {
                message.value = 'Hi, I\'m interested in the ' + button.dataset.plan + ' plan for my shop.';
            }
        });
    });
})();
