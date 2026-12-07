<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/callout/index.blade.php' => 'Zero-JS <x-lazy::callout> inline banner template with semantic variants, appearances, custom icon/actions slots, and dismiss button.',
    ],
    'props' => [
        '<x-lazy::callout>' => [
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => "Semantic color & icon variant: 'default', 'info', 'success', 'warning', or 'danger'."],
            ['name' => 'appearance', 'type' => 'string', 'default' => "'surface'", 'description' => "Visual surface style: 'surface' (clean card + semantic icon badge), 'outline' (transparent + semantic border), or 'bar' (2px left accent bar)."],
            ['name' => 'title', 'type' => '?string', 'default' => 'null', 'description' => 'Optional heading line displayed at the top of the callout.'],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Optional plain-text description (can also pass rich HTML via default slot).'],
            ['name' => 'icon', 'type' => 'bool|slot', 'default' => 'true', 'description' => 'Set to false to hide the leading icon, or pass <x-slot:icon> for a custom SVG.'],
            ['name' => 'dismissible', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders a close button (×) that removes the callout from the DOM.'],
            ['name' => 'compact', 'type' => 'bool', 'default' => 'false', 'description' => 'Uses tighter padding (p-3 instead of p-4) for inline form notices.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Main callout body content (paragraphs, links, or lists).'],
        ['name' => 'icon', 'description' => 'Custom leading SVG icon replacing the default variant icon.'],
        ['name' => 'actions', 'description' => 'Action buttons or links rendered below the body content.'],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        ['title' => 'Callout vs Alert', 'body' => 'Use <x-lazy::callout> for static inline notices inside a page or form. Use <x-lazy::alert> / LazyAlert when you need a modal confirmation dialog.'],
        ['title' => 'Accessible Roles', 'body' => 'Warning and danger callouts automatically use role="alert", while default, info, and success callouts use role="note".'],
    ],
];
