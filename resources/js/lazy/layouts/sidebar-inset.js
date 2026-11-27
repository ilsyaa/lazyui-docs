// Layout JS for sidebar-inset preset (Unified Responsive Sidebar + Settings Sheet)

(() => {
    const sidebar = document.getElementById('lazy-sidebar');
    const backdrop = document.getElementById('lazy-sidebar-backdrop');
    const openBtn = document.getElementById('lazy-sidebar-open');

    const openSidebar = () => {
        if (!sidebar) return;
        sidebar.setAttribute('data-open', '');
        backdrop?.removeAttribute('hidden');
        openBtn?.setAttribute('aria-expanded', 'true');
    };

    const closeSidebar = () => {
        if (!sidebar) return;
        sidebar.removeAttribute('data-open');
        backdrop?.setAttribute('hidden', '');
        openBtn?.setAttribute('aria-expanded', 'false');
    };

    if (sidebar && openBtn) {
        openBtn.addEventListener('click', openSidebar);
        backdrop?.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.hasAttribute('data-open')) {
                closeSidebar();
            }
        });

        window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
            if (event.matches) {
                closeSidebar();
            }
        });
    }

    const settingsSheet = document.getElementById('lazy-settings-sheet');
    if (settingsSheet) {
        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-lazy-settings-open]')) {
                closeSidebar();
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
