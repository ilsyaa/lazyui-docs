import DataTable from 'datatables.net';
import { LazyUI, animate, spring } from '../core/index.js';

window.DataTable = DataTable;

const renderEmptyState = (title, description, iconSvg) => `
<div class="mx-auto flex max-w-sm flex-col items-center py-6 text-center">
    <span class="mb-3 inline-flex size-11 items-center justify-center rounded-full bg-elevated text-muted">
        ${iconSvg}
    </span>
    <p class="text-sm font-medium text-primary">${escapeHtml(title)}</p>
    <p class="mt-1 text-xs leading-relaxed text-muted">${escapeHtml(description)}</p>
</div>`;

const EMPTY_STATE_ICON =
    '<svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><g fill="none"><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M9 15c.85.63 1.885 1 3 1s2.15-.37 3-1"/><ellipse cx="15" cy="9.5" fill="currentColor" rx="1" ry="1.5"/><ellipse cx="9" cy="9.5" fill="currentColor" rx="1" ry="1.5"/><path stroke="currentColor" stroke-width="1.5" d="M22 19.723v-7.422C22 6.61 17.523 2 12 2S2 6.612 2 12.3v7.423c0 1.322 1.351 2.182 2.5 1.591a2.82 2.82 0 0 1 2.896.186a2.82 2.82 0 0 0 3.208 0l.353-.242a1.84 1.84 0 0 1 2.086 0l.353.242a2.82 2.82 0 0 0 3.208 0a2.82 2.82 0 0 1 2.897-.186c1.148.591 2.499-.269 2.499-1.591Z" opacity=".5"/></g></svg>';

const EMPTY_TABLE_ICON = EMPTY_STATE_ICON;
const ZERO_RECORDS_ICON = EMPTY_STATE_ICON;

const instances = new WeakMap();
const selectionStores = new WeakMap();

const escapeHtml = (value) =>
    String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

const getRowIdentifier = (tr, index, rowKey = 'id') => {
    const explicit = tr.getAttribute('data-row-id') || tr.getAttribute('data-id');
    if (explicit) return explicit;
    const cb = tr.querySelector('[data-dt-select-row]');
    if (cb?.getAttribute('data-dt-select-row')) {
        return cb.getAttribute('data-dt-select-row');
    }
    return String(index + 1);
};

const renderLazyCheckbox = (attr, value = '', ariaLabel = 'Select', { checked = false, label = '' } = {}) => `
<label class="${label ? 'group flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-xs text-secondary transition-colors select-none hover:bg-elevated hover:text-primary' : 'group relative inline-flex cursor-pointer items-center justify-center select-none'}">
    <input type="checkbox" ${attr}="${escapeHtml(value)}" aria-label="${escapeHtml(ariaLabel)}"${checked ? ' checked' : ''} class="lazy-checkbox-input peer sr-only">
    <span aria-hidden="true" class="lazy-control lazy-checkbox-box inline-flex size-4 shrink-0 items-center justify-center rounded-[5px] transition-[background-color,border-color,box-shadow,transform] duration-150 group-active:scale-[0.94]">
        <svg class="lazy-checkbox-check size-2.5 text-accent-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5" />
        </svg>
        <svg class="lazy-checkbox-indeterminate size-2.5 text-accent-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round">
            <path d="M5 12h14" />
        </svg>
    </span>${label ? `<span class="truncate">${escapeHtml(label)}</span>` : ''}
</label>`;

const normalizeAlignClass = (align) => {
    if (align === 'center') return 'dt-align-center';
    if (align === 'end' || align === 'right') return 'dt-align-end';
    if (align === 'start' || align === 'left') return 'dt-align-start';
    return '';
};

