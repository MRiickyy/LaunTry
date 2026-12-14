// Sidebar drawer for small screens.
const sidebar = document.querySelector('[data-sidebar]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]');
const adminTopbar = document.querySelector('[data-admin-topbar]');
const mainContent = document.querySelector('#main-content');

const focusableSelector = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

const isDesktop = () => window.innerWidth >= 1024;
const isSidebarOpen = () => sidebar !== null && !sidebar.classList.contains('-translate-x-full');

let sidebarTrigger = null;

const setBackgroundInert = (inert) => {
    [adminTopbar, mainContent].forEach((element) => {
        if (!element) {
            return;
        }

        if (inert) {
            element.setAttribute('inert', '');
        } else {
            element.removeAttribute('inert');
        }
    });
};

const setSidebarOpen = (open, { restoreFocus = true } = {}) => {
    if (!sidebar) {
        return;
    }

    sidebar.classList.toggle('-translate-x-full', !open);
    sidebar.classList.toggle('translate-x-0', open);
    sidebar.inert = !open && !isDesktop();
    sidebarBackdrop?.classList.toggle('hidden', !open);
    sidebarToggle?.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('overflow-hidden', open && !isDesktop());
    setBackgroundInert(open && !isDesktop());

    if (open) {
        sidebarTrigger = document.activeElement instanceof HTMLElement
            ? document.activeElement
            : sidebarToggle;

        window.requestAnimationFrame(() => {
            sidebar.querySelector('[data-sidebar-close]')?.focus();
        });
    } else if (restoreFocus && sidebarTrigger instanceof HTMLElement) {
        sidebarTrigger.focus();
    }
};

if (sidebar) {
    sidebar.inert = !isDesktop() && !isSidebarOpen();
}

sidebarToggle?.addEventListener('click', () => {
    setSidebarOpen(!isSidebarOpen(), { restoreFocus: false });
});

sidebarBackdrop?.addEventListener('click', () => setSidebarOpen(false));

document.querySelectorAll('[data-sidebar-close]').forEach((element) => {
    element.addEventListener('click', () => setSidebarOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (!isSidebarOpen() || isDesktop()) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        setSidebarOpen(false);

        return;
    }

    if (event.key !== 'Tab') {
        return;
    }

    const focusableElements = Array.from(sidebar.querySelectorAll(focusableSelector))
        .filter((element) => element.offsetParent !== null);

    if (focusableElements.length === 0) {
        return;
    }

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    if (!sidebar.contains(document.activeElement)) {
        event.preventDefault();
        (event.shiftKey ? lastElement : firstElement).focus();

        return;
    }

    if (event.shiftKey && document.activeElement === firstElement) {
        event.preventDefault();
        lastElement.focus();
    } else if (!event.shiftKey && document.activeElement === lastElement) {
        event.preventDefault();
        firstElement.focus();
    }
});

window.addEventListener('resize', () => {
    if (!sidebar) {
        return;
    }

    if (isDesktop()) {
        setSidebarOpen(false, { restoreFocus: false });
        sidebarBackdrop?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        setBackgroundInert(false);
        sidebar.inert = false;
    } else {
        sidebar.inert = !isSidebarOpen();
        setBackgroundInert(isSidebarOpen());
        document.body.classList.toggle('overflow-hidden', isSidebarOpen());
    }
});
