const header = document.querySelector('[data-store-header]');

if (header) {
    const toggle = header.querySelector('[data-nav-toggle]');
    const mobileNav = header.querySelector('[data-mobile-nav]');
    const links = header.querySelectorAll('[data-nav-link]');

    const setOpen = (open) => {
        if (!toggle || !mobileNav) {
            return;
        }

        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? '關閉選單' : '開啟選單');
        mobileNav.hidden = !open;
        mobileNav.classList.toggle('hidden', !open);
    };

    toggle?.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        setOpen(open);
    });

    links.forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}
