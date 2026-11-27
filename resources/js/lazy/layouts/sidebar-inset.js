// Layout JS for sidebar-inset preset (Unified Responsive Sidebar + Profile Menu + Settings Sheet)

(() => {
    const sidebar = document.getElementById('lazy-sidebar');
    const backdrop = document.getElementById('lazy-sidebar-backdrop');
    const openBtn = document.getElementById('lazy-sidebar-open');
    const profileMenu = document.getElementById('lazy-profile-menu');
    const profileToggle = document.querySelector('[data-lazy-profile-toggle]');

    const closeProfileMenu = () => {
        if (!profileMenu) return;
        profileMenu.setAttribute('hidden', '');
        profileToggle?.setAttribute('aria-expanded', 'false');
    };

    const toggleProfileMenu = () => {
        if (!profileMenu) return;
        const isHidden = profileMenu.hasAttribute('hidden');
        if (isHidden) {
            profileMenu.removeAttribute('hidden');
            profileToggle?.setAttribute('aria-expanded', 'true');
        } else {
            closeProfileMenu();
        }
    };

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
        closeProfileMenu();
    };

    if (sidebar && openBtn) {
        openBtn.addEventListener('click', openSidebar);
        backdrop?.addEventListener('click', closeSidebar);

        window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
            if (event.matches) {
                closeSidebar();
            }
        });
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-lazy-profile-toggle]')) {
            toggleProfileMenu();
            return;
        }

        if (profileMenu && !profileMenu.hasAttribute('hidden') && !event.target.closest('[data-lazy-profile]')) {
            closeProfileMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;

        if (profileMenu && !profileMenu.hasAttribute('hidden')) {
            closeProfileMenu();
            return;
        }

        if (sidebar?.hasAttribute('data-open')) {
            closeSidebar();
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-lazy-sheet-open]')) {
            closeProfileMenu();
            closeSidebar();
        }
    });
})();
