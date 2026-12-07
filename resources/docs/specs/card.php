<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/card/index.blade.php' => 'Main adaptive card container using .lazy-surface with optional title/description props, header/footer slots, padding scale, and hover state.',
        'resources/views/lazy-components/card/header.blade.php' => 'Composable header wrapper (px-6 pt-6 pb-2) intended for use with padding="none".',
        'resources/views/lazy-components/card/title.blade.php' => 'Composable <h3> heading styled for card headers.',
        'resources/views/lazy-components/card/description.blade.php' => 'Composable muted subtitle paragraph placed beneath <x-lazy::card.title>.',
        'resources/views/lazy-components/card/content.blade.php' => 'Composable main body section (px-6 py-4) for structured card layouts.',
        'resources/views/lazy-components/card/footer.blade.php' => 'Composable full-bleed tinted footer bar (rounded-b-2xl bg-elevated/35) with flex action alignment.',
    ],
    'props' => [
        '<x-lazy::card>' => [
            ['name' => 'title', 'type' => 'string|null', 'default' => 'null', 'description' => 'Shorthand heading rendered at the top of the card when the header slot is not provided.'],
            ['name' => 'description', 'type' => 'string|null', 'default' => 'null', 'description' => 'Shorthand subtitle rendered below title when the header slot is not provided.'],
            ['name' => 'padding', 'type' => "'none'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Internal container padding: none (p-0), sm (p-4), md (p-6), or lg (p-8). Use none with composable sub-components.'],
            ['name' => 'hover', 'type' => 'bool', 'default' => 'false', 'description' => 'Applies a smooth subtle surface tint (hover:bg-elevated/50) on pointer hover.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Primary card body content (or inner content of any <x-lazy::card.*> sub-component).'],
        ['name' => 'header', 'description' => 'Optional custom header slot on <x-lazy::card> that replaces the built-in title and description markup.'],
        ['name' => 'footer', 'description' => 'Optional footer slot on <x-lazy::card>, rendered below the body with top spacing (mt-6).'],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Adaptive Surface System',
            'body' => 'Every card uses the .lazy-surface class and bg-card semantic token, adapting automatically to light/dark themes as well as Shadow, Border, and Flat surface modes.',
        ],
        [
            'title' => 'Shorthand vs. Composable Layout',
            'body' => 'Use title, description, and header/footer slots for quick cards. When you need full-bleed sections or the tinted bottom action bar, set padding="none" and compose <x-lazy::card.header>, <x-lazy::card.title>, <x-lazy::card.description>, <x-lazy::card.content>, and <x-lazy::card.footer>.',
        ],
        [
            'title' => 'Interactive Cards',
            'body' => 'Enable the hover prop on clickable summary cards or navigation tiles to give subtle hover feedback without breaking theme surface contrast.',
        ],
    ],
];
