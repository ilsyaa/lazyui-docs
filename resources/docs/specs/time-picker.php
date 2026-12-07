<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::time-picker>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Hidden input name for form submission (always submitted in 24-hour HH:mm or HH:mm:ss format). Also used for old() and $errors resolution.',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique root element ID used by window.LazyTimePicker. Auto-generated with a lazy-timepicker- prefix when omitted.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Label displayed above the time picker trigger.',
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
                'description' => 'Helper text displayed below the trigger when no error is active.',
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
                'default' => "'Select time...'",
                'description' => 'Placeholder text shown on the trigger when no time is selected.',
            ],
            [
                'name' => 'value',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Initial 24-hour time string (HH:mm or HH:mm:ss). Falls back to old($name) when omitted.',
            ],
            [
                'name' => 'format',
                'type' => "'24h'|'12h'",
                'default' => "'24h'",
                'description' => 'Display format for the trigger readout and hour column (24-hour or 12-hour with an AM/PM column).',
            ],
            [
                'name' => 'seconds',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds a seconds column and includes seconds in both display and submitted values (HH:mm:ss).',
            ],
            [
                'name' => 'step',
                'type' => 'int',
                'default' => '1',
                'description' => 'Minute interval (clamped between 1 and 60) used to generate the minute column and snap the "Now" shortcut.',
            ],
            [
                'name' => 'min',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Minimum allowed 24-hour time bound (HH:mm or HH:mm:ss). Out-of-range options and presets are disabled.',
            ],
            [
                'name' => 'max',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Maximum allowed 24-hour time bound (HH:mm or HH:mm:ss). Out-of-range options and presets are disabled.',
            ],
            [
                'name' => 'presets',
                'type' => 'bool|array',
                'default' => 'false',
                'description' => 'Shows a quick preset bar at the top of the panel: true for default presets (08:00, 09:00, 12:00, 15:00, 17:00), or a custom array of time strings or { label, value } objects.',
            ],
            [
                'name' => 'size',
                'type' => "'xs'|'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Trigger height, padding, and icon scale aligned with <x-lazy::input>, <x-lazy::select>, and <x-lazy::button>.',
            ],
            [
                'name' => 'variant',
                'type' => "'outline'|'filled'",
                'default' => "'outline'",
                'description' => 'Visual surface style of the trigger button.',
            ],
            [
                'name' => 'clearable',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows a clear (×) button on the trigger and a Reset button in the panel footer when a value is selected.',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error styling and sets aria-invalid="true" on the trigger.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables the trigger, panel interaction, and hidden input.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Marks the hidden input as required and displays a required asterisk (*) beside the label.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'labelTrailing',
            'description' => 'Trailing content aligned to the right side of the label row.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-timepicker-change',
            'detail' => "{ value: string|null, formatted: string|null, format: '24h'|'12h' }",
            'description' => 'Dispatched on the root [data-lazy-timepicker] element whenever the selected time changes via column click, preset, Now, clear, or LazyTimePicker.setValue().',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyTimePicker)',
        'description' => 'Programmatic helpers exposed on window.LazyTimePicker targeting a time picker instance by its element ID.',
        'methods' => [
            [
                'name' => 'LazyTimePicker.open',
                'signature' => '(id: string): void',
                'description' => 'Opens the floating time picker panel for the given ID.',
            ],
            [
                'name' => 'LazyTimePicker.close',
                'signature' => '(id?: string|null): void',
                'description' => 'Closes the specified time picker panel, or the currently active panel if id is omitted.',
            ],
            [
                'name' => 'LazyTimePicker.closeAll',
                'signature' => '(): void',
                'description' => 'Immediately closes any open time picker panel (also called automatically on livewire:navigating).',
            ],
            [
                'name' => 'LazyTimePicker.getValue',
                'signature' => '(id: string): string|null',
                'description' => 'Returns the current 24-hour ISO time string (HH:mm or HH:mm:ss), or null when empty.',
            ],
            [
                'name' => 'LazyTimePicker.setValue',
                'signature' => '(id: string, value: string): void',
                'description' => 'Validates the time string against min/max bounds, updates the selection and hidden input, and dispatches lazy-timepicker-change.',
            ],
            [
                'name' => 'LazyTimePicker.clear',
                'signature' => '(id: string): void',
                'description' => 'Clears the current selection (unless disabled), syncs the hidden input, and dispatches lazy-timepicker-change.',
            ],
        ],
        'example' => <<<'JS'
LazyTimePicker.open('start-time');
LazyTimePicker.setValue('start-time', '09:30');
const value = LazyTimePicker.getValue('start-time'); // "09:30"
LazyTimePicker.clear('start-time');

document.getElementById('start-time')?.addEventListener('lazy-timepicker-change', (event) => {
    console.log(event.detail); // { value, formatted, format }
});
JS,
    ],
    'notes' => [
        [
            'title' => 'Normalized 24-Hour Form Value',
            'body' => 'Regardless of whether format is 24h or 12h, the hidden input always submits a normalized 24-hour value (HH:mm, or HH:mm:ss when seconds is enabled) and dispatches bubbling input and change events.',
        ],
        [
            'title' => 'Bounds Enforcement & Minute Stepping',
            'body' => 'Setting min and/or max disables out-of-range hours, minutes, seconds, AM/PM periods, and presets automatically. If an hour is picked whose current minute falls outside bounds, the first valid stepped minute in that hour is selected automatically.',
        ],
        [
            'title' => 'Quick Presets & Now Shortcut',
            'body' => 'The panel footer includes a Now shortcut snapped to the configured step interval. Enable presets="true" for default business-hour buttons or pass a custom array of strings or { label, value } objects.',
        ],
        [
            'title' => 'Keyboard Controls & Viewport Positioning',
            'body' => 'Open the panel from the trigger with Enter, Space, or ArrowDown, and close with Escape or Tab. The floating dialog automatically flips above the trigger when bottom space is tight and closes on livewire:navigating.',
        ],
    ],
];
