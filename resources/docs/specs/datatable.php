<?php

return [
    'composer' => [
        'yajra/laravel-datatables-oracle' => '^13.3',
    ],
    'file_notes' => [
        'resources/js/lazy/components/datatable.js' => 'Zero-jQuery DataTables.net v2 runtime with composable Blade slots, DOM column parsing, {row.*}/{bulk.*} interpolation, external for="table-id" controls, ColumnControl, expandable rows, and declarative DELETE.',
        'resources/css/lazy/components/datatable.css' => 'Adaptive density, border variants, pagination pills, and semantic token styling for DataTables (including external controls).',
    ],
    'props' => [
        '<x-lazy::datatable>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Table element ID used for external for="table-id" controls and LazyDataTable.get(id). Auto-generated when omitted.',
            ],
            [
                'name' => 'src',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Ajax JSON endpoint URL (e.g., a Laravel controller route returning DataTables::eloquent(...)->toJson()).',
            ],
            [
                'name' => 'serverSide',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Enables DataTables serverSide processing when src is provided.',
            ],
            [
                'name' => 'order',
                'type' => 'array|null',
                'default' => 'null',
                'description' => "Initial sort order by index ([[0, 'asc']]) or column data/name key ([['name', 'asc']]). Automatically shifted when bulk selection or expand columns are prepended.",
            ],
            [
                'name' => 'pageLength',
                'type' => 'int',
                'default' => '10',
                'description' => 'Default number of rows displayed per page.',
            ],
            [
                'name' => 'stateSave',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Persists pagination, search, sorting, and column visibility in localStorage.',
            ],
            [
                'name' => 'rowKey',
                'type' => 'string',
                'default' => "'id'",
                'description' => 'JSON row key (or data-row-id attribute on <tr>) used to track selected row IDs.',
            ],
            [
                'name' => 'columnControl',
                'type' => "'top'|'bottom'|bool|null",
                'default' => 'null',
                'description' => "Enables the ColumnControl per-column search row globally and sets its position ('top' in <thead> or 'bottom' in <tfoot>; true = 'top'). Also activates automatically at 'top' if any <x-lazy::datatable.column> sets control.",
            ],
            [
                'name' => 'density',
                'type' => "'compact'|'default'|'relaxed'",
                'default' => "'default'",
                'description' => 'Controls row, header, and footer padding density.',
            ],
            [
                'name' => 'border',
                'type' => "'horizontal'|'dashed'|'full'|'none'",
                'default' => "'horizontal'",
                'description' => 'Controls row divider and cell grid border styling.',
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
                'name' => 'config',
                'type' => 'array',
                'default' => '[]',
                'description' => 'Extra raw DataTables options merged into the final configuration (such as emptyText, zeroRecordsText, or language).',
            ],
        ],
        '<x-lazy::datatable.column>' => [
            [
                'name' => 'data',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'JSON property key for this column. Omit (null) for pure action columns whose slot interpolates {row.*}.',
            ],
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'data',
                'description' => 'Optional SQL/Yajra column name (defaults to data). Only needed when querying joined aliases such as departments.name.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'Str::headline(data)',
                'description' => 'Column header text. Automatically derived from data when omitted.',
            ],
            [
                'name' => 'align',
                'type' => "'start'|'center'|'end'|null",
                'default' => 'null',
                'description' => 'Aligns both header and body cells for this column.',
            ],
            [
                'name' => 'orderable',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables or disables sorting on this column.',
            ],
            [
                'name' => 'searchable',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Includes or excludes this column from global search and ColumnControl.',
            ],
            [
                'name' => 'control',
                'type' => "bool|'string'|'number'|'date'|'datetime'|null",
                'default' => 'null',
                'description' => 'Controls per-column search for this column: true/type enables it, false disables it, null inherits root columnControl.',
            ],
            [
                'name' => 'hideable',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Set false to lock this column out of the Columns visibility toggle menu.',
            ],
            [
                'name' => 'visible',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Initial column visibility state.',
            ],
            [
                'name' => 'width',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional CSS width passed to DataTables (e.g., "120px").',
            ],
        ],
        '<x-lazy::datatable.search>' => [
            [
                'name' => 'placeholder',
                'type' => 'string',
                'default' => "'Search...'",
                'description' => 'Placeholder text inside the global search input.',
            ],
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.filters>' => [
            [
                'name' => 'mode',
                'type' => "'popover'|'collapse'",
                'default' => "'popover'",
                'description' => 'Renders filters inside a floating popover or a collapsible bar docked below the table header.',
            ],
            [
                'name' => 'title',
                'type' => 'string',
                'default' => "'Filters'",
                'description' => 'Header title shown inside the filter popover.',
            ],
            [
                'name' => 'width',
                'type' => 'string',
                'default' => "'w-80 max-w-[calc(100vw-2rem)]'",
                'description' => 'Tailwind width classes for the filter popover panel.',
            ],
            [
                'name' => 'label',
                'type' => 'string',
                'default' => "'Filter'",
                'description' => 'Trigger button label.',
            ],
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.column-toggle>' => [
            [
                'name' => 'label',
                'type' => 'string',
                'default' => "'Columns'",
                'description' => 'Trigger button label.',
            ],
            [
                'name' => 'title',
                'type' => 'string',
                'default' => "'Columns'",
                'description' => 'Popover header title.',
            ],
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.length>' => [
            [
                'name' => 'menu',
                'type' => 'array',
                'default' => '[10, 25, 50, 100]',
                'description' => 'Page-size choices rendered in the select dropdown.',
            ],
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.info>' => [
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.pagination>' => [
            [
                'name' => 'for',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Target DataTable ID when placed outside <x-lazy::datatable>.',
            ],
        ],
        '<x-lazy::datatable.expand>' => [
            [
                'name' => 'mode',
                'type' => "'multi'|'single'",
                'default' => "'multi'",
                'description' => 'Allows multiple child rows open at once (multi) or auto-closes sibling rows like an accordion (single). Leave slot empty for auto-grid.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'header',
            'description' => 'Optional top toolbar area. Not rendered when omitted. Place <x-lazy::datatable.search>, <x-lazy::datatable.filters>, <x-lazy::datatable.column-toggle>, or standard buttons freely inside.',
        ],
        [
            'name' => 'columns',
            'description' => 'Declares table columns via <x-lazy::datatable.column>. Any column with inner slot content automatically renders that Blade template using {row.*}, :row.* (for Laravel route() helpers), and {value} placeholders.',
        ],
        [
            'name' => 'bulk',
            'description' => 'Action buttons shown inside the floating bulk bar when rows are selected. Presence of this slot automatically enables row selection checkboxes. Use data-dt-delete="{bulk.ids}" data-dt-url="..." for zero-JS bulk delete.',
        ],
        [
            'name' => 'footer',
            'description' => 'Optional bottom area. Not rendered when omitted. Place <x-lazy::datatable.length>, <x-lazy::datatable.info>, and <x-lazy::datatable.pagination> freely inside.',
        ],
        [
            'name' => 'default',
            'description' => 'Accepts <x-lazy::datatable.expand> and/or standard <thead> + <tbody> markup for client-side HTML tables.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy:datatable:ready',
            'detail' => '{ instance, table }',
            'description' => 'Dispatched on the .lazy-datatable wrapper once DataTables initialization and control wiring complete.',
        ],
        [
            'name' => 'lazy:datatable:bulk',
            'detail' => '{ action, ids, instance, table }',
            'description' => 'Dispatched when a [data-dt-bulk-action] button is clicked.',
        ],
        [
            'name' => 'lazy:datatable:expand',
            'detail' => '{ shown, row, tr, data, table }',
            'description' => 'Dispatched on the .lazy-datatable wrapper whenever an expandable child row is opened or collapsed.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyDataTable)',
        'description' => 'Optional escape hatch for custom JS cell renderers, custom non-delete bulk actions, or direct DataTables v2 API access via LazyDataTable.get(id).',
        'methods' => [
            ['name' => 'LazyDataTable.get', 'signature' => '(idOrEl): DataTableComponent | null', 'description' => 'Resolves the DataTable wrapper instance (safe before or after mount).'],
            ['name' => 'table.dt', 'signature' => 'DataTables.Api | null', 'description' => 'Underlying native DataTables v2 API instance.'],
            ['name' => 'table.reload', 'signature' => '(resetPaging = false): void', 'description' => 'Reloads Ajax data while optionally keeping the current page.'],
            ['name' => 'table.getSelectedIds', 'signature' => '(): string[]', 'description' => 'Returns the array of currently selected row IDs.'],
            ['name' => 'table.clearSelection', 'signature' => '(): void', 'description' => 'Clears all selected rows and hides the bulk actions bar.'],
            ['name' => 'table.render', 'signature' => '(mapOrColumn, fn?): this', 'description' => 'Registers JS column renderers before mount.'],
            ['name' => 'table.onBulk', 'signature' => '(handlerOrMap): this', 'description' => 'Registers custom bulk action handlers for [data-dt-bulk-action].'],
            ['name' => 'table.onExpand', 'signature' => '(renderer): this', 'description' => 'Registers a custom expandable row renderer (data, row, tr) => htmlString | Node.'],
            ['name' => 'table.setExpandMode', 'signature' => "('multi'|'single'): this", 'description' => 'Switches expandable row behavior between multi-open and accordion single-open at runtime.'],
            ['name' => 'table.setColumnControlPosition', 'signature' => "('top'|'bottom'): this", 'description' => 'Moves the ColumnControl row between <thead> and <tfoot> at runtime.'],
            ['name' => 'LazyDataTable.init', 'signature' => '(): void', 'description' => 'Scans and initializes unmounted table[data-lazy-datatable] elements.'],
        ],
    ],
    'notes' => [
        [
            'title' => 'Placeholder & Unified Delete Contract',
            'body' => 'Inside <x-lazy::datatable.column> and <x-lazy::datatable.expand>, {row.field} reads from the JSON row returned by :src (HTML-escaped including quotes), :row.field (and URL-encoded %3Arow.field) is the URL-safe alias for Laravel named routes such as route(\'users.show\', \':row.id\'), and {value} reads the current cell value. Inside <x-slot:bulk>, {bulk.ids} and {bulk.count} reference the selected rows. Both data-dt-delete="{row.id}" and data-dt-delete="{bulk.ids}" send DELETE { "ids": [...] } to data-dt-url with CSRF and LazyAlert/LazyToast.',
        ],
        [
            'title' => 'External Controls via for="table-id"',
            'body' => 'Every control sub-component (search, filters, column-toggle, length, info, pagination) can live inside <x-slot:header>/<x-slot:footer> OR anywhere outside <x-lazy::datatable> by setting for="table-id".',
        ],
        [
            'title' => 'Laravel SSR & Yajra ColumnControl Protocol',
            'body' => 'Keep controllers pure JSON using DataTables::eloquent($query)->toJson(). Inputs inside <x-lazy::datatable.filters> are sent as filters[name], and ColumnControl rules follow DataTables columns[i][columnControl][search] ({ value, logic, type }), supported natively by yajra/laravel-datatables-oracle.',
        ],
        [
            'title' => 'Zero jQuery & wire:navigate Safe',
            'body' => 'Built on standalone datatables.net v2 with no jQuery dependency. Active DataTables instances are destroyed via LazyUI.onNavigate before Livewire navigation and re-initialized on livewire:navigated.',
        ],
    ],
];
