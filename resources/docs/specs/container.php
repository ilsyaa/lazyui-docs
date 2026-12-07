<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/layout/container.blade.php' => 'Responsive max-width content wrapper shared across all LazyUI layout presets.',
    ],
    'presets' => ['sidebar-inset', 'dual-sidebar', 'topbar'],
    'props' => [
        '<x-lazy::layout.container>' => [
            [
                'name' => 'size',
                'type' => "'sm'|'md'|'lg'|'xl'|'2xl'|'wide'|'full'",
                'default' => "'lg'",
                'description' => 'Maximum width constraint: sm (max-w-2xl), md (max-w-4xl), lg (max-w-5xl), xl (max-w-7xl), 2xl (1440px), wide (1600px), or full (max-w-none).',
            ],
            [
                'name' => 'centered',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Applies mx-auto to horizontally center the container inside its parent.',
            ],
            [
                'name' => 'padded',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds responsive horizontal padding (px-4 sm:px-6 lg:px-8).',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Page or section content rendered inside the width-constrained wrapper.',
        ],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Shared Layout Building Blocks vs Preset Parts',
            'body' => 'components/layout/ holds cross-preset building blocks (such as container.blade.php, header.blade.php, and nav/*) that work across layouts, while preset-specific parts like rail.blade.php (dual-sidebar) and navbar.blade.php (topbar) live inside presets/{preset}/.',
        ],
        [
            'title' => 'Attribute Forwarding',
            'body' => 'Extra HTML attributes and Tailwind utility classes passed to <x-lazy::layout.container> are merged onto the outer <div> element.',
        ],
    ],
];
