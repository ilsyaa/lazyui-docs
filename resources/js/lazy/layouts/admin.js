// Layout JS for sidebar-inset preset (Mobile Navigation Drawer)

(() => {
    const drawer = document.getElementById('lazy-mobile-drawer');
    const openBtn = document.getElementById('lazy-drawer-open');
    const closeBtn = document.getElementById('lazy-drawer-close');

    if (!drawer || !openBtn) {
        return;
    }

    const openDrawer = () => {
        drawer.showModal();
        openBtn.setAttribute('aria-expanded', 'true');
    };

    const closeDrawer = () => {
        drawer.close();
        openBtn.setAttribute('aria-expanded', 'false');
    };

    openBtn.addEventListener('click', openDrawer);
    closeBtn?.addEventListener('click', closeDrawer);

    drawer.addEventListener('click', (event) => {
        if (event.target === drawer) {
            closeDrawer();
        }
    });

    drawer.addEventListener('close', () => {
        openBtn.setAttribute('aria-expanded', 'false');
    });
})();
