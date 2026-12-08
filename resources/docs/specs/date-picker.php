<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/date-picker/index.blade.php' => 'Main <x-lazy::date-picker> combobox trigger, mode-aware hidden inputs, SSR display formatting, and floating calendar container.',
        'resources/js/lazy/components/date-picker.js' => 'Zero-dependency calendar engine with single/range/multiple selection, month/year switcher, presets, time picker, Intl formatting, and window.LazyDatePicker API.',
        'resources/css/lazy/components/date-picker.css' => 'Calendar grid, range highlight bands, preset sidebar, time selector, and floating surface styles.',
    ],
    'props' => [
        '<x-lazy::date-picker>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Base form field name: submits name in single mode, name[start] and name[end] in range mode, and name[] in multiple mode.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique ID assigned to the combobox trigger (used by window.LazyDatePicker). Generated automatically when omitted.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Field label displayed above the trigger.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text on the right side of the label row (also supported as a named slot).'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the trigger when no validation error is present.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message. Automatically falls back to $errors->first($name).'],
            ['name' => 'placeholder', 'type' => '?string', 'default' => 'null', 'description' => "Custom placeholder text. Defaults automatically by mode: 'Select date...', 'Select date range...', or 'Select dates...'."],
            ['name' => 'mode', 'type' => "'single'|'range'|'multiple'", 'default' => "'single'", 'description' => 'Calendar selection behavior: single date, start/end date range, or multiple discrete dates.'],
            ['name' => 'value', 'type' => 'string|array|null', 'default' => 'null', 'description' => "Initial ISO value: 'YYYY-MM-DD' (or 'YYYY-MM-DD HH:mm' with time), ['start' => ..., 'end' => ...] for range, or an array of ISO dates for multiple. Falls back to old()."],
            ['name' => 'min', 'type' => '?string', 'default' => 'null', 'description' => 'Earliest selectable ISO date (YYYY-MM-DD). Earlier days are disabled in the calendar.'],
            ['name' => 'max', 'type' => '?string', 'default' => 'null', 'description' => 'Latest selectable ISO date (YYYY-MM-DD). Later days are disabled in the calendar.'],
            ['name' => 'disabledDates', 'type' => 'array', 'default' => '[]', 'description' => 'Array of specific ISO dates (YYYY-MM-DD) that cannot be selected.'],
            ['name' => 'disableWeekends', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables all Saturdays and Sundays in the calendar view.'],
            ['name' => 'presets', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays a quick-select presets sidebar alongside the calendar panel.'],
            ['name' => 'locale', 'type' => 'string', 'default' => "'en-US'", 'description' => 'BCP 47 locale passed to Intl.DateTimeFormat for localized month and weekday names.'],
            ['name' => 'time', 'type' => 'bool', 'default' => 'false', 'description' => 'Enables hour and minute selection in single mode, outputting YYYY-MM-DD HH:mm.'],
            ['name' => 'timeFormat', 'type' => "'24h'|'12h'", 'default' => "'24h'", 'description' => 'Clock display format when time is enabled (24-hour or 12-hour AM/PM).'],
            ['name' => 'timeStep', 'type' => 'int', 'default' => '1', 'description' => 'Minute step interval (clamped between 1 and 60, for example 1, 5, 15, or 30) when time is enabled.'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Trigger height aligned with LazyUI input and button sizes.'],
            ['name' => 'variant', 'type' => "'outline'|'filled'", 'default' => "'outline'", 'description' => 'Visual surface style of the trigger control.'],
            ['name' => 'clearable', 'type' => 'bool', 'default' => 'false', 'description' => 'Shows an inline clear button on the trigger when a date value is selected.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces invalid border styling and aria-invalid="true" without an error string.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables calendar interaction and hides the clear button.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the field as required with a red asterisk on the label.'],
        ],
    ],
    'slots' => [
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right side of the label row (overrides the labelTrailing prop).'],
    ],
    'events' => [
        [
            'name' => 'lazy-datepicker-change',
            'detail' => '{ mode: string, value: ?string | { start: ?string, end: ?string } | string[] }',
            'description' => 'Dispatched on the root [data-lazy-datepicker] element whenever the selected date(s), range, or time changes or is cleared.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyDatePicker)',
        'description' => 'Resolve the date picker instance with LazyDatePicker.get(id) to open/close the calendar popover, read/set values, clear selection, and listen to change events via .on().',
        'methods' => [
            ['name' => 'LazyDatePicker.get', 'signature' => '(id): DatePickerComponent|null', 'description' => 'Returns the date picker instance for the given trigger or root element ID.'],
            ['name' => 'LazyDatePicker.closeAll', 'signature' => '(): void', 'description' => 'Immediately closes any open calendar popover (automatically called on navigation).'],
            ['name' => 'picker.open', 'signature' => '(): void', 'description' => 'Opens the floating calendar popover.'],
            ['name' => 'picker.close', 'signature' => '(): void', 'description' => 'Closes the calendar popover.'],
            ['name' => 'picker.toggle', 'signature' => '(): void', 'description' => 'Toggles the calendar popover open or closed.'],
            ['name' => 'picker.getValue', 'signature' => '(): ?string|{ start, end }|string[]', 'description' => 'Returns the current ISO value matching the picker mode (string, { start, end }, or string[]).'],
            ['name' => 'picker.setValue', 'signature' => '(value: string|object|array): void', 'description' => 'Sets the date value(s), re-anchors the calendar month, syncs hidden inputs, and emits change.'],
            ['name' => 'picker.clear', 'signature' => '(): void', 'description' => 'Clears all selected dates and time, updates hidden inputs, and dispatches change.'],
            ['name' => 'picker.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ mode, value }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const picker = LazyDatePicker.get('event_date');

if (picker) {
    picker.on('change', ({ mode, value }) => {
        console.log('Date changed:', mode, value);
    });

    picker.setValue('2026-08-17');
    console.log('Selected:', picker.getValue());
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Mode-Aware Hidden Input Submission',
            'body' => 'Single mode renders one hidden input named name (forwarding extra attributes such as wire:model in single mode), range mode renders name[start] and name[end], and multiple mode renders repeated name[] inputs with bubbling change events.',
        ],
        [
            'title' => 'Date & Time Formatting',
            'body' => 'Setting time enables inline hour and minute pickers controlled by timeFormat (24h or 12h) and timeStep (1 to 60 minutes). Hidden form values always stay in canonical 24-hour ISO format (YYYY-MM-DD HH:mm) for straightforward Laravel validation.',
        ],
        [
            'title' => 'Constraints & Intl Localization',
            'body' => 'Combine min, max, disabledDates, and disableWeekends to block invalid days in the grid. Pass any BCP 47 tag to locale (such as en-US or id-ID) to localize month headers, weekday labels, and trigger display text via Intl.DateTimeFormat.',
        ],
        [
            'title' => 'Keyboard Controls & Navigation Safety',
            'body' => 'Open from the focused trigger with Enter, Space, or ArrowDown; close with Escape (restoring trigger focus) or Tab. Open popovers close automatically on Livewire navigation.',
        ],
    ],
];
