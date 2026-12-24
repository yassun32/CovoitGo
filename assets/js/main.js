document.addEventListener('DOMContentLoaded', () => {
    // 1. Render all Lucide <i data-lucide="..."> icons into crisp SVGs
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Add subtle shadow to the sticky header after scrolling
    const header = document.getElementById('site-header');
    if (header) {
        const updateHeaderScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeaderScroll();
        window.addEventListener('scroll', updateHeaderScroll, { passive: true });
    }

    // 3. Accessible mobile navigation toggle
    const menuToggle = document.getElementById('menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');

    if (menuToggle && mobileNav) {
        const setMenuOpen = (isOpen) => {
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation'
            );
            mobileNav.hidden = !isOpen;
        };

        menuToggle.addEventListener('click', () => {
            const isCurrentlyOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!isCurrentlyOpen);
        });

        // Close drawer after tapping a navigation link
        mobileNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        // Close drawer with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileNav.hidden) {
                setMenuOpen(false);
                menuToggle.focus();
            }
        });

        // Automatically reset drawer when resizing back to desktop width
        window.addEventListener('resize', () => {
            if (window.innerWidth > 960 && !mobileNav.hidden) {
                setMenuOpen(false);
            }
        });
    }
});