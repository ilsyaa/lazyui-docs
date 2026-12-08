<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/timeline/index.blade.php' => 'Vertical timeline container supporting compact spacing, solid/dashed connector lines, and choreographed entrance animation.',
        'resources/views/lazy-components/timeline/item.blade.php' => 'Timeline entry with semantic dot or icon slot, timestamp, meta slot, description, and body slot.',
        'resources/js/lazy/components/timeline.js' => 'Viewport-aware staggered reveal animating markers, connector draw-down, and content slide-fade with window.LazyTimeline.',
    ],
    'props' => [
        '<x-lazy::timeline>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional element ID for resolving the instance via LazyTimeline.get(id).'],
            ['name' => 'compact', 'type' => 'bool', 'default' => 'false', 'description' => 'Reduces vertical spacing between timeline entries.'],
            ['name' => 'line', 'type' => 'string', 'default' => "'solid'", 'description' => 'Connector line style: solid or dashed.'],
            ['name' => 'animate', 'type' => 'bool', 'default' => 'true', 'description' => 'Enables viewport-aware staggered marker pop, connector draw-down, and content reveal animations.'],
        ],
        '<x-lazy::timeline.item>' => [
            ['name' => 'title', 'type' => 'string|null', 'default' => 'null', 'description' => 'Primary heading for the timeline entry.'],
            ['name' => 'description', 'type' => 'string|null', 'default' => 'null', 'description' => 'Secondary summary text displayed below the title.'],
            ['name' => 'time', 'type' => 'string|null', 'default' => 'null', 'description' => 'Monospace timestamp aligned opposite the title.'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => 'Semantic accent color for the dot or icon badge: default, info, success, warning, or danger.'],
            ['name' => 'active', 'type' => 'bool', 'default' => 'false', 'description' => 'Highlights the neutral marker with the active accent color.'],
        ],
    ],
    'slots' => [
        ['name' => 'default (item)', 'description' => 'Optional rich body content below the description (cards, code snippets, attachments, or metadata).'],
        ['name' => 'icon', 'description' => 'Optional SVG icon or avatar replacing the default status dot.'],
        ['name' => 'meta', 'description' => 'Optional badge or tag rendered inline next to the item title.'],
    ],
    'events' => [],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyTimeline)',
        'description' => 'Resolve the timeline instance with LazyTimeline.get(id) to replay draw-down and staggered reveal animations programmatically.',
        'methods' => [
            ['name' => 'LazyTimeline.get', 'signature' => '(id): TimelineComponent|null', 'description' => 'Returns the timeline instance for the given element ID (or DOM element).'],
            ['name' => 'timeline.animate', 'signature' => '()', 'description' => 'Replays the staggered marker pop, vertical line draw-down, and content slide-fade animation.'],
        ],
        'example' => <<<'JS'
// Replay the timeline entrance animation on demand
const timeline = LazyTimeline.get('deploy-log');
timeline?.animate();
JS,
    ],
    'notes' => [
        [
            'title' => 'Viewport-Aware & Reduced-Motion Safe',
            'body' => 'Timelines in the initial viewport animate immediately, while below-the-fold timelines animate when scrolled into view via IntersectionObserver. Automatically skips motion when prefers-reduced-motion is enabled.',
        ],
    ],
];
