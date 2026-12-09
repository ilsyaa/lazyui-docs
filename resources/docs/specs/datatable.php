<?php

return [
    'composer' => [
        'yajra/laravel-datatables-oracle' => '^13.3',
    ],
    'file_notes' => [
        'resources/js/lazy/components/datatable.js' => 'Zero-jQuery DataTables.net v2 integration with selection/bulk actions, filter forms, column search operators, expandable child rows, and wire:navigate cleanup.',
        'resources/css/lazy/components/datatable.css' => 'Adaptive density, border variants, pagination controls, and semantic token styling for DataTables.',
    ],
    'props' => [
        '<x-lazy::datatable>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Table element ID used with LazyDataTable helpers. Auto-generated when omitted.',
            ],
            [
                'name' => 'src',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Ajax JSON endpoint URL (e.g., a Laravel controller route or Yajra DataTables endpoint).',
            ],
            [
                'name' => 'serverSide',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Enables DataTables serverSide processing when src is provided.',
            ],
            [
                'name' => 'columns',
                'type' => 'array',
                'default' => '[]',
                'description' => 'Column definitions passed to DataTables (data, name, orderable, searchable, render) plus LazyUI helpers (label/title, align, searchType, hideable, width). Auto-generates <thead> when no <thead> is passed in the slot.',
            ],
            [
                'name' => 'order',
                'type' => 'array|null',
                'default' => 'null',
                'description' => "Initial sort order, e.g. [[0, 'asc']]. Automatically shifted when selectable or expandable columns are prepended.",
            ],
            [
                'name' => 'pageLength',
                'type' => 'int',
                'default' => '10',
                'description' => 'Default number of rows displayed per page.',
            ],
            [
                'name' => 'lengthMenu',
                'type' => 'array',
                'default' => '[10, 25, 50, 100]',
                'description' => 'Page-size choices shown in the length dropdown.',
            ],
            [
                'name' => 'searching',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows or hides the global search input.',
            ],
            [
                'name' => 'ordering',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables or disables column header sorting.',
            ],
            [
                'name' => 'paging',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables or disables pagination controls.',
            ],
            [
                'name' => 'info',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows or hides the "Showing X–Y of Z" summary text.',
            ],
            [
                'name' => 'stateSave',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Persists pagination, search, sorting, and column visibility in localStorage.',
            ],
            [
                'name' => 'searchPlaceholder',
                'type' => 'string',
                'default' => "'Search...'",
                'description' => 'Placeholder text inside the global search input.',
            ],
            [
                'name' => 'density',
                'type' => "'compact'|'default'|'relaxed'",
                'default' => "'default'",
                'description' => 'Controls row and toolbar padding density.',
            ],
            [
                'name' => 'border',
                'type' => "'horizontal'|'dashed'|'full'|'none'",
                'default' => "'horizontal'",
                'description' => 'Controls row divider and cell grid border styling.',
            ],
            [
                'name' => 'bordered',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Shorthand alias for border="full".',
            ],
            [
                'name' => 'striped',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds alternating row background shading.',
            ],
            [
                'name' => 'hoverable',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Highlights rows on pointer hover.',
            ],
            [
                'name' => 'selectable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Prepends selection checkboxes, a select-all header checkbox, and the animated bulk actions bar.',
            ],
            [
                'name' => 'rowKey',
                'type' => 'string',
                'default' => "'id'",
                'description' => 'JSON row key (or data-row-id attribute on <tr>) used to track selected row IDs.',
            ],
            [
                'name' => 'deleteUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Endpoint URL for declarative DELETE requests via data-dt-delete="{id}" (with optional data-dt-confirm) or data-dt-bulk-action="delete".',
            ],
            [
                'name' => 'bulkActions',
                'type' => 'array',
                'default' => '[]',
                'description' => "Bulk action buttons rendered when rows are selected, e.g. [['label' => 'Delete', 'action' => 'delete', 'variant' => 'danger']].",
            ],
            [
                'name' => 'filterMode',
                'type' => "'popover'|'collapse'",
                'default' => "'popover'",
                'description' => 'Presentation for <x-slot:filters>: a floating popover menu or a collapsible panel below the toolbar.',
            ],
            [
                'name' => 'filterTitle',
                'type' => 'string',
                'default' => "'Filters'",
                'description' => 'Header title displayed inside the filter popover.',
            ],
            [
                'name' => 'filterWidth',
                'type' => 'string',
                'default' => "'w-80 max-w-[calc(100vw-2rem)]'",
                'description' => 'Tailwind width classes applied to the filter popover panel.',
            ],
            [
                'name' => 'columnToggle',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds a Columns popover button to toggle individual column visibility (respects hideable: false / data-hideable="false").',
            ],
            [
                'name' => 'columnSearch',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds a per-column search row with type-aware operators (string, number, date, datetime) via searchType or data-search-type on <th>.',
            ],
            [
                'name' => 'columnSearchPosition',
                'type' => "'top'|'bottom'",
                'default' => "'top'",
                'description' => 'Places the per-column search row below column headers (top) or in the table footer (bottom).',
            ],
            [
                'name' => 'columnControl',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Alias for columnSearch matching the DataTables ColumnControl search protocol.',
            ],
            [
                'name' => 'expandable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Prepends an expand chevron column to toggle animated child detail rows.',
            ],
            [
                'name' => 'expandMode',
                'type' => "'multi'|'single'",
                'default' => "'multi'",
                'description' => 'Allows multiple child rows open at once (multi) or auto-closes sibling rows like an accordion (single).',
            ],
            [
                'name' => 'config',
                'type' => 'array',
                'default' => '[]',
                'description' => 'Extra raw DataTables options merged into the final configuration (such as emptyText, zeroRecordsText, pagingType, or language).',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Optional <thead> (auto-generated from :columns when omitted), <tbody> for client-side HTML tables, and <x-lazy::datatable.render name="..."> Blade cell templates with {field}, {nested.field}, and {value} placeholders.',
        ],
        [
            'name' => 'filters',
            'description' => 'Form inputs rendered inside the Filter popover or collapsible filter bar. Changes automatically reload Ajax tables with filters[name] query params and update the active filter badge.',
        ],
        [
            'name' => 'toolbar',
            'description' => 'Additional buttons or controls rendered in the top-right toolbar alongside Filter and Columns.',
        ],
        [
            'name' => 'bulk',
            'description' => 'Custom buttons or markup rendered inside the floating bulk actions bar alongside :bulk-actions.',
        ],
        [
            'name' => 'expand',
            'description' => 'Template markup for expandable child rows supporting automatically HTML-escaped {field} and {nested.field} placeholders.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy:datatable:ready',
            'detail' => '{ instance, table }',
            'description' => 'Dispatched on the .lazy-datatable wrapper once DataTables initialization and toolbar wiring complete.',
        ],
        [
            'name' => 'lazy:datatable:bulk',
            'detail' => '{ action, ids, instance, table }',
            'description' => 'Dispatched on the .lazy-datatable wrapper whenever a bulk action button is clicked.',
        ],
        [
            'name' => 'lazy:datatable:expand',
            'detail' => '{ shown, row, data, tr, container, instance }',
            'description' => 'Dispatched on the .lazy-datatable wrapper whenever an expandable child row is opened or collapsed.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyDataTable)',
        'description' => 'Resolve the table instance with LazyDataTable.get(id) to register cell/expand/bulk handlers, reload Ajax data, subscribe to events via .on(), or access the native DataTables v2 instance via .dt.',
        'methods' => [
            ['name' => 'LazyDataTable.get', 'signature' => '(idOrEl): DataTableComponent|null', 'description' => 'Returns the DataTableComponent instance for the table ID or wrapper element (safe to call before or after mount).'],
            ['name' => 'LazyDataTable.init', 'signature' => '(): void', 'description' => 'Initializes all unmounted table[data-lazy-datatable] elements in the document.'],
            ['name' => 'table.dt', 'signature' => 'DataTable|null', 'description' => 'Accesses the underlying native DataTables v2 API instance (e.g., table.dt.search("...").draw()).'],
            ['name' => 'table.reload', 'signature' => '(resetPaging = false): void', 'description' => 'Reloads Ajax data while optionally keeping the current pagination page.'],
            ['name' => 'table.getSelectedIds', 'signature' => '(): string[]', 'description' => 'Returns an array of currently selected row IDs.'],
            ['name' => 'table.clearSelection', 'signature' => '(): void', 'description' => 'Clears all selected row IDs and collapses the bulk actions bar.'],
            ['name' => 'table.onBulk', 'signature' => '(handlerOrMap): this', 'description' => 'Registers per-action handlers ({ activate, delete }) or a catch-all callback receiving (ids, { action, dt, table, clearSelection, reload }).'],
            ['name' => 'table.render', 'signature' => '(mapOrCol, fn?): this', 'description' => 'Registers custom JS cell renderers (data, type, row, meta) => string keyed by column name or data field.'],
            ['name' => 'table.onExpand', 'signature' => '(renderer): this', 'description' => 'Registers a custom expandable row renderer (data, row, tr) => htmlString | Node.'],
            ['name' => 'table.setExpandMode', 'signature' => "('multi'|'single'): this", 'description' => 'Switches expandable row behavior between multi-open and accordion single-open at runtime.'],
            ['name' => 'table.setColumnSearchPosition', 'signature' => "('top'|'bottom'): this", 'description' => 'Moves the per-column search row between <thead> (top) and <tfoot> (bottom) at runtime.'],
            ['name' => 'table.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to ready, expand, or bulk events. Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const table = LazyDataTable.get('users-table');

if (table) {
    // Register custom cell renderers while keeping controller JSON clean
    table.render({
        salary: (data, type) => (type === 'display' ? `$${Number(data).toLocaleString()}` : data),
    });

    // Handle bulk actions with built-in helpers
    table.onBulk({
        delete: async (ids, { clearSelection, reload }) => {
            if (!await LazyAlert.danger({ title: `Delete ${ids.length} users?` })) return;
            clearSelection();
            reload();
        },
    });

    // Subscribe to lifecycle events
    table.on('ready', ({ instance }) => console.log('DataTable ready:', instance));

    // Reload Ajax data or access native DataTables v2 API
    table.reload();
    table.dt?.search('engineer').draw();
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Laravel SSR & Yajra ColumnControl Protocol',
            'body' => 'Server-side routes should return standard DataTables JSON ({ draw, recordsTotal, recordsFiltered, data }). Inputs inside <x-slot:filters> are automatically appended as filters[name] query parameters, and per-column search rules send columns[i][columnControl][search] ({ value, logic, type }), matching yajra/laravel-datatables-oracle.',
        ],
        [
            'title' => 'Expandable Row Content Resolution',
            'body' => 'When expandable is enabled, child row content resolves in order: (1) LazyDataTable.get(id).onExpand(fn), (2) <x-slot:expand> with auto-escaped {field} / {nested.field} placeholders, (3) static data-expand="..." on <tr>, or (4) an automatic responsive key-value grid for JSON objects.',
        ],
        [
            'title' => 'Zero jQuery & wire:navigate Safe',
            'body' => 'Built on standalone datatables.net v2 with no jQuery dependency. Active DataTables instances are destroyed via LazyUI.onNavigate before Livewire navigation and re-initialized on livewire:navigated.',
        ],
        [
            'title' => 'Vite Vendor Chunking',
            'body' => 'Group datatables.net into a dedicated vendor-datatables chunk in vite.config.js so table runtime code is cached separately from core LazyUI scripts.',
        ],
    ],
];
