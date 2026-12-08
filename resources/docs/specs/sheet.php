<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/sheet/index.blade.php' => 'Main native <dialog> slide-over sheet template supporting 4 edges, floating/flush variants, and scrollable body.',
        'resources/js/lazy/components/sheet.js' => 'window.LazySheet API, directional spring physics, multi-sheet stack levelling, scroll lock, and wire:navigate cleanup.',
        'resources/css/lazy/components/sheet.css' => 'Backdrop variants (dim, blur, none), stacked sheet dimming, and native <dialog> reset styles.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::sheet>' => [
            [
                'name' => 'id',
                'type' => 'string',
                'default' => '(required)',
                'description' => 'Unique <dialog> ID targeted by data-lazy-sheet-open triggers, window.LazySheet, and Livewire events.',
            ],
            [
                'name' => 'title',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Sheet header title text (wired to aria-labelledby).',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional subtitle displayed beneath the header title.',
            ],
            [
                'name' => 'side',
                'type' => "'right'|'left'|'top'|'bottom'",
                'default' => "'right'",
                'description' => 'Viewport edge from which the sheet slides into view.',
            ],
            [
                'name' => 'size',
                'type' => "'xs'|'sm'|'md'|'lg'|'xl'|'full'",
                'default' => "'sm'",
                'description' => 'Panel width (left/right) or height (top/bottom) with responsive viewport maximums.',
            ],
            [
                'name' => 'variant',
                'type' => "'floating'|'flush'",
                'default' => "'floating'",
                'description' => 'floating adds outer margin and rounded corners on sm+ viewports (when size is not full); flush docks directly against the screen edge.',
            ],
            [
                'name' => 'backdrop',
                'type' => "'dim'|'blur'|'none'",
                'default' => "'dim'",
                'description' => 'Native ::backdrop appearance behind the sheet.',
            ],
            [
                'name' => 'closeButton',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Displays the autofocused close (×) button in the top-right corner of the header.',
            ],
            [
                'name' => 'closeOutside',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the topmost sheet when clicking outside the panel on its backdrop.',
            ],
            [
                'name' => 'closeOnEscape',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the topmost sheet when pressing the Escape key.',
            ],
            [
                'name' => 'lockScroll',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Locks background page scrolling via LazyUI.scrollLock while the sheet is open.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Main sheet body content rendered inside a flex-1 data-lazy-scroll container.',
        ],
        [
            'name' => 'icon',
            'description' => 'Optional leading icon displayed beside the header title (auto-sized to 16×16px inside a 32×32px rounded badge).',
        ],
        [
            'name' => 'header',
            'description' => 'Replaces the default icon, title, and description block with custom header markup.',
        ],
        [
            'name' => 'footer',
            'description' => 'Pinned footer area at the bottom of the sheet for action buttons.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-sheet-opened',
            'detail' => '{ id: string }',
            'description' => 'Dispatched on the <dialog> element after the slide-in animation finishes.',
        ],
        [
            'name' => 'lazy-sheet-closed',
            'detail' => '{ id: string }',
            'description' => 'Dispatched on the <dialog> element after the sheet closes and scroll/stack state is restored.',
        ],
        [
            'name' => 'lazy-sheet-open',
            'detail' => 'string | { id: string }',
            'description' => 'Window event listener for Livewire/JS interop ($this->dispatch("lazy-sheet-open", id: "demo-sheet")).',
        ],
        [
            'name' => 'lazy-sheet-close',
            'detail' => 'string | { id: string }',
            'description' => 'Window event listener for Livewire/JS interop ($this->dispatch("lazy-sheet-close", id: "demo-sheet")).',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazySheet)',
        'description' => 'Centralized manager for opening, closing, toggling, and inspecting stacked slide-over sheets.',
        'methods' => [
            [
                'name' => 'open',
                'signature' => '(id: string) => void',
                'description' => 'Opens the target sheet with directional spring animation, scroll lock, and stack tracking.',
            ],
            [
                'name' => 'close',
                'signature' => '(id?: string | null, immediate?: boolean) => void',
                'description' => 'Closes the specified sheet, or the topmost open sheet when id is omitted. Pass immediate = true to skip the exit animation.',
            ],
            [
                'name' => 'toggle',
                'signature' => '(id: string) => void',
                'description' => 'Opens the sheet if closed, or closes it if currently open.',
            ],
            [
                'name' => 'closeAll',
                'signature' => '(immediate?: boolean) => void',
                'description' => 'Closes all currently open sheets in reverse stack order.',
            ],
            [
                'name' => 'isOpen',
                'signature' => '(id: string) => boolean',
                'description' => 'Returns true if the target sheet is currently open.',
            ],
            [
                'name' => 'active',
                'signature' => '() => string[]',
                'description' => 'Returns the ordered stack of currently open sheet IDs from bottom to top.',
            ],
            [
                'name' => 'list',
                'signature' => '() => Array<{ id, side, backdrop, open, level, element }>',
                'description' => 'Returns metadata and stack level for all [data-lazy-sheet] elements in the document.',
            ],
            [
                'name' => 'get',
                'signature' => '(id: string) => SheetComponent | null',
                'description' => 'Resolves and returns the SheetComponent instance (.open(), .close(), .toggle(), .on("opened"|"closed", fn), .element) for the given id.',
            ],
        ],
        'example' => <<<'JS'
const sheet = LazySheet.get('demo-sheet');

if (sheet) {
    sheet.on('opened', ({ id }) => console.log('Sheet opened:', id));
    sheet.on('closed', ({ id }) => console.log('Sheet closed:', id));
    sheet.open();
}

// Shorthand static aliases are also available:
LazySheet.close(); // Close the topmost sheet
LazySheet.closeAll();

// Livewire dispatch interop:
// $this->dispatch('lazy-sheet-open', id: 'demo-sheet');
// $this->dispatch('lazy-sheet-close', id: 'demo-sheet');
JS,
    ],
    'notes' => [
        [
            'title' => 'HTML Trigger Attributes',
            'body' => 'Use data-lazy-sheet-open="sheet-id" on any trigger button, and data-lazy-sheet-close (or data-lazy-sheet-close="sheet-id") to dismiss the nearest or targeted sheet.',
        ],
        [
            'title' => 'Multi-Sheet Stack Levelling',
            'body' => 'Nested sheets track their open order with data-level and mark background sheets with data-stacked-behind. Pressing Escape or clicking the backdrop dismisses only the topmost sheet.',
        ],
        [
            'title' => 'wire:navigate & Reduced Motion',
            'body' => 'All open sheets close immediately on livewire:navigating to avoid orphaned scroll locks, and slide animations are skipped automatically when prefers-reduced-motion is active.',
        ],
    ],
];
