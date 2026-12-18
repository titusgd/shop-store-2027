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

const adminShell = document.querySelector('[data-admin-shell]');

if (adminShell) {
    const toggle = adminShell.querySelector('[data-admin-nav-toggle]');
    const sidebar = adminShell.querySelector('[data-admin-sidebar]');
    const overlay = adminShell.querySelector('[data-admin-overlay]');

    const setOpen = (open) => {
        if (!toggle || !sidebar || !overlay) {
            return;
        }

        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? '關閉選單' : '開啟選單');
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    };

    toggle?.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        setOpen(open);
    });

    overlay?.addEventListener('click', () => setOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}

document.querySelectorAll('[data-flash-toast]').forEach((toast) => {
    let closed = false;
    let timerId = null;

    const closeToast = () => {
        if (closed) {
            return;
        }

        closed = true;

        if (timerId !== null) {
            window.clearTimeout(timerId);
        }

        toast.classList.add('opacity-0', '-translate-y-1');
        window.setTimeout(() => toast.remove(), 200);
    };

    toast.querySelector('[data-flash-toast-close]')?.addEventListener('click', closeToast);

    const duration = Number(toast.dataset.duration || 0);

    if (duration > 0) {
        timerId = window.setTimeout(closeToast, duration);
    }
});
