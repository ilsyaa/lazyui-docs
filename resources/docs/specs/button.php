<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/button/index.blade.php' => 'Polymorphic button/link component with semantic variants, sizes, pill/square modes, icon slots, and loading spinner.',
        'resources/views/lazy-components/button/group.blade.php' => 'Horizontal role="group" wrapper that joins adjacent buttons with shared outer rounding and subtle dividers.',
    ],
    'props' => [
        '<x-lazy::button>' => [
            ['name' => 'variant', 'type' => "'primary'|'secondary'|'outline'|'ghost'|'danger'|'success'|'warning'", 'default' => "'primary'", 'description' => 'Visual style and semantic color intent of the button.'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Controls button height, horizontal padding, text size, and icon dimensions.'],
            ['name' => 'shape', 'type' => "'default'|'pill'", 'default' => "'default'", 'description' => 'Corner radius style: rounded-lg (rounded-md for xs) or fully rounded pill.'],
            ['name' => 'type', 'type' => "'button'|'submit'|'reset'", 'default' => "'button'", 'description' => 'HTML type attribute applied when rendering as a <button> element.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the component as an <a> anchor instead of a <button> when provided.'],
            ['name' => 'square', 'type' => 'bool', 'default' => 'false', 'description' => 'Enforces equal width and height (1:1 aspect ratio) for icon-only buttons.'],
            ['name' => 'loading', 'type' => 'bool', 'default' => 'false', 'description' => 'Replaces the leading icon with an animated spinner, sets aria-busy="true", and disables interaction.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables the button (or sets aria-disabled="true" and tabindex="-1" in link mode).'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Button text label (optional when using square icon-only mode), or grouped <x-lazy::button> children inside <x-lazy::button.group>.'],
        ['name' => 'icon', 'description' => 'Optional leading icon slot rendered before the label; automatically swapped for a spinner while loading is true.'],
        ['name' => 'iconTrailing', 'description' => 'Optional trailing icon slot rendered after the label.'],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Loading & Disabled Accessibility',
            'body' => 'Setting loading automatically disables clicks and adds aria-busy="true". On <button> elements this sets the native disabled attribute; on <a> links it sets aria-disabled="true", tabindex="-1", and disables pointer events.',
        ],
        [
            'title' => 'Icon-Only Square Buttons',
            'body' => 'Pass square with an icon slot and an empty body to render a compact 1:1 icon button. Always include an aria-label attribute so screen readers announce the action.',
        ],
        [
            'title' => 'Attribute & Livewire Forwarding',
            'body' => 'All extra attributes such as wire:click, wire:navigate, wire:loading.attr="disabled", form, or target merge cleanly onto the underlying <button> or <a> element.',
        ],
        [
            'title' => 'Button Groups',
            'body' => 'Wrap related actions in <x-lazy::button.group> (which renders role="group") to strip inner corner radii and borders while separating items with divide-x divide-subtle.',
        ],
    ],
];
