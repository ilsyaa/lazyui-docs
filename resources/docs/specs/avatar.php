<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/avatar/index.blade.php' => 'Avatar element with image rendering, onerror fallback to initials/icon, sizes, shapes, status dot, and link support.',
        'resources/views/lazy-components/avatar/group.blade.php' => 'Overlapping avatar stack with consistent ring separation and optional +N remainder counter.',
    ],
    'props' => [
        '<x-lazy::avatar>' => [
            ['name' => 'src', 'type' => 'string|null', 'default' => 'null', 'description' => 'Image URL. Automatically falls back to initials or icon if missing or on load error.'],
            ['name' => 'alt', 'type' => 'string|null', 'default' => 'name', 'description' => 'Image alt text for accessibility.'],
            ['name' => 'name', 'type' => 'string|null', 'default' => 'null', 'description' => 'Full name used to automatically compute 1–2 uppercase initials.'],
            ['name' => 'initials', 'type' => 'string|null', 'default' => 'null', 'description' => 'Explicit initials override (e.g. "AP").'],
            ['name' => 'size', 'type' => 'string', 'default' => "'md'", 'description' => 'Avatar size: xs, sm, md, lg, or xl.'],
            ['name' => 'shape', 'type' => 'string', 'default' => "'circle'", 'description' => 'Shape style: circle or square.'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => 'Initials background tone: default, accent, info, success, warning, or danger.'],
            ['name' => 'status', 'type' => 'string|null', 'default' => 'null', 'description' => 'Presence dot at bottom-right: online, away, busy, or offline.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the avatar as an interactive link with subtle hover scale.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is set.'],
            ['name' => 'ring', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds a ring-2 ring-card outline.'],
        ],
        '<x-lazy::avatar.group>' => [
            ['name' => 'size', 'type' => 'string', 'default' => "'md'", 'description' => 'Shared size (xs, sm, md, lg, xl) inherited by child avatars via @aware.'],
            ['name' => 'remainder', 'type' => 'int|string|null', 'default' => 'null', 'description' => 'Optional overflow count rendered as a +N counter pill at the end of the stack.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Optional custom SVG icon fallback when no src or name is provided.'],
        ['name' => 'badge', 'description' => 'Optional custom corner badge replacing the built-in status dot.'],
    ],
    'events' => [],
    'notes' => [
        [
            'title' => 'Zero-JS & Graceful Image Fallback',
            'body' => 'Pure Blade + Tailwind CSS with semantic tokens. If src fails to load, an inline onerror handler hides the broken <img> and reveals the initials or icon fallback cleanly.',
        ],
    ],
];