const applyColumnAlignments = (tableEl, userConfig) => {
    if (Array.isArray(userConfig.columns) && userConfig.columns.length > 0) {
        userConfig.columns = userConfig.columns.map((col) => {
            if (!col || typeof col !== 'object' || !col.align) return col;
            const alignClass = normalizeAlignClass(col.align);
            if (!alignClass) return col;
            const { align, ...rest } = col;
            return {
                ...rest,
                className: [rest.className, alignClass].filter(Boolean).join(' '),
            };
        });
        return;
    }

    const headerCells = Array.from(tableEl.querySelectorAll('thead tr:first-child th'));
    const defs = [];
    headerCells.forEach((th, idx) => {
        const align = th.getAttribute('data-align') || th.getAttribute('align');
        const alignClass = normalizeAlignClass(align);
        if (alignClass) {
            defs.push({ targets: idx, className: alignClass });
        }
    });

    if (defs.length > 0) {
        userConfig.columnDefs = [...(userConfig.columnDefs || []), ...defs];
    }
};

const prepareSelectableMarkup = (tableEl, userConfig) => {
    if (!userConfig.selectable) return;
    if (tableEl.querySelector('thead [data-dt-select-all]')) return;

    const headRow = tableEl.querySelector('thead tr');
    if (headRow) {
        const th = document.createElement('th');
        th.className = 'w-10';
        th.setAttribute('data-orderable', 'false');
        th.setAttribute('data-searchable', 'false');
        th.innerHTML = renderLazyCheckbox('data-dt-select-all', '1', 'Select all rows');
        headRow.prepend(th);
    }

    if (Array.isArray(userConfig.columns) && userConfig.columns.length > 0) {
        const rowKey = userConfig.rowKey || 'id';
        userConfig.columns = [
            {
                data: null,
                orderable: false,
                searchable: false,
                width: '40px',
                render: (_data, _type, row, meta) => {
                    const id = row?.[rowKey] ?? meta?.row ?? '';
                    return renderLazyCheckbox('data-dt-select-row', id, 'Select row');
                },
            },
            ...userConfig.columns,
        ];

        if (Array.isArray(userConfig.order)) {
            userConfig.order = userConfig.order.map(([colIdx, dir]) => [Number(colIdx) + 1, dir]);
        }
    } else {
        tableEl.querySelectorAll('tbody tr').forEach((tr, index) => {
            const id = getRowIdentifier(tr, index, userConfig.rowKey);
            tr.setAttribute('data-row-id', id);
            const td = document.createElement('td');
            td.className = 'w-10';
            td.innerHTML = renderLazyCheckbox('data-dt-select-row', id, 'Select row');
            tr.prepend(td);
        });
    }
};

const collectFilters = (wrapper) => {
    const form = wrapper?.querySelector('form[data-dt-filters]');
    if (!(form instanceof HTMLFormElement)) return {};

    const params = new URLSearchParams();
    for (const [key, value] of new FormData(form).entries()) {
        const str = String(value).trim();
        if (str !== '') params.append(key, str);
    }

    const filters = {};
    for (const [rawKey, val] of params.entries()) {
        const isArray = rawKey.endsWith('[]');
        const cleanKey = isArray ? rawKey.slice(0, -2) : rawKey;
        const match = cleanKey.match(/^([^\[]+)\[([^\]]+)\]$/);

        if (match) {
            filters[match[1]] ??= {};
            filters[match[1]][match[2]] = val;
        } else if (isArray) {
            filters[cleanKey] ??= [];
            filters[cleanKey].push(val);
        } else {
            filters[cleanKey] = val;
        }
    }

    return filters;
};

