// LazyUI Core Interactions (Navigation Drawer & Color Scheme Toggle)

(() => {
    const STORAGE_KEY = 'color-scheme';

    function getSystemScheme() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyColorScheme(value) {
        const meta = document.querySelector('meta[name="color-scheme"]');
        if (meta) {
            meta.content = value ?? 'light dark';
        }
    }

    function toggleColorScheme() {
        let stored = null;
        try {
            stored = localStorage.getItem(STORAGE_KEY);
        } catch {
            // Storage unavailable
        }

        const system = getSystemScheme();
        const current = stored === 'light' || stored === 'dark' ? stored : system;
        const target = current === 'dark' ? 'light' : 'dark';

        if (target === system) {
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch {
                // Storage unavailable
            }
            applyColorScheme('light dark');
        } else {
            try {
                localStorage.setItem(STORAGE_KEY, target);
            } catch {
                // Storage unavailable
            }
            applyColorScheme(target);
        }
    }

    window.addEventListener('storage', (event) => {
        if (event.key === STORAGE_KEY) {
            applyColorScheme(event.newValue ?? 'light dark');
        }
    });

    document.addEventListener('click', (event) => {
        const themeTrigger = event.target.closest('[data-lazy-theme-toggle]');
        if (themeTrigger) {
            toggleColorScheme();
        }
    });

    function initNavigationDrawer() {
        const drawer = document.getElementById('lazy-mobile-drawer');
        const openBtn = document.getElementById('lazy-drawer-open');
        if (!drawer || !openBtn) {
            return;
        }

        const scroller = drawer.querySelector('.lazy-drawer-scroller');
        const sheet = drawer.querySelector('.lazy-drawer-sheet');
        const closeBtn = document.getElementById('lazy-drawer-close');
        if (!scroller || !sheet) {
            return;
        }

        async function openDrawer() {
            drawer.showModal();

            if (!CSS.supports('scroll-initial-target', 'nearest')) {
                scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
                await new Promise((resolve) =>
                    requestAnimationFrame(() => requestAnimationFrame(resolve)),
                );
            }

            scroller.scrollTo({ left: 0, behavior: 'auto' });
        }

        function closeDrawer() {
            scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
        }

        const visibleThreshold = 1 / Math.max(window.innerWidth, 1);
        const observer = new IntersectionObserver(
            (entries) => {
                const entry = entries.at(-1);
                if (!entry) {
                    return;
                }
                if (entry.intersectionRatio < visibleThreshold && drawer.open) {
                    drawer.close();
                    openBtn.setAttribute('aria-expanded', 'false');
                }
                if (entry.intersectionRatio === 1) {
                    openBtn.setAttribute('aria-expanded', 'true');
                }
            },
            { root: drawer, threshold: [visibleThreshold, 1] },
        );
        observer.observe(sheet);

        if (!CSS.supports('animation-timeline: scroll()')) {
            scroller.addEventListener(
                'scroll',
                () => {
                    const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / sheet.offsetWidth));
                    drawer.style.setProperty('--drawer-backdrop', String(ratio));
                },
                { passive: true },
            );
        }

        openBtn.addEventListener('click', openDrawer);
        closeBtn?.addEventListener('click', closeDrawer);

        drawer.addEventListener('click', (event) => {
            if (!sheet.contains(event.target)) {
                closeDrawer();
            }
        });

        drawer.addEventListener('cancel', (event) => {
            if (event.cancelable) {
                event.preventDefault();
                closeDrawer();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNavigationDrawer);
    } else {
        initNavigationDrawer();
    }
})();
