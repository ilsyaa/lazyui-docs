import $ from 'jquery';
import DataTable from 'datatables.net';
import { LazyUI, animate, spring } from '../core/index.js';

window.$ = window.jQuery = $;
window.DataTable = DataTable;

const renderSkeletonRows = (tableEl, rowCount) => {
    const headers = Array.from(tableEl.querySelectorAll('thead tr:first-child th'));
    if (headers.length === 0) return '';

    return Array.from({ length: rowCount })
        .map((_, rowIdx) => {
            const cells = headers
                .map((th, colIdx) => {
                    const isCheckbox = Boolean(th.querySelector('[data-dt-select-all]'));
                    const isCenter = th.classList.contains('dt-align-center') || th.classList.contains('text-center');
                    const isEnd = th.classList.contains('dt-align-end') || th.classList.contains('text-right') || th.classList.contains('text-end');
                    const isAction = !isCheckbox && !th.classList.contains('dt-orderable-asc') && !th.classList.contains('dt-orderable-desc') && isCenter;

                    if (isCheckbox) {
                        return `<td class="w-10"><div class="size-4 animate-pulse rounded-[5px] bg-elevated"></div></td>`;
                    }
                    if (isAction) {
                        return `<td class="dt-align-center"><div class="mx-auto size-7 animate-pulse rounded-lg bg-elevated"></div></td>`;
                    }

                    const widths = ['w-3/4', 'w-4/5', 'w-2/3', 'w-1/2'];
                    const wClass = widths[(colIdx + rowIdx) % widths.length];
                    const alignClass = isCenter ? 'mx-auto' : isEnd ? 'ml-auto' : '';
                    return `<td><div class="my-1 h-4 max-w-full ${wClass} ${alignClass} animate-pulse rounded-md bg-elevated"></div></td>`;
                })
                .join('');

            return `<tr>${cells}</tr>`;
        })
        .join('');
};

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

