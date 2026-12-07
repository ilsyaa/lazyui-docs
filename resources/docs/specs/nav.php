<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/layout/nav/index.blade.php' => 'Root <nav> landmark container for <x-lazy::layout.nav>.',
        'resources/views/lazy-components/layout/nav/group.blade.php' => 'Static labeled section or zero-JS <details> collapsible submenu group for <x-lazy::layout.nav.group>.',
        'resources/views/lazy-components/layout/nav/item.blade.php' => 'Sidebar navigation link with active highlight, icon/dot indicator, badge, disabled state, and Livewire navigate support.',
    ],
    'presets' => ['sidebar-inset', 'dual-sidebar'],
    'props' => [
        '<x-lazy::layout.nav>' => [
            [
                'name' => 'label',
                'type' => 'string',
                'default' => "'Navigation'",
                'description' => 'Accessible aria-label applied to the <nav> landmark element.',
            ],
        ],
        '<x-lazy::layout.nav.group>' => [
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Section heading text or collapsible <summary> trigger label.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'label'",
                'default' => "'default'",
                'description' => 'Collapsible trigger style: default renders a nav row with a chevron and left border rail; label renders a compact muted section heading that reveals a chevron on hover.',
            ],
            [
                'name' => 'collapsible',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Turns the group into a native HTML <details> disclosure menu with zero JavaScript.',
            ],
            [
                'name' => 'open',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Expands the group by default when collapsible is true.',
            ],
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Shared native <details name="..."> identifier for exclusive accordion behavior where only one sibling group stays open at a time.',
            ],
        ],
        '<x-lazy::layout.nav.item>' => [
            [
                'name' => 'href',
                'type' => 'string',
                'default' => "'#'",
                'description' => 'Destination URL for the navigation link (omitted when disabled is true).',
            ],
            [
                'name' => 'active',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Highlights the item as the active route and sets aria-current="page".',
            ],
            [
                'name' => 'badge',
                'type' => 'string|int|null',
                'default' => 'null',
                'description' => 'Small count or text badge displayed on the trailing edge of the item.',
            ],
            [
                'name' => 'dot',
                'type' => 'bool|string|null',
                'default' => 'null',
                'description' => 'Status dot indicator (true/accent, primary, success, warning, danger, info, chart-1 to chart-5, or a custom bg-* class). Shows in the leading icon slot if no icon is provided, or trailing beside the badge when an icon is present.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables interaction, omits href, and sets aria-disabled="true" with tabindex="-1".',
            ],
            [
                'name' => 'navigate',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds Livewire wire:navigate to the anchor for SPA-style page transitions.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Navigation groups and items inside nav/nav.group, or the link label inside nav.item.',
        ],
        [
            'name' => 'icon',
            'description' => 'Leading icon slot on <x-lazy::layout.nav.item> and collapsible <x-lazy::layout.nav.group> (default variant), automatically constrained to 16×16px (size-4 [&>svg]:size-full).',
        ],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Shared Layout Building Blocks vs Preset Parts',
            'body' => 'components/layout/ holds cross-preset building blocks (container.blade.php, header.blade.php, and nav/*) shared across layouts, while preset-specific parts such as rail.blade.php (dual-sidebar) and navbar.blade.php (topbar) live inside presets/{preset}/.',
        ],
        [
            'title' => 'Zero-JS Collapsible & Nested Submenus',
            'body' => 'Collapsible groups rely on native <details> and <summary> elements styled by .lazy-nav-collapse, supporting arbitrary nesting and exclusive accordions via the HTML name attribute without custom JavaScript.',
        ],
        [
            'title' => 'Collapsed Sidebar Rail Support',
            'body' => 'Items and groups emit semantic data-lazy-nav-* hooks and native title tooltips so the sidebar-inset and dual-sidebar presets can collapse cleanly into an icon rail.',
        ],
    ],
];
