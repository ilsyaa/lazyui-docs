<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/stat/index.blade.php' => 'Main <x-lazy::stat> KPI metric card with auto-detected trend badge, icon badge, and optional href.',
        'resources/views/lazy-components/stat/group.blade.php' => 'Responsive grid wrapper (<x-lazy::stat.group>) for 1–4 KPI cards.',
        'resources/js/lazy/components/stat.js' => 'Motion-powered entrance & count-up animations plus window.LazyStat realtime update API.',
    ],
    'props' => [
        '<x-lazy::stat>' => [
            ['name' => 'id', 'type' => '?string', 'default' => 'null', 'description' => 'Element ID used to target the stat card via window.LazyStat.update(id, ...).'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Metric title displayed above the main value.'],
            ['name' => 'value', 'type' => 'string|int|float|null', 'default' => 'null', 'description' => 'Primary KPI figure (rendered with tabular-nums and animated count-up).'],
            ['name' => 'delta', 'type' => '?string', 'default' => 'null', 'description' => 'Change indicator (e.g. "+12.4%" or "-3.1%"). Auto-detects up/down trend from leading + or -.'],
            ['name' => 'trend', 'type' => '?string', 'default' => 'null', 'description' => "Override trend badge color/arrow: 'up', 'down', or 'neutral'."],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Comparison period text next to the delta badge (e.g. "vs last month").'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => "Icon badge semantic color: 'default', 'info', 'success', 'warning', or 'danger'."],
            ['name' => 'size', 'type' => 'string', 'default' => "'md'", 'description' => "Padding and value scale: 'sm', 'md', or 'lg'."],
            ['name' => 'animate', 'type' => 'bool', 'default' => 'true', 'description' => 'Enables staggered fade+slide entrance animation on initial load.'],
            ['name' => 'countUp', 'type' => 'bool', 'default' => 'true', 'description' => 'Enables smooth numeric count-up animation from 0 to value on load.'],
            ['name' => 'href', 'type' => '?string', 'default' => 'null', 'description' => 'Turns the card into a clickable <a> link with hover state.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is provided.'],
        ],
        '<x-lazy::stat.group>' => [
            ['name' => 'cols', 'type' => 'int', 'default' => '4', 'description' => 'Desktop column count (1, 2, 3, or 4).'],
            ['name' => 'gap', 'type' => 'string', 'default' => "'md'", 'description' => "Grid gap: 'sm' (gap-3), 'md' (gap-4), or 'lg' (gap-6)."],
        ],
    ],
    'slots' => [
        ['name' => 'icon', 'description' => 'Top-right SVG icon rendered inside a rounded semantic badge.'],
        ['name' => 'default', 'description' => 'Optional extra content below the delta row (e.g. progress bar or mini note).'],
        ['name' => 'footer', 'description' => 'Optional bottom section separated by a subtle top border.'],
    ],
    'events' => [
        ['name' => 'lazy-stat-update', 'detail' => '{ id, value, delta }', 'description' => 'Dispatched whenever LazyStat.update() or LazyStat.setValue() updates the card.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyStat)',
        'description' => 'Animate realtime KPI updates smoothly from WebSockets, Echo, polling, or fetch responses.',
        'methods' => [
            ['name' => 'update', 'signature' => '(target, { value, delta, trend, description, label })', 'description' => 'Smoothly interpolates from the current number to the new value and animates the delta badge.'],
            ['name' => 'setValue', 'signature' => '(target, value)', 'description' => 'Shorthand for updating only the metric value with count animation.'],
            ['name' => 'animate', 'signature' => '(target)', 'description' => 'Replays the entrance and count-up animation on demand.'],
            ['name' => 'get', 'signature' => '(target)', 'description' => 'Returns { value, delta, trend } for the target stat card.'],
        ],
        'example' => <<<'JS'
LazyStat.update('live-revenue', {
    value: '$54,810',
    delta: '+16.8%',
    description: 'updated just now',
});
JS,
    ],
    'notes' => [
        ['title' => 'Format-Preserving Count-Up', 'body' => 'Prefixes ($ , Rp ), thousand commas, decimals, and suffixes (%, ms) are automatically preserved frame-by-frame during count-up and realtime updates.'],
        ['title' => 'Reduced Motion Safe', 'body' => 'Both entrance and numeric interpolation automatically snap immediately when the user prefers reduced motion.'],
    ],
];
