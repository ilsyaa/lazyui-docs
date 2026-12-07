<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/table/index.blade.php' => 'Main <x-lazy::table> wrapper with header/footer slots, scroll container, and loading indicator.',
        'resources/views/lazy-components/table/head.blade.php' => 'Table header wrapper (<x-lazy::table.head>).',
        'resources/views/lazy-components/table/body.blade.php' => 'Table body wrapper (<x-lazy::table.body>).',
        'resources/views/lazy-components/table/row.blade.php' => 'Table row (<x-lazy::table.row>) supporting selected and clickable states.',
        'resources/views/lazy-components/table/heading.blade.php' => 'Column header (<x-lazy::table.heading>) with align and sortable/sorted indicators.',
        'resources/views/lazy-components/table/cell.blade.php' => 'Table cell (<x-lazy::table.cell>) with align, nowrap, and muted styles.',
        'resources/views/lazy-components/table/empty.blade.php' => 'Built-in empty state row (<x-lazy::table.empty>) with icon, title, description, and action slot.',
        'resources/css/lazy/components/table.css' => 'Lightweight styling for striped, bordered, compact, hover, sticky-header, and loading bar.',
    ],
    'props' => [
        '<x-lazy::table>' => [
            ['name' => 'striped', 'type' => 'bool', 'default' => 'false', 'description' => 'Applies subtle alternating row backgrounds.'],
            ['name' => 'bordered', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds vertical cell borders between columns.'],
            ['name' => 'hover', 'type' => 'bool', 'default' => 'true', 'description' => 'Highlights rows on mouse hover.'],
            ['name' => 'compact', 'type' => 'bool', 'default' => 'false', 'description' => 'Reduces cell padding and font size for denser data views.'],
            ['name' => 'stickyHeader', 'type' => 'bool', 'default' => 'false', 'description' => 'Pins <thead> cells to the top when scrolling inside max-height.'],
            ['name' => 'loading', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays an indeterminate top progress bar and sets aria-busy="true".'],
            ['name' => 'maxHeight', 'type' => '?string', 'default' => 'null', 'description' => 'Optional CSS max-height (e.g. "360px") enabling vertical scrolling.'],
            ['name' => 'bare', 'type' => 'bool', 'default' => 'false', 'description' => 'Omits the .lazy-surface card wrapper when embedding inside another card.'],
        ],
        '<x-lazy::table.row>' => [
            ['name' => 'selected', 'type' => 'bool', 'default' => 'false', 'description' => 'Highlights the row with an accent tint and sets aria-selected="true".'],
            ['name' => 'clickable', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds pointer cursor styling for interactive rows.'],
        ],
        '<x-lazy::table.heading>' => [
            ['name' => 'align', 'type' => 'string', 'default' => "'start'", 'description' => "Text alignment: 'start', 'center', or 'end'."],
            ['name' => 'sortable', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders a clickable sort button with directional chevron icon.'],
            ['name' => 'sorted', 'type' => '?string', 'default' => 'null', 'description' => "Current sort direction: 'asc', 'desc', or null (also sets aria-sort)."],
            ['name' => 'nowrap', 'type' => 'bool', 'default' => 'true', 'description' => 'Prevents column header text from wrapping.'],
        ],
        '<x-lazy::table.cell>' => [
            ['name' => 'align', 'type' => 'string', 'default' => "'start'", 'description' => "Text alignment: 'start', 'center', or 'end'."],
            ['name' => 'nowrap', 'type' => 'bool', 'default' => 'false', 'description' => 'Prevents cell content from wrapping onto multiple lines.'],
            ['name' => 'muted', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders cell text in secondary muted color.'],
        ],
        '<x-lazy::table.empty>' => [
            ['name' => 'colspan', 'type' => 'int', 'default' => '1', 'description' => 'Number of columns the empty state cell should span.'],
            ['name' => 'title', 'type' => 'string', 'default' => "'No records found'", 'description' => 'Primary empty state heading.'],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Optional supporting message below the title.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Table structure (<x-lazy::table.head> and <x-lazy::table.body>, or standard <thead>/<tbody> markup).'],
        ['name' => 'header', 'description' => 'Optional top bar above the table for titles, search inputs, or action buttons.'],
        ['name' => 'footer / pagination', 'description' => 'Optional bottom bar below the table, ideal for Laravel {{ $items->links() }} pagination.'],
        ['name' => 'icon (on table.empty)', 'description' => 'Optional custom SVG icon inside <x-lazy::table.empty>.'],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        ['title' => 'Zero JavaScript Overhead', 'body' => 'Unlike <x-lazy::datatable> (DataTables.net), <x-lazy::table> ships zero JavaScript. Use it for standard Blade @forelse tables, Livewire-sorted tables (wire:click on <x-lazy::table.heading sortable>), and Laravel paginator views.'],
        ['title' => 'Works With Raw HTML Tags Too', 'body' => 'Even if you place plain <thead>, <tbody>, <tr>, <th>, and <td> tags inside <x-lazy::table>, the CSS selectors automatically style spacing, borders, striped rows, and sticky headers.'],
    ],
];