const renderLazyCheckbox = (attr, value = '', ariaLabel = 'Select') => `
<label class="group relative inline-flex cursor-pointer items-center justify-center select-none">
    <input type="checkbox" ${attr}="${escapeHtml(value)}" aria-label="${escapeHtml(ariaLabel)}" class="lazy-checkbox-input peer sr-only">
    <span aria-hidden="true" class="lazy-control lazy-checkbox-box inline-flex size-4 items-center justify-center rounded-[5px] transition-[background-color,border-color,box-shadow,transform] duration-150 group-active:scale-[0.94]">
        <svg class="lazy-checkbox-check size-2.5 text-accent-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5" />
        </svg>
        <svg class="lazy-checkbox-indeterminate size-2.5 text-accent-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round">
            <path d="M5 12h14" />
        </svg>
    </span>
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
        language: {
            search: '',
            searchPlaceholder: dtUserOptions.searchPlaceholder || 'Search',
            lengthMenu: '_MENU_',
            info: 'Showing _START_–_END_ of _TOTAL_',
            infoEmpty: '0 results',
            infoFiltered: '(filtered from _MAX_)',
            emptyTable: dtUserOptions.emptyText || 'No records found',
            zeroRecords: dtUserOptions.zeroRecordsText || 'No matching records',
            paginate: {
                previous: '‹',
                next: '›',
            },
            ...(dtUserOptions.language || {}),
        },
        ...dtUserOptions,
    };

    const instance = new DataTable(tableEl, options);
    instances.set(tableEl, instance);

    if (wrapper) {
        wrapper.querySelector('.dt-search .dt-input')?.classList.add('lazy-control', 'lazy-input-surface');
        wrapper.querySelector('.dt-length .dt-input')?.classList.add('lazy-control', 'lazy-select-surface');
    }

    syncSelectionUI(tableEl);

    let lockedWidths = null;

    instance.on('processing.dt', (_e, _settings, processing) => {
        const tableWrap = wrapper?.querySelector('.dt-layout-table');
        const tbody = tableEl.querySelector('tbody');
        if (!tbody) return;

        if (processing) {
            if (tableEl.dataset.dtSkeleton === 'true') return;

            const existingRows = Array.from(tbody.querySelectorAll('tr')).filter(
                (tr) => !tr.querySelector('td.dt-empty'),
            );
            const rowCount = existingRows.length > 0
                ? existingRows.length
                : Math.min(Number(instance.page.len() || 10), 10);

            if (tableWrap && existingRows.length > 0) {
                tableWrap.style.minHeight = `${tableWrap.offsetHeight}px`;
            }

            const headers = Array.from(tableEl.querySelectorAll('thead tr:first-child th'));
            const cols = Array.from(tableEl.querySelectorAll('colgroup col'));
            if (existingRows.length > 0 && headers.length > 0) {
                lockedWidths = headers.map((th) => Math.round(th.getBoundingClientRect().width * 100) / 100);
                if (lockedWidths.every((w) => w > 0)) {
                    headers.forEach((th, i) => {
                        th.dataset.dtOrigWidth = th.style.width || '';
                        th.style.width = `${lockedWidths[i]}px`;
                        th.style.minWidth = `${lockedWidths[i]}px`;
                    });
                    cols.forEach((col, i) => {
                        if (lockedWidths[i]) {
                            col.dataset.dtOrigWidth = col.style.width || '';
                            col.style.width = `${lockedWidths[i]}px`;
                        }
                    });
                    tableEl.style.tableLayout = 'fixed';
                }
            }

            tableEl.dataset.dtSkeleton = 'true';
            tbody.innerHTML = renderSkeletonRows(tableEl, rowCount);
            animate(tbody, { opacity: [0.25, 1] }, { duration: 0.2, ease: [0.22, 1, 0.36, 1] });
        } else if (tableEl.dataset.dtSkeleton === 'true') {
            delete tableEl.dataset.dtSkeleton;
            if (lockedWidths) {
                tableEl.style.tableLayout = '';
                tableEl.querySelectorAll('thead tr:first-child th').forEach((th) => {
                    th.style.width = th.dataset.dtOrigWidth ?? '';
                    th.style.minWidth = '';
                    delete th.dataset.dtOrigWidth;
                });
                tableEl.querySelectorAll('colgroup col').forEach((col) => {
                    col.style.width = col.dataset.dtOrigWidth ?? '';
                    delete col.dataset.dtOrigWidth;
                });
                lockedWidths = null;
            }
            if (tableWrap) {
                tableWrap.style.minHeight = '';
            }
        }
    });

    instance.on('draw.dt', () => {
        syncSelectionUI(tableEl);
        const tbody = tableEl.querySelector('tbody');
        if (!tbody) return;

        animate(tbody, { opacity: [0, 1] }, { duration: 0.26, ease: [0.22, 1, 0.36, 1] });
        const rows = Array.from(tbody.querySelectorAll('tr')).slice(0, 20);
        if (rows.length > 0) {
            animate(rows, { y: [6, 0] }, { duration: 0.26, ease: [0.22, 1, 0.36, 1] });
        }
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
            $(tableEl).DataTable().destroy(false);
        }
    });
};

// Delegated Selection & Bulk Action Events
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

    syncSelectionUI(tableEl);
});

LazyUI.on('change', '.lazy-datatable [data-dt-select-row]', (checkbox) => {
    const tableEl = checkbox.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    const id = checkbox.getAttribute('data-dt-select-row');
    if (!tableEl || !selected || !id) return;

    if (checkbox.checked) selected.add(id);
    else selected.delete(id);

    syncSelectionUI(tableEl);
});

LazyUI.on('click', '.lazy-datatable [data-dt-clear-selection]', (btn) => {
    const tableEl = btn.closest('.lazy-datatable')?.querySelector('table[data-lazy-datatable]');
    const selected = tableEl ? selectionStores.get(tableEl) : null;
    if (!tableEl || !selected) return;

    selected.clear();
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
