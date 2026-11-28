// Layout JS for sidebar-inset preset (Centralized LazyUI.on + wire:navigate safe)
import { LazyUI } from '../core/index.js';

const getSidebar = () => document.getElementById('lazy-sidebar');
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

LazyUI.onNavigate(() => {
    closeProfileMenu();
    closeSidebar();
});