const syncSelectionUI = (tableEl) => {
    const selected = selectionStores.get(tableEl);
    const wrapper = tableEl.closest('.lazy-datatable');
    if (!selected || !wrapper) return;

    const rowCheckboxes = Array.from(tableEl.querySelectorAll('tbody [data-dt-select-row]'));
    let checkedCount = 0;

    rowCheckboxes.forEach((cb) => {
        const id = cb.getAttribute('data-dt-select-row');
        const isSelected = Boolean(id && selected.has(id));
        cb.checked = isSelected;
        if (isSelected) checkedCount++;
        const tr = cb.closest('tr');
        if (tr) {
            if (isSelected) tr.setAttribute('data-selected', 'true');
            else tr.removeAttribute('data-selected');
        }
    });

    const selectAll = tableEl.querySelector('thead [data-dt-select-all]');
    if (selectAll instanceof HTMLInputElement) {
        selectAll.checked = rowCheckboxes.length > 0 && checkedCount === rowCheckboxes.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < rowCheckboxes.length;
    }

    const bulkBar = wrapper.querySelector('[data-dt-bulk-bar]');
    if (bulkBar) {
        const countEl = bulkBar.querySelector('[data-dt-selected-count]');
        if (countEl) {
            countEl.textContent = `${selected.size} selected`;
        }

        const inner = bulkBar.firstElementChild;
        const shouldOpen = selected.size > 0;
        const isOpen = bulkBar.dataset.dtState === 'open';

        if (shouldOpen && !isOpen) {
            bulkBar.dataset.dtState = 'open';
            bulkBar.hidden = false;
            bulkBar.style.height = 'auto';
            const targetHeight = bulkBar.scrollHeight;
            bulkBar.style.height = '0px';
            bulkBar.style.opacity = '0';

            animate(
                bulkBar,
                { height: ['0px', `${targetHeight}px`], opacity: [0, 1] },
                { duration: 0.24, ease: [0.22, 1, 0.36, 1] },
            ).finished.then(() => {
                if (bulkBar.dataset.dtState === 'open') {
                    bulkBar.style.height = 'auto';
                }
            });

            if (inner) {
                animate(inner, { y: [-6, 0] }, { type: spring, stiffness: 420, damping: 32 });
            }
        } else if (!shouldOpen && (isOpen || !bulkBar.hidden)) {
            bulkBar.dataset.dtState = 'closing';
            const currentHeight = bulkBar.offsetHeight;
            if (currentHeight === 0) {
                bulkBar.hidden = true;
                bulkBar.dataset.dtState = 'closed';
                return;
            }

            if (inner) {
                animate(inner, { y: [0, -4] }, { duration: 0.16, ease: 'easeIn' });
            }

            animate(
                bulkBar,
                { height: [`${currentHeight}px`, '0px'], opacity: [1, 0] },
                { duration: 0.18, ease: [0.4, 0, 1, 1] },
            ).finished.then(() => {
                if (bulkBar.dataset.dtState === 'closing') {
                    bulkBar.hidden = true;
                    bulkBar.style.height = '';
                    bulkBar.style.opacity = '';
                    bulkBar.dataset.dtState = 'closed';
                }
            });
        }
    }
};

