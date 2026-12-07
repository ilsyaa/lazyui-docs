<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/badge/index.blade.php' => 'Adaptive badge template supporting semantic variants, soft/solid/outline appearances, dots, avatars, links, and removable dismiss buttons.',
        'resources/js/lazy/components/badge.js' => 'Delegated dismiss handler for removable badges with cancelable lazy-badge-remove event and smooth Motion exit.',
    ],
    'props' => [
        '<x-lazy::badge>' => [
            ['name' => 'variant', 'type' => "'default'|'accent'|'primary'|'success'|'warning'|'danger'|'info'", 'default' => "'default'", 'description' => 'Semantic color variant. primary is accepted as an alias for accent.'],
            ['name' => 'appearance', 'type' => "'soft'|'solid'|'outline'", 'default' => "'soft'", 'description' => 'Visual fill style: tinted soft background, high-contrast solid fill, or inset outline ring.'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Controls height, horizontal padding, text size, and icon/dot dimensions.'],
            ['name' => 'shape', 'type' => "'pill'|'rounded'|'square'", 'default' => "'pill'", 'description' => 'Corner radius style: pill (rounded-full) or rounded (rounded-md; square is an alias).'],
            ['name' => 'dot', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays a colored status dot indicator to the left of the label.'],
            ['name' => 'pulse', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds an animated ping halo around the status dot for live or active indicators (requires dot).'],
            ['name' => 'avatar', 'type' => 'string|null', 'default' => 'null', 'description' => 'Image URL rendered as a circular thumbnail on the leading side of the badge.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the badge as an interactive <a> link when provided.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Attaches wire:navigate to the rendered <a> tag when href is set.'],
            ['name' => 'removable', 'type' => 'bool', 'default' => 'false', 'description' => 'Appends a dismiss button on non-link badges that dispatches lazy-badge-remove and animates out.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Main label content displayed inside the badge.'],
        ['name' => 'icon', 'description' => 'Optional leading icon placed to the left of the label (ignored when avatar or dot is set).'],
        ['name' => 'iconTrailing', 'description' => 'Optional trailing icon placed to the right of the label.'],
    ],
    'events' => [
        ['name' => 'lazy-badge-remove', 'detail' => '{ badge: HTMLElement }', 'description' => 'Cancelable, bubbling CustomEvent dispatched on the badge when its remove button is clicked. Call event.preventDefault() to cancel automatic DOM removal.'],
    ],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Leading Media Precedence',
            'body' => 'Only one leading visual renders per badge, evaluated in priority order: avatar first, then dot, and finally the icon slot.',
        ],
        [
            'title' => 'Cancelable Removal',
            'body' => 'Clicking the remove button dispatches a cancelable lazy-badge-remove event before removing the node. Call event.preventDefault() if Livewire or custom state should control removal instead.',
        ],
        [
            'title' => 'Link Mode vs. Removable',
            'body' => 'When href is set, the badge renders as an <a> element with hover feedback and optional wire:navigate support. The removable dismiss button is only rendered on non-link <span> badges.',
        ],
        [
            'title' => 'Reduced Motion Support',
            'body' => 'Removable badges fade and scale out over 140ms via Motion, and remove immediately without animation when prefers-reduced-motion: reduce is active.',
        ],
    ],
];
