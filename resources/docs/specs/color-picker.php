<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/color-picker/index.blade.php' => 'Main <x-lazy::color-picker> trigger, hidden input, swatch JSON payload, and floating dialog container.',
        'resources/js/lazy/components/color-picker.js' => 'Zero-dependency 2D HSV saturation/value canvas, hue and alpha sliders, hex input, EyeDropper integration, and window.LazyColorPicker API.',
        'resources/css/lazy/components/color-picker.css' => 'Checkerboard transparency pattern, HSV canvas, slider tracks, swatch grid, and floating panel styles.',
    ],
    'props' => [
        '<x-lazy::color-picker>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Hidden input name used for form submission (#RRGGBB or #RRGGBBAA). Automatically resolves old() and $errors.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique ID for the root color picker wrapper (used by window.LazyColorPicker methods). Generated automatically when omitted.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Field label displayed above the trigger button.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text on the right side of the label row (also supported as a named slot).'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the trigger when no validation error is present.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message. Automatically falls back to $errors->first($name).'],
            ['name' => 'placeholder', 'type' => 'string', 'default' => "'Select color...'", 'description' => 'Placeholder text shown in the trigger when no color is selected.'],
            ['name' => 'value', 'type' => '?string', 'default' => 'null', 'description' => 'Initial hex color (#RGB, #RRGGBB, or #RRGGBBAA), normalized to uppercase. Falls back to old($name).'],
            ['name' => 'swatches', 'type' => 'bool|array', 'default' => 'true', 'description' => 'Preset color swatches inside the popover: true uses the built-in 14-color palette, an array supplies custom hex colors, or false hides swatches.'],
            ['name' => 'alpha', 'type' => 'bool', 'default' => 'false', 'description' => 'Enables the opacity slider and outputs 8-digit #RRGGBBAA hex values when opacity is below 100%.'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Trigger height and swatch sizing aligned with LazyUI input and button sizes.'],
            ['name' => 'variant', 'type' => "'outline'|'filled'", 'default' => "'outline'", 'description' => 'Visual surface style of the trigger control.'],
            ['name' => 'clearable', 'type' => 'bool', 'default' => 'true', 'description' => 'Displays an inline clear button on the trigger whenever a color is selected.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces invalid border styling and aria-invalid="true" without an error string.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables opening, clearing, or modifying the color picker.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds required to the hidden input and renders a red asterisk on the label.'],
        ],
    ],
    'slots' => [
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right side of the label row (overrides the labelTrailing prop).'],
    ],
    'events' => [
        [
            'name' => 'lazy-colorpicker-change',
            'detail' => '{ value: ?string, hex: ?string, alpha: ?number }',
            'description' => 'Dispatched on the root [data-lazy-colorpicker] element whenever the color changes via canvas, sliders, hex input, swatches, EyeDropper, clear button, or JS API.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyColorPicker)',
        'description' => 'Resolve the color picker instance with LazyColorPicker.get(id) to open/close the popover, read/set hex colors, clear selection, and listen to change events via .on().',
        'methods' => [
            ['name' => 'LazyColorPicker.get', 'signature' => '(id): ColorPickerComponent|null', 'description' => 'Returns the color picker instance for the given element ID.'],
            ['name' => 'LazyColorPicker.closeAll', 'signature' => '(): void', 'description' => 'Immediately closes any open color picker panel (automatically triggered on navigation).'],
            ['name' => 'picker.open', 'signature' => '(): void', 'description' => 'Opens the floating HSV picker panel.'],
            ['name' => 'picker.close', 'signature' => '(): void', 'description' => 'Closes the picker panel.'],
            ['name' => 'picker.toggle', 'signature' => '(): void', 'description' => 'Toggles the picker panel open or closed.'],
            ['name' => 'picker.getValue', 'signature' => '(): ?string', 'description' => 'Returns the current uppercase hex color string (#RRGGBB or #RRGGBBAA), or null if empty.'],
            ['name' => 'picker.setValue', 'signature' => '(value: ?string): void', 'description' => 'Updates the color from a valid hex string (or clears it when falsy), syncing trigger, hidden input, and change event.'],
            ['name' => 'picker.clear', 'signature' => '(): void', 'description' => 'Clears the selected color and dispatches change with null values.'],
            ['name' => 'picker.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ value, hex, alpha }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const picker = LazyColorPicker.get('brand_color');

if (picker) {
    picker.on('change', ({ value, hex, alpha }) => {
        console.log('Color changed:', { value, hex, alpha });
    });

    picker.setValue('#3B82F6');
    console.log('Current hex:', picker.getValue());
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Hex Normalization & Alpha Channel',
            'body' => 'Accepts #RGB, #RRGGBB, and #RRGGBBAA values, normalizes them to uppercase hex, and synchronizes a hidden input while dispatching bubbling input and change events for standard forms and Livewire bindings.',
        ],
        [
            'title' => 'Swatches & Browser EyeDropper Support',
            'body' => 'Swatches default to a 14-color palette and can be customized with any hex array or disabled with :swatches="false". In Chromium-based browsers supporting window.EyeDropper, a screen color sampler button appears automatically inside the popover.',
        ],
        [
            'title' => 'Keyboard & Popover Lifecycle',
            'body' => 'Press Enter, Space, or ArrowDown on the focused trigger to open the dialog, Escape to close and restore focus to the trigger, and Tab to dismiss. Panels reposition on scroll/resize and auto-close on Livewire navigation.',
        ],
    ],
];
