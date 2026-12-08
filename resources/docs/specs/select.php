<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::select>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Field name for form submission (automatically appends [] when multiple is true). Also used for old() and $errors resolution.',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique trigger/select ID. Auto-generated with a lazy-select- prefix when omitted.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Label displayed above the select trigger.',
            ],
            [
                'name' => 'labelTrailing',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional trailing text or slot content aligned to the right side of the label row.',
            ],
            [
                'name' => 'hint',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Helper text displayed below the select when no error is active.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit validation error message. Falls back to $errors->first($name) when omitted.',
            ],
            [
                'name' => 'placeholder',
                'type' => 'string',
                'default' => "'Select an option...'",
                'description' => 'Placeholder text shown when no option is selected.',
            ],
            [
                'name' => 'options',
                'type' => 'iterable',
                'default' => '[]',
                'description' => 'Options dataset: simple list, key-label associative array, or list of arrays/objects with value, label, description, icon, image, and disabled keys.',
            ],
            [
                'name' => 'value',
                'type' => 'string|array|null',
                'default' => 'null',
                'description' => 'Initial selected value(s). Accepts scalar IDs, arrays of IDs for multiple mode, or labeled arrays (["value" => ..., "label" => ...]) for SSR with remote src.',
            ],
            [
                'name' => 'size',
                'type' => "'xs'|'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Trigger height, padding, and typography size aligned with <x-lazy::input> and <x-lazy::button>.',
            ],
            [
                'name' => 'variant',
                'type' => "'outline'|'filled'",
                'default' => "'outline'",
                'description' => 'Visual surface style of the select control.',
            ],
            [
                'name' => 'native',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Renders a styled native HTML <select> element instead of the custom floating listbox.',
            ],
            [
                'name' => 'searchable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Shows a search input inside the dropdown panel. Automatically enabled whenever src is provided.',
            ],
            [
                'name' => 'searchPlaceholder',
                'type' => 'string',
                'default' => "'Search...'",
                'description' => 'Placeholder text for the dropdown search input.',
            ],
            [
                'name' => 'multiple',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Enables multi-selection rendered as removable chips and submits an array of hidden inputs.',
            ],
            [
                'name' => 'maxTags',
                'type' => 'int',
                'default' => '3',
                'description' => 'Maximum number of selected chips displayed in the trigger before collapsing remaining items into a "+N more" badge.',
            ],
            [
                'name' => 'clearable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays a clear (×) button inside the trigger whenever at least one option is selected.',
            ],
            [
                'name' => 'src',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'JSON endpoint URL for debounced (250ms) remote search via GET ?q=... returning an array or { data: [...] }.',
            ],
            [
                'name' => 'maxRender',
                'type' => 'int',
                'default' => '100',
                'description' => 'Maximum number of option DOM nodes rendered at once when using large :options datasets.',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error styling and sets aria-invalid="true".',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables user interaction and form submission.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays a required asterisk (*) beside the label and sets required on native selects.',
            ],
        ],
        '<x-lazy::select.option>' => [
            [
                'name' => 'value',
                'type' => 'string',
                'default' => 'required',
                'description' => 'Unique option value submitted when selected.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Display label for the option. Falls back to the default slot text when omitted.',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Secondary helper line rendered beneath the option label and included in search filtering.',
            ],
            [
                'name' => 'image',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Image or SVG URL rendered as a leading thumbnail inside the option and selected trigger/chip.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Prevents selecting or keyboard-highlighting this option.',
            ],
            [
                'name' => 'selected',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Marks this slot option as initially selected during hydration.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Custom <x-lazy::select.option> children (or native <option> elements when native is true) inside <x-lazy::select>, or the label text inside <x-lazy::select.option>.',
        ],
        [
            'name' => 'labelTrailing',
            'description' => 'Trailing content aligned to the right side of the <x-lazy::select> label row.',
        ],
        [
            'name' => 'icon',
            'description' => 'Inline SVG icon rendered inside <x-lazy::select.option> when the image prop is not set.',
        ],
        [
            'name' => 'trailing',
            'description' => 'Trailing metadata or badge displayed on the right side of <x-lazy::select.option> before the checkmark.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-select-change',
            'detail' => '{ value: string|string[]|null, items: Array<{ value, label, description, icon, image }> }',
            'description' => 'Dispatched on the root [data-lazy-select] element whenever the selection changes via click, chip removal, clear, or select.setValue().',
        ],
        [
            'name' => 'lazy-select-search',
            'detail' => '{ query: string }',
            'description' => 'Dispatched on the root [data-lazy-select] element whenever the search query changes or options are filtered.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazySelect)',
        'description' => 'Resolve the select instance with LazySelect.get(id) to open/close panels, read or update selections, replace options, and subscribe to events via .on().',
        'methods' => [
            ['name' => 'LazySelect.get', 'signature' => '(id): SelectComponent|null', 'description' => 'Returns the select instance for the given trigger or root element ID.'],
            ['name' => 'LazySelect.closeAll', 'signature' => '(): void', 'description' => 'Immediately closes any open select panel (also called automatically on livewire:navigating).'],
            ['name' => 'select.open', 'signature' => '(): void', 'description' => 'Opens the dropdown panel.'],
            ['name' => 'select.close', 'signature' => '(): void', 'description' => 'Closes the dropdown panel.'],
            ['name' => 'select.toggle', 'signature' => '(): void', 'description' => 'Toggles the dropdown panel open or closed.'],
            ['name' => 'select.getValue', 'signature' => '(): string|string[]|null', 'description' => 'Returns the current value string, an array of values in multiple mode, or null when empty.'],
            ['name' => 'select.setValue', 'signature' => '(value: string|object|Array): void', 'description' => 'Programmatically replaces the selection, syncs hidden inputs, and dispatches change.'],
            ['name' => 'select.setOptions', 'signature' => '(options: Array): void', 'description' => 'Replaces the in-memory option dataset dynamically and re-renders the panel if currently open.'],
            ['name' => 'select.clear', 'signature' => '(): void', 'description' => 'Clears the current selection and dispatches change.'],
            ['name' => 'select.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change or search events. Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const region = LazySelect.get('region-select');

if (region) {
    region.on('change', ({ value, items }) => {
        console.log('Selected:', value, items);
    });

    region.setOptions([
        { value: 'sin1', label: 'Singapore (sin1)', description: 'Asia Pacific' },
        { value: 'fra1', label: 'Frankfurt (fra1)', description: 'Europe' },
    ]);
    region.setValue('sin1');
    console.log('Current value:', region.getValue());
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Large Datasets & Windowed Rendering',
            'body' => 'Passing :options embeds normalized JSON and defers DOM creation until the panel opens, rendering at most maxRender (default 100) nodes at a time while filtering the full dataset instantaneously in memory.',
        ],
        [
            'title' => 'Async Remote Search (src)',
            'body' => 'Providing src enables the search box automatically and fetches GET {src}?q={query} with a 250ms debounce and AbortController cancellation. Endpoints may return a flat JSON array or { "data": [...] } with value/id, label/name, description, icon, image, and disabled fields.',
        ],
        [
            'title' => 'SSR Hydration & Remote Edit Forms',
            'body' => 'Blade immediately renders selected labels, chips, and hidden inputs during SSR while falling back to old($name) and $errors->first($name). For edit forms using src, pass labeled arrays such as ["value" => $id, "label" => $name] so the initial selection displays without an extra request.',
        ],
        [
            'title' => 'Keyboard Navigation & Livewire',
            'body' => 'Supports Enter, Space, ArrowUp/ArrowDown, Escape, Tab, and Backspace (removes the last chip in multiple mode). In single mode, wire:model forwards to the hidden input; in multiple mode, sync arrays by listening to lazy-select-change ($event.detail.value).',
        ],
    ],
];
