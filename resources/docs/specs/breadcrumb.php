<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/breadcrumb/index.blade.php' => 'Semantic <nav aria-label="Breadcrumb"> wrapper providing shared separator style to child items.',
        'resources/views/lazy-components/breadcrumb/item.blade.php' => 'Individual breadcrumb entry handling separator icons, optional leading icon slot, active page state, and wire:navigate links.',
    ],
    'props' => [
        '<x-lazy::breadcrumb>' => [
            ['name' => 'separator', 'type' => "'chevron'|'slash'|'dot'|'arrow'", 'default' => "'chevron'", 'description' => 'Divider style inherited by all child <x-lazy::breadcrumb.item> elements.'],
        ],
        '<x-lazy::breadcrumb.item>' => [
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Destination URL. Renders as an <a> link when provided and active is false.'],
            ['name' => 'active', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the current page with aria-current="page" and primary text styling, disabling link rendering.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate to linked items for Livewire SPA page transitions.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Ordered list of <x-lazy::breadcrumb.item> elements on the container, or the visible label text on each item.'],
        ['name' => 'icon', 'description' => 'Optional leading icon slot on <x-lazy::breadcrumb.item> rendered beside the label (14×14px).'],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Accessible Landmark & Current Page',
            'body' => 'The container outputs <nav aria-label="Breadcrumb"> around an ordered list (<ol>). Items with active set emit aria-current="page" and render as plain text even if an href attribute is also supplied.',
        ],
        [
            'title' => 'Automatic Separator Placement',
            'body' => 'Each item renders its leading separator via @aware and automatically hides it on the first list item using group-first/bc:hidden, so no manual divider markup is needed.',
        ],
        [
            'title' => 'Overflow Truncation & Livewire',
            'body' => 'Every item applies min-w-0 and truncate so deep paths shrink cleanly inside compact layout headers. Add navigate on linked items to enable Livewire wire:navigate transitions.',
        ],
    ],
];
