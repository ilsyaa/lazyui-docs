<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/otp-input/index.blade.php' => 'Main <x-lazy::otp-input> Blade template with hidden value sync and per-digit accessible inputs.',
        'resources/js/lazy/components/otp-input.js' => 'Delegated LazyUI.on handlers for auto-advance, full-code paste, Backspace/Arrow navigation, and window.LazyOtpInput.',
        'resources/css/lazy/components/otp-input.css' => 'Surface parity (.lazy-otp-surface) and focus/invalid ring styles.',
    ],
    'props' => [
        '<x-lazy::otp-input>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Form field name on the combined hidden input (submits the full OTP string, e.g. "482910").'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Root container ID; individual digit slots use "{id}-slot-{n}".'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Field label rendered above the digit boxes.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Optional trailing text or slot content next to the label (e.g. "Resend code").'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the boxes when there is no error.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit error message. Automatically falls back to $errors->first($name).'],
            ['name' => 'value', 'type' => '?string', 'default' => 'null', 'description' => 'Initial OTP value. Automatically falls back to Laravel old($name).'],
            ['name' => 'length', 'type' => 'int', 'default' => '6', 'description' => 'Number of digit boxes (clamped between 2 and 12).'],
            ['name' => 'separatorAt', 'type' => 'int|string|null', 'default' => 'null', 'description' => 'Insert a "-" separator after the given 1-based slot index (e.g. 3 or "2,4").'],
            ['name' => 'type', 'type' => 'string', 'default' => "'numeric'", 'description' => "Accepted character set: 'numeric' (0-9) or 'alphanumeric' (0-9, a-z, A-Z)."],
            ['name' => 'uppercase', 'type' => 'bool', 'default' => 'false', 'description' => "Automatically converts letters to uppercase when type='alphanumeric'."],
            ['name' => 'mask', 'type' => 'bool', 'default' => 'false', 'description' => 'Masks entered digits like a password input for sensitive PINs.'],
            ['name' => 'size', 'type' => 'string', 'default' => "'md'", 'description' => "Box size: 'xs', 'sm', 'md', or 'lg'."],
            ['name' => 'variant', 'type' => 'string', 'default' => "'outline'", 'description' => "Visual surface style: 'outline' (.lazy-control) or 'filled'."],
            ['name' => 'autofocus', 'type' => 'bool', 'default' => 'false', 'description' => 'Automatically focuses the first digit box on page load.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks all digit boxes with invalid border and aria-invalid="true".'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables all digit boxes and the hidden value input.'],
            ['name' => 'readonly', 'type' => 'bool', 'default' => 'false', 'description' => 'Prevents editing while keeping the value visible and submittable.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the label with * and sets required on the first slot.'],
        ],
    ],
    'slots' => [
        ['name' => 'labelTrailing', 'description' => 'Custom content placed on the right side of the label row (such as a resend button or countdown).'],
    ],
    'events' => [
        ['name' => 'lazy-otp-change', 'detail' => '{ id, value, complete }', 'description' => 'Dispatched whenever any digit changes or is cleared.'],
        ['name' => 'lazy-otp-complete', 'detail' => '{ id, value }', 'description' => 'Dispatched when all digit slots are filled.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyOtpInput)',
        'description' => 'Read, populate, clear, or focus an OTP input programmatically.',
        'methods' => [
            ['name' => 'LazyOtpInput.get', 'signature' => '(id): OtpInputComponent|null', 'description' => 'Returns the OtpInputComponent instance (.getValue(), .setValue(), .clear(), .focus(), .on("change"|"complete", fn)).'],
            ['name' => 'otp.getValue', 'signature' => '(): string', 'description' => 'Returns the current combined OTP string.'],
            ['name' => 'otp.setValue', 'signature' => '(value, emitEvents = true)', 'description' => 'Populates slots from a string (sanitized to the configured type/length).'],
            ['name' => 'otp.clear', 'signature' => '(focusFirst = true)', 'description' => 'Clears all digit boxes and optionally focuses the first box.'],
            ['name' => 'otp.focus', 'signature' => '(index = 0)', 'description' => 'Focuses and selects a specific 0-based digit slot.'],
            ['name' => 'otp.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change or complete events ({ id, value, complete }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const otp = LazyOtpInput.get('verify-otp');

if (otp) {
    otp.on('complete', ({ value }) => {
        console.log('Completed code:', value);
    });

    // Clear and re-focus first box
    otp.clear();
}
JS,
    ],
    'notes' => [
        ['title' => 'SMS / OS Autofill Ready', 'body' => 'The first digit box automatically sets autocomplete="one-time-code" and accepts multi-character input so mobile browsers and OS autofill can populate the entire code in one tap.'],
        ['title' => 'Livewire & Form Submission', 'body' => 'A single hidden input (data-lazy-otp-value) stores the combined string and dispatches native input and change events on every digit update for seamless wire:model and Laravel form submission.'],
    ],
];