const initDataTable = (tableEl) => {
    if (!(tableEl instanceof HTMLTableElement)) return null;
    if (instances.has(tableEl) || DataTable.isDataTable(tableEl)) {
        return instances.get(tableEl) || new DataTable(tableEl);
    }

    const wrapper = tableEl.closest('.lazy-datatable');
    const configAttr = tableEl.getAttribute('data-dt-config');
    const userConfig = configAttr ? JSON.parse(configAttr) : {};
    applyColumnAlignments(tableEl, userConfig);
    prepareSelectableMarkup(tableEl, userConfig);
    const { selectable, rowKey, bulkActions, ...dtUserOptions } = userConfig;
    if (!selectionStores.has(tableEl)) {
        selectionStores.set(tableEl, new Set());
    }

    const options = {
        autoWidth: false,
        processing: Boolean(dtUserOptions.serverSide || dtUserOptions.ajax),
        pageLength: Number(dtUserOptions.pageLength || 10),
        lengthMenu: dtUserOptions.lengthMenu || [10, 25, 50, 100],
        searching: dtUserOptions.searching !== false,
        ordering: dtUserOptions.ordering !== false,
        paging: dtUserOptions.paging !== false,
        pagingType: dtUserOptions.pagingType || 'simple_numbers',
        info: dtUserOptions.info !== false,
        stateSave: Boolean(dtUserOptions.stateSave),
        language: {
            search: '',
            searchPlaceholder: dtUserOptions.searchPlaceholder || 'Search',
            lengthMenu: '_MENU_',
            info: 'Showing _START_–_END_ of _TOTAL_',
            infoEmpty: '0 results',
            infoFiltered: '(filtered from _MAX_)',
            emptyTable: dtUserOptions.emptyText || renderEmptyState(
                'No records yet',
                'Data will appear here once added.',
                EMPTY_TABLE_ICON,
            ),
            zeroRecords: dtUserOptions.zeroRecordsText || renderEmptyState(
                'No matching results',
                'No records match your current search or filters.',
                ZERO_RECORDS_ICON,
            ),
            paginate: {
                previous: '‹',
                next: '›',
            },
            ...(dtUserOptions.language || {}),
        },
        ...dtUserOptions,
    };

    if (typeof options.ajax === 'string') {
        const ajaxUrl = options.ajax;
        options.ajax = {
            url: ajaxUrl,
            data: (d) => {
                const customFilters = collectFilters(wrapper);
                if (Object.keys(customFilters).length > 0) {
                    d.filters = customFilters;
                }
            },
        };
    } else if (options.ajax && typeof options.ajax === 'object') {
        const origData = options.ajax.data;
        options.ajax = {
            ...options.ajax,
            data: (d) => {
                const customFilters = collectFilters(wrapper);
                if (Object.keys(customFilters).length > 0) {
                    d.filters = customFilters;
                }
                if (typeof origData === 'function') {
                    return origData(d);
                }
                if (origData && typeof origData === 'object') {
                    Object.assign(d, origData);
                }
            },
        };
    }

    const instance = new DataTable(tableEl, options);
    instances.set(tableEl, instance);

    if (wrapper) {
        wrapper.querySelector('.dt-search .dt-input')?.classList.add('lazy-control', 'lazy-input-surface');
        wrapper.querySelector('.dt-length .dt-input')?.classList.add('lazy-control', 'lazy-select-surface');

        const toolbarSlot = wrapper.querySelector('[data-dt-toolbar]');
        const topRow = wrapper.querySelector('.dt-layout-row:first-child');
        const topEndCell = topRow?.querySelector('.dt-layout-end');
        if (toolbarSlot && topEndCell) {
            topEndCell.appendChild(toolbarSlot);
        }

        const collapsePanel = wrapper.querySelector('[data-dt-filter-collapse]');
        if (collapsePanel && topRow) {
            topRow.after(collapsePanel);
        }
    }

    renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);

    instance.on('processing.dt', (_e, _settings, processing) => {
        if (processing) {
            tableEl.setAttribute('data-dt-loading', 'true');
        } else {
            tableEl.removeAttribute('data-dt-loading');
        }
    });

    instance.on('draw.dt', () => {
        renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);
        const tbody = tableEl.querySelector('tbody');
        if (!tbody) return;

        animate(tbody, { opacity: [0.35, 1] }, { duration: 0.22, ease: [0.22, 1, 0.36, 1] });
    });

    (wrapper || tableEl).dispatchEvent(
        new CustomEvent('lazy:datatable:ready', {
            bubbles: true,
            detail: { instance, table: tableEl },
        }),
    );

    return instance;
};

const initAllDataTables = () => {
    document.querySelectorAll('table[data-lazy-datatable]').forEach((tableEl) => {
        initDataTable(tableEl);
    });
};

const destroyAllDataTables = () => {
    document.querySelectorAll('table[data-lazy-datatable]').forEach((tableEl) => {
        const instance = instances.get(tableEl);
        if (instance) {
            instance.destroy(false);
            instances.delete(tableEl);
        } else if (DataTable.isDataTable(tableEl)) {
            new DataTable(tableEl).destroy(false);
        }
    });
};

