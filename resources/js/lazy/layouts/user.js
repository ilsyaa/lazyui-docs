// Layout JS for topbar preset (Mobile Navigation Menu)

(() => {
    const toggleBtn = document.getElementById('lazy-topbar-toggle');
    const menu = document.getElementById('lazy-topbar-menu');

    if (!toggleBtn || !menu) {
        return;
    }

    toggleBtn.addEventListener('click', () => {
        const isHidden = menu.hasAttribute('hidden');
        if (isHidden) {
            menu.removeAttribute('hidden');
            toggleBtn.setAttribute('aria-expanded', 'true');
        } else {
            menu.setAttribute('hidden', '');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });
})();
