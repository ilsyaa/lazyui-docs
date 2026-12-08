<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::slider>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Hidden input name for form submission (name in single mode, or name[min] and name[max] in range mode). Also used for old() and $errors lookup.',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique root element ID used for window.LazySlider methods. Auto-generated with a lazy-slider- prefix when omitted.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Label displayed above the slider track and used for ARIA thumb labels.',
            ],
            [
                'name' => 'hint',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Helper text displayed below the slider when no error is active.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit validation error message. Falls back to $errors->first($name) when omitted.',
            ],
            [
                'name' => 'min',
                'type' => 'int|float',
                'default' => '0',
                'description' => 'Minimum numeric bound of the slider.',
            ],
            [
                'name' => 'max',
                'type' => 'int|float',
                'default' => '100',
                'description' => 'Maximum numeric bound of the slider.',
            ],
            [
                'name' => 'step',
                'type' => 'int|float',
                'default' => '1',
                'description' => 'Increment used to snap pointer dragging and keyboard adjustments (supports decimal steps such as 0.05).',
            ],
            [
                'name' => 'value',
                'type' => 'int|float|array|null',
                'default' => 'null',
                'description' => 'Initial value: a single number, or [min, max] / ["min" => ..., "max" => ...] when range is true. Defaults to 50% (single) or 25%–75% (range).',
            ],
            [
                'name' => 'range',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Enables dual-thumb range mode with independent min and max handles.',
            ],
            [
                'name' => 'showValue',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Displays the live formatted value readout on the right side of the header row.',
            ],
            [
                'name' => 'prefix',
                'type' => 'string',
                'default' => "''",
                'description' => 'Prefix prepended to the readout, drag tooltips, and auto-generated marks (for example, "$").',
            ],
            [
                'name' => 'suffix',
                'type' => 'string',
                'default' => "''",
                'description' => 'Suffix appended to the readout, drag tooltips, and auto-generated marks (for example, "%" or " GB").',
            ],
            [
                'name' => 'tooltip',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows a floating formatted value tooltip above each thumb during hover, drag, or focus.',
            ],
            [
                'name' => 'marks',
                'type' => 'bool|array',
                'default' => 'false',
                'description' => 'Renders scale labels below the track: true for 5 evenly spaced marks, a list of numbers, a value => label map, or [["value" => ..., "label" => ...]].',
            ],
            [
                'name' => 'size',
                'type' => "'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Track thickness and thumb diameter.',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error styling on the slider root.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables pointer/keyboard interaction and hidden input submission.',
            ],
        ],
    ],
    'slots' => [],
    'events' => [
        [
            'name' => 'lazy-slider-change',
            'detail' => '{ value: number|{ min: number, max: number }, min: number, max: number, range: boolean }',
            'description' => 'Dispatched on the root [data-lazy-slider] element whenever the value changes via pointer drag, keyboard input, slider.setValue(), or slider.reset().',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazySlider)',
        'description' => 'Resolve the slider instance with LazySlider.get(id) to read/set values, reset to defaults, and subscribe to change events via .on().',
        'methods' => [
            ['name' => 'LazySlider.get', 'signature' => '(id): SliderComponent|null', 'description' => 'Returns the slider instance for the given element ID.'],
            ['name' => 'slider.getValue', 'signature' => '(): number|{ min, max }|null', 'description' => 'Returns the current numeric value in single mode, or { min, max } in range mode.'],
            ['name' => 'slider.setValue', 'signature' => '(value: number|[number, number]|{ min, max }): void', 'description' => 'Snaps value(s) to step and bounds, updates UI and hidden inputs, and dispatches change.'],
            ['name' => 'slider.reset', 'signature' => '(): void', 'description' => 'Restores the slider to its initial rendered value(s) and dispatches change.'],
            ['name' => 'slider.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ value, min, max, range }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const volume = LazySlider.get('volume-slider');

if (volume) {
    volume.on('change', ({ value, range }) => {
        console.log('Volume:', value, 'Range mode:', range);
    });

    volume.setValue(75);
    console.log('Current:', volume.getValue());
    // volume.reset();
}

// Range slider
const price = LazySlider.get('price-range');
price?.setValue([200, 800]);
JS,
    ],
    'notes' => [
        [
            'title' => 'Form Submission & Range Payload',
            'body' => 'Single sliders render a hidden input named {name}. Range sliders render two hidden inputs named {name}[min] and {name}[max] and automatically dispatch bubbling input and change events on update.',
        ],
        [
            'title' => 'Pointer Capture & Non-Crossing Thumbs',
            'body' => 'Dragging uses Pointer Events with setPointerCapture for smooth mouse and touch tracking even outside the rail. Clicking anywhere on the track moves the closest thumb, and range thumbs are clamped so min never exceeds max.',
        ],
        [
            'title' => 'Full Keyboard Accessibility',
            'body' => 'Each thumb renders as a focusable button with role="slider" and live aria-valuenow updates. Supports Arrow keys (±1 step), PageUp/PageDown (±10 steps), and Home/End (min/max bounds).',
        ],
        [
            'title' => 'Livewire Navigation & Custom Marks',
            'body' => 'Sliders initialize automatically on DOMContentLoaded and livewire:navigated. Scale marks accept boolean true (5 quartiles), a numeric array, an associative value => label array, or explicit { value, label } pairs.',
        ],
    ],
];
