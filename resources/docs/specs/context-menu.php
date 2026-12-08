<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/context-menu/index.blade.php' => 'Root context menu wrapper supporting inline trigger slot or remote multi-target binding via data-lazy-context-menu.',
        'resources/views/lazy-components/context-menu/item.blade.php' => 'Menu action item with icons, shortcut keycaps, checkmarks, links, and danger styling.',
        'resources/views/lazy-components/context-menu/submenu.blade.php' => 'Nested submenu trigger and floating panel that automatically flips left near viewport edges.',
        'resources/views/lazy-components/context-menu/items.blade.php' => 'Recursive array/JSON menu item renderer.',
        'resources/js/lazy/components/context-menu.js' => 'Pointer-clamped positioning, mobile long-press fallback, keyboard navigation, and window.LazyContextMenu API.',
    ],
    'props' => [
        '<x-lazy::context-menu>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique ID used with data-lazy-context-menu="id" and window.LazyContextMenu.'],
            ['name' => 'width', 'type' => 'string', 'default' => "'w-52'", 'description' => 'Tailwind width class for the floating menu panel.'],
            ['name' => 'maxHeight', 'type' => 'string', 'default' => "'max-h-[calc(100vh-2rem)]'", 'description' => 'Maximum height class with automatic scrolling, or "none".'],
            ['name' => 'items', 'type' => 'array|string', 'default' => '[]', 'description' => 'Optional structured array/JSON of menu items, separators, labels, and nested submenus.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Prevents the context menu from opening.'],
        ],
        '<x-lazy::context-menu.item>' => [
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => 'Visual style: default or danger.'],
            ['name' => 'kbd / shortcut', 'type' => 'string|null', 'default' => 'null', 'description' => 'Keyboard shortcut hint badge aligned to the right.'],
            ['name' => 'description', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional secondary helper text below the item label.'],
            ['name' => 'checked', 'type' => 'bool|null', 'default' => 'null', 'description' => 'Renders a checkbox checkmark indicator when boolean is passed.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the item as an anchor link instead of a button.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is set.'],
            ['name' => 'keepOpen', 'type' => 'bool', 'default' => 'false', 'description' => 'Keeps the menu open after clicking the item.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables interaction and dims the item.'],
        ],
        '<x-lazy::context-menu.submenu>' => [
            ['name' => 'label', 'type' => 'string', 'default' => 'required', 'description' => 'Trigger label for the nested submenu.'],
            ['name' => 'width', 'type' => 'string', 'default' => "'w-44'", 'description' => 'Tailwind width class for the nested panel.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables opening the submenu.'],
        ],
    ],
    'slots' => [
        ['name' => 'trigger', 'description' => 'Optional wrapped target area that opens the menu on right-click, mobile long-press (~480ms), or Shift+F10.'],
        ['name' => 'default / menu', 'description' => 'Menu contents (<x-lazy::context-menu.item>, .label, .separator, .submenu).'],
        ['name' => 'icon (item / submenu)', 'description' => 'Optional SVG icon rendered on the left side of the item.'],
    ],
    'events' => [
        ['name' => 'lazy-context-menu-open', 'detail' => '{ id, target, payload }', 'description' => 'Dispatched when the context menu opens.'],
        ['name' => 'lazy-context-menu-select', 'detail' => '{ id, item, label, target, payload }', 'description' => 'Dispatched when a menu item is clicked.'],
        ['name' => 'lazy-context-menu-close', 'detail' => '{ id }', 'description' => 'Dispatched when the context menu closes.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyContextMenu)',
        'description' => 'Open, close, or inspect the active trigger target and payload for any context menu.',
        'methods' => [
            ['name' => 'open', 'signature' => '(id, x, y, targetEl?, payload?)', 'description' => 'Programmatically opens the menu at viewport coordinates (x, y).'],
            ['name' => 'close', 'signature' => '(id)', 'description' => 'Closes a specific open context menu.'],
            ['name' => 'closeAll', 'signature' => '()', 'description' => 'Closes any currently open context menu.'],
            ['name' => 'getContext', 'signature' => '(id)', 'description' => 'Returns { target, payload } for the element that triggered the menu.'],
        ],
        'example' => <<<'JS'
// Listen for menu selections on a shared row menu
document.getElementById('file-ctx').addEventListener('lazy-context-menu-select', (e) => {
    const { label, payload } = e.detail;
    console.log(`Action "${label}" on`, payload);
});

// Programmatically open near a button (e.g. mobile fallback)
const rect = buttonEl.getBoundingClientRect();
LazyContextMenu.open('file-ctx', rect.left, rect.bottom, buttonEl, { id: 42 });
JS,
    ],
    'notes' => [
        [
            'title' => 'Mobile Long-Press & Multi-Target Binding',
            'body' => 'Includes a built-in 480ms touch long-press fallback (cancelled automatically when scrolling) for iOS and Android. Bind a single <x-lazy::context-menu id="row-menu"> to any number of rows or cards using data-lazy-context-menu="row-menu" and data-context-payload.',
        ],
    ],
];
