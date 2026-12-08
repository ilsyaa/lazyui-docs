<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/number-input/index.blade.php' => 'Numeric stepper input supporting split, stacked, and none controls, prefix/suffix, sizes, variants, old() repopulation, and $errors integration.',
        'resources/js/lazy/components/number-input.js' => 'Floating-point safe arithmetic, hold-to-repeat stepping, keyboard & wheel controls, blur clamping, and window.LazyNumberInput.get(id).',
    ],
    'props' => [
        '<x-lazy::number-input>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Input name for form submission; automatically reads old($name) and $errors->first($name).'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique input ID used to resolve the instance via LazyNumberInput.get(id).'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Label displayed above the input.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Secondary text or slot aligned to the right of the label.'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the input.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'auto', 'description' => 'Validation error message (auto-resolved from $errors when omitted).'],
            ['name' => 'value', 'type' => 'int|float|string|null', 'default' => 'null', 'description' => 'Initial numeric value.'],
            ['name' => 'placeholder', 'type' => '?string', 'default' => 'null', 'description' => 'Placeholder text when empty.'],
            ['name' => 'min', 'type' => 'int|float|null', 'default' => 'null', 'description' => 'Minimum allowed value (also disables decrement button at bound).'],
            ['name' => 'max', 'type' => 'int|float|null', 'default' => 'null', 'description' => 'Maximum allowed value (also disables increment button at bound).'],
            ['name' => 'step', 'type' => 'int|float', 'default' => '1', 'description' => 'Step increment/decrement amount (supports decimals like 0.25 or 0.01).'],
            ['name' => 'precision', 'type' => '?int', 'default' => 'auto', 'description' => 'Decimal places to display and round to (auto-inferred from step when omitted).'],
            ['name' => 'controls', 'type' => 'string', 'default' => "'split'", 'description' => 'Stepper button layout: split (− left, + right), stacked (up/down on right), or none.'],
            ['name' => 'prefix', 'type' => '?string', 'default' => 'null', 'description' => 'Text or slot rendered inside the left side of the input (e.g. $, Rp).'],
            ['name' => 'suffix', 'type' => '?string', 'default' => 'null', 'description' => 'Text or slot rendered inside the right side of the input (e.g. %, kg, px).'],
            ['name' => 'size', 'type' => 'string', 'default' => "'md'", 'description' => 'Control height and typography scale: xs, sm, md, or lg.'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'outline'", 'description' => 'Visual style: outline or filled.'],
            ['name' => 'clampOnBlur', 'type' => 'bool', 'default' => 'true', 'description' => 'Automatically clamps typed values to [min, max] when the input loses focus.'],
            ['name' => 'allowEmpty', 'type' => 'bool', 'default' => 'true', 'description' => 'Allows clearing the input to null; when false, reverts to min (or 0) on blur.'],
            ['name' => 'wheel', 'type' => 'bool', 'default' => 'false', 'description' => 'Enables mouse wheel stepping while the input is focused.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces the error border state.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables input and stepper controls.'],
            ['name' => 'readonly', 'type' => 'bool', 'default' => 'false', 'description' => 'Prevents editing while keeping focusable.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the field as required (*).'],
        ],
    ],
    'slots' => [
        ['name' => 'labelTrailing', 'description' => 'Optional custom markup aligned opposite the label.'],
        ['name' => 'prefix', 'description' => 'Optional leading unit or currency symbol inside the input box.'],
        ['name' => 'suffix', 'description' => 'Optional trailing unit label inside the input box.'],
    ],
    'events' => [
        ['name' => 'lazy-number-change', 'detail' => '{ id: string|null, value: number|null }', 'description' => 'Dispatched on the root [data-lazy-number] element whenever the numeric value changes.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyNumberInput)',
        'description' => 'Resolve the number input instance with LazyNumberInput.get(id) to read/update values, step programmatically, and subscribe to changes via .on().',
        'methods' => [
            ['name' => 'LazyNumberInput.get', 'signature' => '(id): NumberInputComponent|null', 'description' => 'Returns the NumberInputComponent instance for the given input or root element ID.'],
            ['name' => 'num.getValue', 'signature' => '(): number|null', 'description' => 'Returns the current parsed number rounded to the configured precision, or null when empty.'],
            ['name' => 'num.setValue', 'signature' => '(value: number|string|null, emitEvents = true): this', 'description' => 'Clamps, formats, updates the input & stepper buttons, and dispatches change events.'],
            ['name' => 'num.stepUp', 'signature' => '(multiplier = 1): this', 'description' => 'Increments the value by step * multiplier using floating-point safe arithmetic.'],
            ['name' => 'num.stepDown', 'signature' => '(multiplier = 1): this', 'description' => 'Decrements the value by step * multiplier using floating-point safe arithmetic.'],
            ['name' => 'num.clear', 'signature' => '(): this', 'description' => 'Clears the value (or resets to min/0 when allowEmpty is false).'],
            ['name' => 'num.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ id, value }). Returns an unsubscribe function.'],
            ['name' => 'num.off', 'signature' => '(event, handler): void', 'description' => 'Removes a previously registered event listener.'],
        ],
        'example' => <<<'JS'
const qty = LazyNumberInput.get('seat-count');

if (qty) {
    qty.on('change', ({ value }) => {
        console.log('Seat count:', value);
    });

    qty.setValue(5);
    qty.stepUp(2); // 7
    console.log('Current:', qty.getValue());
}
JS,
    ],
    'notes' => [
        ['title' => 'Hold-to-Repeat & Keyboard Acceleration', 'body' => 'Press and hold − or + for 400ms to continuously step every 65ms. Use ArrowUp/ArrowDown (±1 step), Shift+Arrow or PageUp/PageDown (±10 steps), and Home/End (jump to min/max).'],
        ['title' => 'Floating-Point Safe Precision', 'body' => 'Uses integer-scaled arithmetic based on step and precision so decimal increments like 0.1 + 0.2 always evaluate cleanly to 0.30 without IEEE 754 drift.'],
    ],
];