const renderColumnToggleList = (wrapper, instance, userConfig) => {
    const listEl = wrapper?.querySelector('[data-dt-columns-list]');
    if (!listEl) return;

    const items = [];
    instance.columns().every(function () {
        const idx = this.index();
        const th = this.header();
        if (!th || th.querySelector('[data-dt-select-all]')) return;

        const label = th.textContent.trim();
        if (!label) return;
        if (userConfig.columns?.[idx]?.hideable === false || th.getAttribute('data-hideable') === 'false') {
            return;
        }

        items.push(
            renderLazyCheckbox('data-dt-col-toggle', String(idx), `Toggle ${label} column`, {
                checked: this.visible(),
                label,
            }),
        );
    });

    listEl.innerHTML = items.join('');
};

// Delegated Selection & Bulk Action Events
LazyUI.on('change', '.lazy-datatable [data-dt-col-toggle]', (checkbox) => {
    const tableEl = checkbox.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const instance = tableEl ? instances.get(tableEl) : null;
    const colIdx = Number(checkbox.getAttribute('data-dt-col-toggle'));
    if (!instance || Number.isNaN(colIdx)) return;

    instance.column(colIdx).visible(checkbox.checked);
});

LazyUI.on('change', '.lazy-datatable [data-dt-select-all]', (checkbox) => {
    const tableEl = checkbox.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    if (!tableEl || !selected) return;

    tableEl.querySelectorAll('tbody [data-dt-select-row]').forEach((cb) => {
        const id = cb.getAttribute('data-dt-select-row');
        if (!id) return;
        if (checkbox.checked) selected.add(id);
        else selected.delete(id);
    });

    renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);
});

LazyUI.on('change', '.lazy-datatable [data-dt-select-row]', (checkbox) => {
    const tableEl = checkbox.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    const id = checkbox.getAttribute('data-dt-select-row');
    if (!tableEl || !selected || !id) return;

    if (checkbox.checked) selected.add(id);
    else selected.delete(id);

    renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);
});

LazyUI.on('click', '.lazy-datatable [data-dt-clear-selection]', (btn) => {
    const tableEl = btn.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    if (!tableEl || !selected) return;

    selected.clear();
    renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);
});

LazyUI.on('click', '.lazy-datatable [data-dt-bulk-action]', (btn) => {
    const wrapper = btn.closest('.lazy-datatable');
    const tableEl = wrapper?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    const action = btn.getAttribute('data-dt-bulk-action');
    if (!wrapper || !tableEl || !selected || !action) return;

    wrapper.dispatchEvent(
        new CustomEvent('lazy:datatable:bulk', {
            bubbles: true,
            detail: {
                action,
                ids: Array.from(selected),
                instance: instances.get(tableEl) || null,
                table: tableEl,
            },
        }),
    );
});

const filterTimers = new WeakMap();

const updateFilterCount = (wrapper) => {
    if (!wrapper) return;
    const count = Object.keys(collectFilters(wrapper)).length;
    wrapper.querySelectorAll('[data-dt-filter-count]').forEach((badge) => {
        badge.textContent = String(count);
        badge.hidden = count === 0;
    });
};

const reloadFilteredTable = (el) => {
    const wrapper = el.closest('.lazy-datatable');
    updateFilterCount(wrapper);
    const tableEl = wrapper?.querySelector('table[data-lazy-datatable]');
    const instance = tableEl ? instances.get(tableEl) : null;
    if (instance?.ajax) {
        instance.ajax.reload(null, true);
    }
};

LazyUI.on('change', '.lazy-datatable form[data-dt-filters]', (form, event) => {
    reloadFilteredTable(form);
});

LazyUI.on('input', '.lazy-datatable form[data-dt-filters] input', (el) => {
    if (el.type === 'date' || el.type === 'checkbox' || el.type === 'hidden') return;
    clearTimeout(filterTimers.get(el));
    filterTimers.set(
        el,
        setTimeout(() => reloadFilteredTable(el), 260),
    );
});

