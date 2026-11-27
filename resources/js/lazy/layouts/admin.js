// Layout JS for sidebar-inset preset (Mobile Navigation Drawer + Settings Sheet)

(() => {
    const drawer = document.getElementById('lazy-mobile-drawer');
    const openBtn = document.getElementById('lazy-drawer-open');
    const closeBtn = document.getElementById('lazy-drawer-close');

    if (drawer && openBtn) {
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
    }

    const settingsSheet = document.getElementById('lazy-settings-sheet');
    if (settingsSheet) {
        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-lazy-settings-open]')) {
                drawer?.open && drawer.close();
                settingsSheet.showModal();
            }

            if (event.target.closest('[data-lazy-settings-close]')) {
                settingsSheet.close();
            }
        });

        settingsSheet.addEventListener('click', (event) => {
            if (event.target === settingsSheet) {
                settingsSheet.close();
            }
        });
    }
})();
