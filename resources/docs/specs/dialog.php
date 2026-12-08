<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/dialog/index.blade.php' => 'Main native <dialog> modal template with optional header, scrollable body, footer, and bare mode.',
        'resources/views/lazy-components/dialog/header.blade.php' => 'Composable header subcomponent (<x-lazy::dialog.header>) for bare mode layouts.',
        'resources/views/lazy-components/dialog/body.blade.php' => 'Scrollable body subcomponent (<x-lazy::dialog.body>) with data-lazy-scroll for bare mode layouts.',
        'resources/views/lazy-components/dialog/footer.blade.php' => 'Action footer subcomponent (<x-lazy::dialog.footer>) for bare mode layouts.',
        'resources/js/lazy/components/dialog.js' => 'window.LazyDialog API, spring animations, multi-dialog stack levelling, scroll lock, and wire:navigate cleanup.',
        'resources/css/lazy/components/dialog.css' => 'Backdrop variants (dim, blur, none), stacked modal dimming, and native <dialog> reset styles.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::dialog>' => [
            [
                'name' => 'id',
                'type' => 'string',
                'default' => '(required)',
                'description' => 'Unique <dialog> ID targeted by data-lazy-dialog-open triggers, window.LazyDialog, and Livewire events.',
            ],
            [
                'name' => 'title',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional header heading text (wired to aria-labelledby).',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional subtitle displayed beneath the header title.',
            ],
            [
                'name' => 'size',
                'type' => "'xs'|'sm'|'md'|'lg'|'xl'|'full'",
                'default' => "'md'",
                'description' => 'Maximum dialog width: xs (max-w-sm), sm (max-w-md), md (max-w-lg), lg (max-w-2xl), xl (max-w-4xl), or full (full viewport minus margin).',
            ],
            [
                'name' => 'position',
                'type' => "'center'|'top'",
                'default' => "'center'",
                'description' => 'Vertical alignment inside the viewport (centered or anchored near the top edge).',
            ],
            [
                'name' => 'backdrop',
                'type' => "'dim'|'blur'|'none'",
                'default' => "'dim'",
                'description' => 'Native ::backdrop styling mode behind the modal.',
            ],
            [
                'name' => 'bare',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Removes default header, scrollable body padding, and footer wrappers so you can compose split or custom layouts.',
            ],
            [
                'name' => 'closeButton',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Renders the close (×) button inside the header, or floating in the top-right corner when no header is present.',
            ],
            [
                'name' => 'closeOutside',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the topmost dialog when clicking directly on its backdrop.',
            ],
            [
                'name' => 'closeOnEscape',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the topmost dialog when pressing the Escape key.',
            ],
            [
                'name' => 'lockScroll',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Locks background page scrolling via LazyUI.scrollLock while the dialog is open.',
            ],
        ],
        '<x-lazy::dialog.header>' => [
            [
                'name' => 'title',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Header title text for bare-mode custom layouts.',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Header subtitle text for bare-mode custom layouts.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Main modal body content, automatically wrapped in a data-lazy-scroll container unless bare is true.',
        ],
        [
            'name' => 'icon',
            'description' => 'Optional icon rendered beside the title in <x-lazy::dialog> or <x-lazy::dialog.header> (auto-sized to 16×16px inside a 36×36px badge).',
        ],
        [
            'name' => 'header',
            'description' => 'Replaces the default icon, title, and description block with custom header markup.',
        ],
        [
            'name' => 'footer',
            'description' => 'Pinned bottom action area outside the scrollable body (ignored when bare is true).',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-dialog-opened',
            'detail' => '{ id: string }',
            'description' => 'Dispatched on the <dialog> element after the spring open animation completes.',
        ],
        [
            'name' => 'lazy-dialog-closed',
            'detail' => '{ id: string }',
            'description' => 'Dispatched on the <dialog> element after closing finishes and scroll/stack state is restored.',
        ],
        [
            'name' => 'lazy-dialog-open',
            'detail' => 'string | { id: string }',
            'description' => 'Window event listener for Livewire/JS interop ($this->dispatch("lazy-dialog-open", id: "my-dialog")).',
        ],
        [
            'name' => 'lazy-dialog-close',
            'detail' => 'string | { id: string }',
            'description' => 'Window event listener for Livewire/JS interop ($this->dispatch("lazy-dialog-close", id: "my-dialog")).',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyDialog)',
        'description' => 'Centralized manager for opening, closing, toggling, and inspecting stacked native <dialog> modals.',
        'methods' => [
            [
                'name' => 'open',
                'signature' => '(id: string) => void',
                'description' => 'Opens the dialog by id with spring physics, scroll lock, and stack level tracking.',
            ],
            [
                'name' => 'close',
                'signature' => '(id?: string | null, immediate?: boolean) => void',
                'description' => 'Closes the specified dialog, or the topmost open dialog when id is omitted. Pass immediate = true to skip the exit animation.',
            ],
            [
                'name' => 'toggle',
                'signature' => '(id: string) => void',
                'description' => 'Opens the dialog if closed, or closes it if currently open.',
            ],
            [
                'name' => 'closeAll',
                'signature' => '(immediate?: boolean) => void',
                'description' => 'Closes all open dialogs in reverse stack order.',
            ],
            [
                'name' => 'isOpen',
                'signature' => '(id: string) => boolean',
                'description' => 'Returns true if the dialog with the given id is currently open.',
            ],
            [
                'name' => 'active',
                'signature' => '() => string[]',
                'description' => 'Returns the ordered stack of currently open dialog IDs from bottom to top.',
            ],
            [
                'name' => 'list',
                'signature' => '() => Array<{ id, position, backdrop, open, level, element }>',
                'description' => 'Returns metadata and stack level for every [data-lazy-dialog] element in the document.',
            ],
            [
                'name' => 'get',
                'signature' => '(id: string) => DialogComponent | null',
                'description' => 'Resolves and returns the DialogComponent instance (.open(), .close(), .toggle(), .on("opened"|"closed", fn), .element) for the given id.',
            ],
        ],
        'example' => <<<'JS'
const dialog = LazyDialog.get('confirm-archive');

if (dialog) {
    dialog.on('opened', ({ id }) => console.log('Opened:', id));
    dialog.on('closed', ({ id }) => console.log('Closed:', id));
    dialog.open();
}

// Shorthand static aliases are also available:
LazyDialog.close(); // Close the topmost dialog
LazyDialog.closeAll();

// Livewire dispatch interop:
// $this->dispatch('lazy-dialog-open', id: 'confirm-archive');
// $this->dispatch('lazy-dialog-close', id: 'confirm-archive');
JS,
    ],
    'notes' => [
        [
            'title' => 'Multi-Dialog Stack & Backdrop Guard',
            'body' => 'Opening a dialog over another assigns data-level and marks underlying modals with data-stacked-behind. Pressing Escape closes only the topmost modal, and dragging a text selection onto the backdrop will not accidentally dismiss the dialog.',
        ],
        [
            'title' => 'HTML Trigger Attributes',
            'body' => 'Add data-lazy-dialog-open="dialog-id" to any button to open a modal, and data-lazy-dialog-close (or data-lazy-dialog-close="dialog-id") to close the nearest or targeted dialog.',
        ],
        [
            'title' => 'Bare Mode Subcomponents',
            'body' => 'Enable bare to remove default padding wrappers and compose custom split layouts with <x-lazy::dialog.header>, <x-lazy::dialog.body>, and <x-lazy::dialog.footer>.',
        ],
        [
            'title' => 'Floating Scrollbars & wire:navigate',
            'body' => 'Long dialog bodies automatically initialize LazyUI floating scrollbars (data-lazy-scroll) on open, and all open dialogs close immediately on livewire:navigating.',
        ],
    ],
];