LazyUI.on('click', '.lazy-datatable [data-dt-filter-toggle]', (btn) => {
    const wrapper = btn.closest('.lazy-datatable');
    const panel = wrapper?.querySelector('[data-dt-filter-collapse]');
    if (!panel) return;

    const inner = panel.firstElementChild;
    const isOpen = panel.dataset.dtState === 'open' || (!panel.hidden && panel.dataset.dtState !== 'closing');

    if (!isOpen) {
        panel.dataset.dtState = 'open';
        btn.setAttribute('aria-expanded', 'true');
        panel.hidden = false;
        panel.style.height = 'auto';
        const targetHeight = panel.scrollHeight;
        panel.style.height = '0px';
        panel.style.opacity = '0';

        animate(
            panel,
            { height: ['0px', `${targetHeight}px`], opacity: [0, 1] },
            { duration: 0.24, ease: [0.22, 1, 0.36, 1] },
        ).finished.then(() => {
            if (panel.dataset.dtState === 'open') {
                panel.style.height = 'auto';
            }
        });

        if (inner) {
            animate(inner, { y: [-6, 0] }, { type: spring, stiffness: 420, damping: 32 });
        }
    } else {
        panel.dataset.dtState = 'closing';
        btn.setAttribute('aria-expanded', 'false');
        const currentHeight = panel.offsetHeight;
        if (currentHeight === 0) {
            panel.hidden = true;
            panel.dataset.dtState = 'closed';
            return;
        }

        animate(
            panel,
            { height: [`${currentHeight}px`, '0px'], opacity: [1, 0] },
            { duration: 0.18, ease: [0.4, 0, 1, 1] },
        ).finished.then(() => {
            if (panel.dataset.dtState === 'closing') {
                panel.hidden = true;
                panel.style.height = '';
                panel.style.opacity = '';
                panel.dataset.dtState = 'closed';
            }
        });
    }
});

LazyUI.on('click', '.lazy-datatable [data-dt-filter-reset]', (btn) => {
    const wrapper = btn.closest('.lazy-datatable');
    const form = wrapper?.querySelector('form[data-dt-filters]');
    if (!(form instanceof HTMLFormElement)) return;

    form.reset();
    form.querySelectorAll('[data-lazy-datepicker-clear]').forEach((clearBtn) => clearBtn.click());
    form.querySelectorAll('input[type="hidden"]').forEach((input) => {
        input.value = '';
    });

    reloadFilteredTable(btn);
});

const LazyDataTable = {
    init: initAllDataTables,
    get(id) {
        const el = typeof id === 'string' ? document.getElementById(id) : id;
        if (!el) return null;
        const tableEl = el.matches('table') ? el : el.querySelector('table[data-lazy-datatable]');
        return tableEl ? instances.get(tableEl) || null : null;
    },
    reload(id, resetPaging = false) {
        this.get(id)?.ajax?.reload(null, resetPaging);
    },
    getSelectedIds(id) {
        const dt = this.get(id);
        const tableEl = dt?.table()?.node();
        return tableEl && selectionStores.has(tableEl) ? Array.from(selectionStores.get(tableEl)) : [];
    },
    clearSelection(id) {
        const dt = this.get(id);
        const tableEl = dt?.table()?.node();
        if (tableEl && selectionStores.has(tableEl)) {
            selectionStores.get(tableEl).clear();
            renderColumnToggleList(wrapper, instance, userConfig);
    syncSelectionUI(tableEl);
        }
    },
};

window.LazyDataTable = LazyDataTable;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllDataTables, { once: true });
} else {
    initAllDataTables();
}

document.addEventListener('livewire:navigated', initAllDataTables);
LazyUI.onNavigate(destroyAllDataTables);

export default LazyDataTable;
