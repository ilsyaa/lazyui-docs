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
                'description' => 'Root element ID used to resolve the chart instance via LazyChart.get(id). Auto-generated when omitted.',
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
        'description' => 'Resolve the chart instance with LazyChart.get(id) to update series/categories, refresh theme colors, or access the underlying ApexCharts instance via .chart.',
        'methods' => [
            ['name' => 'LazyChart.get', 'signature' => '(idOrEl): ChartComponent|null', 'description' => 'Returns the ChartComponent instance for the given ID or DOM element.'],
            ['name' => 'LazyChart.init', 'signature' => '(root = document): void', 'description' => 'Mounts any uninitialized [data-lazy-chart] elements inside the given root node.'],
            ['name' => 'chart.chart', 'signature' => 'ApexCharts|null', 'description' => 'Accesses the underlying native ApexCharts instance (e.g., chart.chart.dataURI()).'],
            ['name' => 'chart.update', 'signature' => '({ series, categories, options }): void', 'description' => 'Merges updated series, categories, or raw ApexCharts options and smoothly re-renders the chart.'],
            ['name' => 'chart.refreshTheme', 'signature' => '(): void', 'description' => 'Re-reads CSS semantic theme tokens and updates the chart palette.'],
            ['name' => 'chart.destroy', 'signature' => '(): void', 'description' => 'Destroys the underlying ApexCharts instance.'],
        ],
        'example' => <<<'JS'
const chart = LazyChart.get('docs-revenue-chart');

if (chart) {
    // Update series, categories, or ApexCharts options at runtime
    chart.update({
        categories: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        series: [
            { name: 'Revenue', data: [25100, 27400, 26900, 31200, 33800, 36400] },
        ],
    });

    // Access the underlying native ApexCharts instance
    chart.chart?.toggleSeries('Revenue');
}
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
