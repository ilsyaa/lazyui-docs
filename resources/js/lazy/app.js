// LazyUI Core Interactions (Theme Toggle delegation & Navigation Drawer)

(() => {
    document.addEventListener('click', (event) => {
        const themeTrigger = event.target.closest('[data-lazy-theme-toggle]');
        if (themeTrigger && window.LazySettings) {
            window.LazySettings.setTheme('toggle');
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
