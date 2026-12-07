<?php

return [
    'file_notes' => [
        'resources/js/lazy/components/chart.js' => 'ApexCharts wrapper with live CSS token probing (--chart-1..5), lazy-settings theme sync, and wire:navigate teardown.',
        'resources/css/lazy/components/chart.css' => 'Frosted tooltip styling and adaptive surface overrides for ApexCharts.',
    ],
    'props' => [
        '<x-lazy::chart>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Root element ID used with LazyChart.get(id) and LazyChart.update(id, payload). Auto-generated when omitted.',
            ],
            [
                'name' => 'type',
                'type' => 'string',
                'default' => "'area'",
                'description' => 'ApexCharts chart type: area, line, bar, donut, pie, radialBar, radar, or polarArea.',
            ],
            [
                'name' => 'series',
                'type' => 'array',
                'default' => '[]',
                'description' => "Series data array. Use [['name' => '...', 'data' => [...]]] for cartesian/radar charts, or a flat numeric array [54, 31, 11, 4] for donut, pie, radialBar, and polarArea.",
            ],
            [
                'name' => 'categories',
                'type' => 'array',
                'default' => '[]',
                'description' => 'X-axis category labels for cartesian/radar charts, or slice/ring labels for donut, pie, radialBar, and polarArea.',
            ],
            [
                'name' => 'height',
                'type' => 'int|string',
                'default' => '280',
                'description' => 'Chart height in pixels (or a CSS height string supported by ApexCharts).',
            ],
            [
                'name' => 'colors',
                'type' => 'array|null',
                'default' => 'null',
                'description' => 'Optional custom color palette array. Defaults to the live --chart-1 through --chart-5 CSS theme tokens.',
            ],
            [
                'name' => 'stacked',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Stacks series values on bar and area charts.',
            ],
            [
                'name' => 'horizontal',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Renders horizontal bars when type="bar".',
            ],
            [
                'name' => 'sparkline',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Compact inline sparkline mode that hides axes, gridlines, and legend.',
            ],
            [
                'name' => 'toolbar',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Shows the built-in ApexCharts export and zoom menu toolbar.',
            ],
            [
                'name' => 'legend',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows or hides the bottom series legend (automatically hidden when sparkline is enabled).',
            ],
            [
                'name' => 'grid',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows or hides axis gridlines (automatically hidden on circular, radar, and sparkline charts).',
            ],
            [
                'name' => 'curve',
                'type' => 'string',
                'default' => "'smooth'",
                'description' => 'Stroke curve style for area and line charts: smooth, straight, or stepline.',
            ],
            [
                'name' => 'options',
                'type' => 'array',
                'default' => '[]',
                'description' => 'Raw ApexCharts options deep-merged on top of LazyUI defaults.',
            ],
        ],
    ],
    'slots' => [],
    'events' => [],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyChart)',
        'description' => 'Programmatic helpers exposed on window.LazyChart for updating series, accessing ApexCharts instances, and managing chart lifecycle.',
        'methods' => [
            [
                'name' => 'LazyChart.init',
                'signature' => '(root = document)',
                'description' => 'Mounts any uninitialized [data-lazy-chart] elements inside the given root node.',
            ],
            [
                'name' => 'LazyChart.get',
                'signature' => '(idOrEl)',
                'description' => 'Returns the underlying ApexCharts instance for the chart ID or DOM element (or null).',
            ],
            [
                'name' => 'LazyChart.update',
                'signature' => '(idOrEl, { series, categories, options })',
                'description' => 'Merges updated series, categories, or raw ApexCharts options and smoothly re-renders the chart.',
            ],
            [
                'name' => 'LazyChart.destroy',
                'signature' => '(idOrEl)',
                'description' => 'Destroys the ApexCharts instance and disposes its component registration.',
            ],
        ],
        'example' => <<<'JS'
// Update series, categories, or ApexCharts options at runtime
LazyChart.update('docs-revenue-chart', {
    categories: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    series: [
        { name: 'Revenue', data: [25100, 27400, 26900, 31200, 33800, 36400] },
    ],
});

// Access the underlying ApexCharts instance
const apex = LazyChart.get('docs-revenue-chart');

// Destroy a chart instance manually
LazyChart.destroy('docs-revenue-chart');
JS,
    ],
    'notes' => [
        [
            'title' => 'Adaptive Theme & Palette Sync',
            'body' => 'Reads --chart-1 through --chart-5, --text-*, --border-subtle, and --bg-card via offscreen canvas color probing so modern CSS light-dark() and oklch() tokens convert cleanly for ApexCharts. Charts automatically refresh when LazySettings emits the lazy-settings event or the OS color scheme changes.',
        ],
        [
            'title' => 'Livewire & wire:navigate Safe',
            'body' => 'The inner chart canvas uses wire:ignore to prevent Livewire DOM morph conflicts. Active ApexCharts instances are destroyed automatically on livewire:navigating via LazyUI.onNavigate and re-mounted on livewire:navigated.',
        ],
        [
            'title' => 'Reduced Motion & Custom Tooltips',
            'body' => 'Animations automatically disable when prefers-reduced-motion: reduce is enabled. Built-in custom HTML tooltips escape all labels and format numbers >= 1,000 cleanly (e.g., 12.4k).',
        ],
        [
            'title' => 'Vite Vendor Chunking',
            'body' => 'Split apexcharts and svg.js into a dedicated vendor-apexcharts chunk in vite.config.js so charting code stays cached independently from your core LazyUI application bundle.',
        ],
    ],
];
