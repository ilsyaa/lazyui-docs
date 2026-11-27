// LazyUI Sheet Plugin (Event Delegation for <dialog data-lazy-sheet>)

(() => {
    const getSheet = (id) => {
        if (!id) return null;
        const el = document.getElementById(id);
        return el instanceof HTMLDialogElement && el.hasAttribute('data-lazy-sheet') ? el : null;
    };

    const openSheet = (id) => {
        const sheet = getSheet(id);
        if (sheet && !sheet.open) {
            sheet.showModal();
        }
    };

    const closeSheet = (id) => {
        const sheet = getSheet(id);
        if (sheet?.open) {
            sheet.close();
        }
    };

    document.addEventListener('click', (event) => {
        const openTrigger = event.target.closest('[data-lazy-sheet-open]');
        if (openTrigger) {
            openSheet(openTrigger.getAttribute('data-lazy-sheet-open'));
            return;
        }

        const closeTrigger = event.target.closest('[data-lazy-sheet-close]');
        if (closeTrigger) {
            const targetId = closeTrigger.getAttribute('data-lazy-sheet-close');
            if (targetId) {
                closeSheet(targetId);
            } else {
                closeTrigger.closest('dialog[data-lazy-sheet]')?.close();
            }
            return;
        }

        if (
            event.target instanceof HTMLDialogElement &&
            event.target.hasAttribute('data-lazy-sheet') &&
            event.target.hasAttribute('data-close-outside')
        ) {
            event.target.close();
        }
    });

    window.addEventListener('lazy-sheet-open', (event) => {
        openSheet(typeof event.detail === 'string' ? event.detail : event.detail?.id);
    });

    window.addEventListener('lazy-sheet-close', (event) => {
        closeSheet(typeof event.detail === 'string' ? event.detail : event.detail?.id);
    });
})();
