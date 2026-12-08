<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/popover/index.blade.php' => 'Main <x-lazy::popover> trigger wrapper and floating dialog panel template.',
        'resources/js/lazy/components/popover.js' => 'window.LazyPopover API, 8-direction positioning, arrow alignment, click/hover triggers, and wire:navigate cleanup.',
        'resources/css/lazy/components/popover.css' => 'Floating panel elevation and rotated pointer arrow border styles.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::popover>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Unique root ID targeted by window.LazyPopover and data-lazy-popover-close="id". Auto-generated if omitted.',
            ],
            [
                'name' => 'title',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional header title displayed at the top of the popover panel.',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional helper description rendered beneath the header title.',
            ],
            [
                'name' => 'position',
                'type' => "'bottom'|'bottom-start'|'bottom-end'|'top'|'top-start'|'top-end'|'left'|'right'",
                'default' => "'bottom'",
                'description' => 'Preferred placement direction relative to the trigger; automatically flips when near viewport edges.',
            ],
            [
                'name' => 'width',
                'type' => 'string',
                'default' => "'w-72'",
                'description' => 'Tailwind width class applied to the floating panel (e.g., w-64, w-72, w-80, w-96).',
            ],
            [
                'name' => 'on',
                'type' => "'click'|'hover'",
                'default' => "'click'",
                'description' => 'Interaction trigger mode that opens the popover.',
            ],
            [
                'name' => 'hover',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Boolean shorthand equivalent to setting on="hover".',
            ],
            [
                'name' => 'offset',
                'type' => 'int',
                'default' => '8',
                'description' => 'Gap in pixels between the trigger element and the popover panel.',
            ],
            [
                'name' => 'arrow',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Renders a directional pointer arrow aligned to the center of the trigger.',
            ],
            [
                'name' => 'closeButton',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays a close (×) button in the popover header.',
            ],
            [
                'name' => 'closeOutside',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the popover when clicking outside both the trigger and panel.',
            ],
            [
                'name' => 'closeOnEscape',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Closes the popover and restores trigger focus when pressing Escape.',
            ],
            [
                'name' => 'bare',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Removes default header, scrollable body padding, and footer wrappers for fully custom layouts.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'trigger',
            'description' => 'Trigger element wrapper (data-lazy-popover-trigger) that opens or toggles the popover.',
        ],
        [
            'name' => 'default',
            'description' => 'Interactive popover body content (auto-wrapped in data-lazy-scroll up to 75dvh unless bare is true).',
        ],
        [
            'name' => 'footer',
            'description' => 'Optional fixed footer section at the bottom of the popover (ignored when bare is true).',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-popover-opened',
            'detail' => '{ id: string }',
            'description' => 'Fired on the root [data-lazy-popover] element when the popover opens.',
        ],
        [
            'name' => 'lazy-popover-closed',
            'detail' => '{ id: string }',
            'description' => 'Fired on the root [data-lazy-popover] element after the popover finishes closing.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyPopover)',
        'description' => 'Programmatic controller to open, close, or toggle popovers by ID.',
        'methods' => [
            [
                'name' => 'get',
                'signature' => '(id: string) => PopoverComponent | null',
                'description' => 'Returns the PopoverComponent instance (.open(), .close(), .toggle(), .on("opened"|"closed", fn)).',
            ],
            [
                'name' => 'open',
                'signature' => '(id: string) => void',
                'description' => 'Shorthand alias that opens the target popover and closes any other currently active popover.',
            ],
            [
                'name' => 'close',
                'signature' => '(id?: string | null) => void',
                'description' => 'Closes the specified popover, or the currently active popover when id is omitted.',
            ],
            [
                'name' => 'toggle',
                'signature' => '(id: string) => void',
                'description' => 'Toggles the open state of the popover matching id.',
            ],
            [
                'name' => 'closeAll',
                'signature' => '() => void',
                'description' => 'Immediately closes any active popover without animation.',
            ],
        ],
        'example' => <<<'JS'
const popover = LazyPopover.get('filter-popover');

if (popover) {
    popover.on('opened', ({ id }) => console.log('Popover opened:', id));
    popover.on('closed', ({ id }) => console.log('Popover closed:', id));
    popover.open();
}

// Close all active popovers
LazyPopover.closeAll();
JS,
    ],
    'notes' => [
        [
            'title' => 'Hover Intent Delays',
            'body' => 'When hover (or on="hover") is enabled, the popover opens after 90ms and waits 140ms before closing so users can move their pointer smoothly from the trigger into the panel. Clicking the trigger also opens it immediately.',
        ],
        [
            'title' => 'Close Trigger Attribute',
            'body' => 'Add data-lazy-popover-close to any button inside a popover to dismiss it, or pass data-lazy-popover-close="popover-id" to close a specific popover from anywhere.',
        ],
        [
            'title' => 'Viewport Flipping & Arrow Alignment',
            'body' => 'Panels and optional arrows dynamically recalculate coordinates on scroll and resize so the pointer stays aligned to the trigger even when clamped near screen edges.',
        ],
        [
            'title' => 'Single Active Popover & wire:navigate',
            'body' => 'Opening a popover closes any previously active popover, and livewire:navigating automatically closes all popovers cleanly.',
        ],
    ],
];
