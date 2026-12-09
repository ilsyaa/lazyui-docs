<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/dropdown/index.blade.php' => 'Root <x-lazy::dropdown> trigger wrapper and floating menu panel.',
        'resources/views/lazy-components/dropdown/item.blade.php' => 'Action button, link, or checkbox menu item (<x-lazy::dropdown.item>).',
        'resources/views/lazy-components/dropdown/items.blade.php' => 'Recursive array/JSON renderer (<x-lazy::dropdown.items>) supporting headings, separators, items, and nested submenus.',
        'resources/views/lazy-components/dropdown/label.blade.php' => 'Section heading label (<x-lazy::dropdown.label>).',
        'resources/views/lazy-components/dropdown/separator.blade.php' => 'Horizontal divider line (<x-lazy::dropdown.separator>).',
        'resources/views/lazy-components/dropdown/submenu.blade.php' => 'Nested hover/keyboard submenu container (<x-lazy::dropdown.submenu>).',
        'resources/js/lazy/components/dropdown.js' => 'window.LazyDropdown API, viewport-aware positioning, nested submenus, keyboard navigation, and wire:navigate cleanup.',
        'resources/css/lazy/components/dropdown.css' => 'Floating menu panel, highlight states, and submenu styling.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::dropdown>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Unique root ID used by window.LazyDropdown. Auto-generated if omitted.',
            ],
            [
                'name' => 'position',
                'type' => "'bottom-start'|'bottom-end'|'top-start'|'top-end'|'left'|'right'",
                'default' => "'bottom-start'",
                'description' => 'Preferred menu placement relative to the trigger; automatically flips when near viewport edges.',
            ],
            [
                'name' => 'width',
                'type' => 'string',
                'default' => "'w-48'",
                'description' => 'Tailwind width class (e.g., w-44, w-56, w-64) or "trigger" to match the trigger width dynamically.',
            ],
            [
                'name' => 'maxHeight',
                'type' => 'string',
                'default' => "'max-h-[calc(100vh-2rem)]'",
                'description' => 'Tailwind max-height class for the inner scrollable list. Pass "none" to disable vertical overflow scrolling.',
            ],
            [
                'name' => 'offset',
                'type' => 'int',
                'default' => '6',
                'description' => 'Gap in pixels between the trigger element and the floating menu panel.',
            ],
            [
                'name' => 'items',
                'type' => 'array|string',
                'default' => '[]',
                'description' => 'Optional PHP array or JSON string of items rendered automatically via <x-lazy::dropdown.items>.',
            ],
        ],
        '<x-lazy::dropdown.item>' => [
            [
                'name' => 'href',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Renders the item as an <a> anchor link instead of a <button> when provided and not disabled.',
            ],
            [
                'name' => 'navigate',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds Livewire wire:navigate to the anchor tag when href is set.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'danger'",
                'default' => "'default'",
                'description' => 'Visual intent styling; danger applies destructive text and hover background tint.',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional secondary muted description displayed below the label.',
            ],
            [
                'name' => 'kbd',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Keyboard shortcut label displayed inside a trailing <kbd> badge.',
            ],
            [
                'name' => 'checked',
                'type' => 'bool|null',
                'default' => 'null',
                'description' => 'When non-null (true/false), renders a check indicator slot and sets role="menuitemcheckbox" with aria-checked.',
            ],
            [
                'name' => 'keepOpen',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Keeps the dropdown open after clicking this item by setting data-keep-open.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables click and keyboard selection and sets aria-disabled="true".',
            ],
        ],
        '<x-lazy::dropdown.submenu>' => [
            [
                'name' => 'label',
                'type' => 'string',
                'default' => '(required)',
                'description' => 'Visible text label for the submenu trigger row.',
            ],
            [
                'name' => 'width',
                'type' => 'string',
                'default' => "'w-44'",
                'description' => 'Tailwind width class applied to the floating submenu panel.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables opening the nested submenu.',
            ],
        ],
        '<x-lazy::dropdown.items>' => [
            [
                'name' => 'items',
                'type' => 'array|string',
                'default' => '[]',
                'description' => 'PHP array or JSON string supporting label, heading, "---"/separator, href, navigate, kbd/shortcut, description, checked, keepOpen, variant/danger, disabled, icon, attributes, width, and nested children/items.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'trigger',
            'description' => 'Optional trigger element wrapper on <x-lazy::dropdown> that toggles the floating menu panel. Defaults to a ••• icon button when omitted.',
        ],
        [
            'name' => 'default',
            'description' => 'Menu items, labels, separators, and submenus inside dropdown/submenu, or text content inside item/label.',
        ],
        [
            'name' => 'icon',
            'description' => 'Optional leading icon slot on <x-lazy::dropdown.item> (when checked is null) and <x-lazy::dropdown.submenu>, auto-sized to 14×14px.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-dropdown-opened',
            'detail' => '{ id: string }',
            'description' => 'Fired on the root [data-lazy-dropdown] element when the menu opens.',
        ],
        [
            'name' => 'lazy-dropdown-closed',
            'detail' => '{ id: string }',
            'description' => 'Fired on the root [data-lazy-dropdown] element after the menu finishes closing.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyDropdown)',
        'description' => 'Programmatic helper to open, close, or toggle floating dropdown menus by ID.',
        'methods' => [
            [
                'name' => 'get',
                'signature' => '(id: string) => DropdownComponent | null',
                'description' => 'Returns the DropdownComponent instance (.open(), .close(), .toggle(), .on("opened"|"closed", fn)).',
            ],
            [
                'name' => 'open',
                'signature' => '(id: string) => void',
                'description' => 'Shorthand alias that opens the dropdown matching id and closes any other currently open dropdown.',
            ],
            [
                'name' => 'close',
                'signature' => '(id?: string | null) => void',
                'description' => 'Closes the specified dropdown, or the currently active dropdown when id is omitted.',
            ],
            [
                'name' => 'toggle',
                'signature' => '(id: string) => void',
                'description' => 'Toggles the open state of the dropdown matching id.',
            ],
            [
                'name' => 'closeAll',
                'signature' => '() => void',
                'description' => 'Immediately closes any active dropdown without animation.',
            ],
        ],
        'example' => <<<'JS'
const dropdown = LazyDropdown.get('workspace-menu');

if (dropdown) {
    dropdown.on('opened', ({ id }) => console.log('Menu opened:', id));
    dropdown.on('closed', ({ id }) => console.log('Menu closed:', id));
    dropdown.toggle();
}

// Close all active dropdowns
LazyDropdown.closeAll();
JS,
    ],
    'notes' => [
        [
            'title' => 'Full Keyboard Navigation',
            'body' => 'Press ArrowDown or ArrowUp on the trigger to open and focus the first item. Inside the menu, use ArrowUp/ArrowDown, Home/End, ArrowRight to open a submenu, ArrowLeft or Escape to step back/close and restore trigger focus, and Tab to close immediately.',
        ],
        [
            'title' => 'Viewport-Aware Positioning & Submenus',
            'body' => 'Panels and nested submenus stay clamped inside the viewport, auto-flip when space runs short, and reposition dynamically on window scroll or resize.',
        ],
        [
            'title' => 'Data-Driven :items Schema',
            'body' => 'Pass arrays or JSON strings to :items for dynamic menus. Use "---" (or ["separator" => true]) for dividers, ["heading" => "..."] for labels, and ["children" => [...]] for nested submenus.',
        ],
        [
            'title' => 'Single Active Menu & wire:navigate',
            'body' => 'Only one dropdown remains open at a time, and any active menu closes automatically on livewire:navigating.',
        ],
    ],
];
