// Layout JS for sidebar-inset preset (Centralized LazyUI.on + wire:navigate safe)
import { LazyUI } from '../core/index.js';

const getSidebar = () => document.getElementById('lazy-sidebar');
const getSidebarScroller = () => getSidebar()?.querySelector('.overflow-y-auto') || null;
let savedSidebarScrollTop = 0;
const getBackdrop = () => document.getElementById('lazy-sidebar-backdrop');
const getOpenBtn = () => document.getElementById('lazy-sidebar-open');
const getProfileMenu = () => document.getElementById('lazy-profile-menu');
const getProfileToggle = () => document.querySelector('[data-lazy-profile-toggle]');

function closeProfileMenu() {
    const menu = getProfileMenu();
    if (!menu) return;
    menu.setAttribute('hidden', '');
    getProfileToggle()?.setAttribute('aria-expanded', 'false');
}

function toggleProfileMenu() {
    const menu = getProfileMenu();
    if (!menu) return;
    if (menu.hasAttribute('hidden')) {
        menu.removeAttribute('hidden');
        getProfileToggle()?.setAttribute('aria-expanded', 'true');
    } else {
        closeProfileMenu();
    }
}

function openSidebar() {
    const sidebar = getSidebar();
    if (!sidebar) return;
    sidebar.setAttribute('data-open', '');
    getBackdrop()?.removeAttribute('hidden');
    getOpenBtn()?.setAttribute('aria-expanded', 'true');
}

function closeSidebar() {
    const sidebar = getSidebar();
    if (!sidebar) return;
    sidebar.removeAttribute('data-open');
    getBackdrop()?.setAttribute('hidden', '');
    getOpenBtn()?.setAttribute('aria-expanded', 'false');
    closeProfileMenu();
}

LazyUI.on('click', '#lazy-sidebar-open', openSidebar);
LazyUI.on('click', '#lazy-sidebar-backdrop', closeSidebar);
LazyUI.on('click', '[data-lazy-profile-toggle]', toggleProfileMenu);

LazyUI.on('click', '[data-lazy-sheet-open]', () => {
    closeProfileMenu();
    closeSidebar();
});

LazyUI.on('click', null, (target) => {
    const menu = getProfileMenu();
    if (menu && !menu.hasAttribute('hidden') && target instanceof Element && !target.closest('[data-lazy-profile]')) {
        closeProfileMenu();
    }
});

LazyUI.on('keydown', null, (_, event) => {
    if (event.key !== 'Escape') return;

    const menu = getProfileMenu();
    if (menu && !menu.hasAttribute('hidden')) {
        closeProfileMenu();
        return;
    }

    if (getSidebar()?.hasAttribute('data-open')) {
        closeSidebar();
    }
});

window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
    if (event.matches) {
        closeSidebar();
    }
});

function syncActiveNav(targetPath = window.location.pathname, syncGroups = true) {
    const sidebar = getSidebar();
    if (!sidebar) return;

    const currentPath = targetPath.replace(/\/+$/, '') || '/';
    const activeGroups = new Set();

    sidebar.querySelectorAll('a[data-lazy-nav-item][href]').forEach((link) => {
        const rawHref = link.getAttribute('href') || '';
        if (!rawHref || rawHref.startsWith('#') || link.getAttribute('aria-disabled') === 'true') {
            return;
        }

        let linkPath = '';
        try {
            linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
        } catch {
            return;
        }

        const isActive = linkPath === currentPath;
        const icon = link.querySelector('[data-lazy-nav-icon]');

        if (isActive) {
            link.setAttribute('aria-current', 'page');
            link.classList.add('bg-elevated', 'text-primary');
            link.classList.remove('text-secondary', 'hover:bg-elevated/60', 'hover:text-primary');
            icon?.classList.add('text-primary');
            icon?.classList.remove('text-secondary');

            let group = link.closest('details[data-lazy-nav-group]');
            while (group) {
                activeGroups.add(group);
                group = group.parentElement?.closest('details[data-lazy-nav-group]') || null;
            }
        } else {
            link.removeAttribute('aria-current');
            link.classList.remove('bg-elevated', 'text-primary');
            link.classList.add('text-secondary', 'hover:bg-elevated/60', 'hover:text-primary');
            icon?.classList.remove('text-primary');
            icon?.classList.add('text-secondary');
        }
    });

    if (syncGroups) {
        sidebar.querySelectorAll('details[data-lazy-nav-group]').forEach((group) => {
            group.open = activeGroups.has(group);
        });
    }
}

function restoreSidebarScroll() {
    const scroller = getSidebarScroller();
    if (!scroller) return;
    scroller.scrollTop = savedSidebarScrollTop;
}

LazyUI.onNavigate(() => {
    const scroller = getSidebarScroller();
    savedSidebarScrollTop = scroller ? scroller.scrollTop : 0;
    closeProfileMenu();
    closeSidebar();
});

document.addEventListener('livewire:navigate', (event) => {
    const scroller = getSidebarScroller();
    savedSidebarScrollTop = scroller ? scroller.scrollTop : 0;

    const nextUrl = event.detail?.url;
    if (nextUrl instanceof URL) {
        syncActiveNav(nextUrl.pathname, false);
        restoreSidebarScroll();
    }
});

document.addEventListener('livewire:navigated', () => {
    syncActiveNav(window.location.pathname, false);
    restoreSidebarScroll();

    requestAnimationFrame(() => {
        restoreSidebarScroll();
        syncActiveNav(window.location.pathname, true);
    });
});
