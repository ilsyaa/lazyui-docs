<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::textarea>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Field name for form submission. Automatically resolves $errors->first($name) when error is omitted.',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique textarea ID. Auto-generated with a lazy-textarea- prefix when a label is provided.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Label displayed above the textarea container.',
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
                'description' => 'Helper text displayed below the textarea when no error is active.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit validation error message. Falls back to $errors->first($name) when omitted.',
            ],
            [
                'name' => 'value',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Initial text content. Overridden by the default slot when the slot is non-empty.',
            ],
            [
                'name' => 'size',
                'type' => "'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Padding and text size inside the textarea.',
            ],
            [
                'name' => 'variant',
                'type' => "'outline'|'filled'",
                'default' => "'outline'",
                'description' => 'Visual surface style matching <x-lazy::input> and adaptive theme styles.',
            ],
            [
                'name' => 'rows',
                'type' => 'int',
                'default' => '3',
                'description' => 'Initial visible text rows on the <textarea> element.',
            ],
            [
                'name' => 'resize',
                'type' => "'vertical'|'horizontal'|'both'|'none'|'auto'",
                'default' => "'vertical'",
                'description' => 'Resize handle behavior. Setting resize="auto" disables manual dragging and grows the height automatically to fit content.',
            ],
            [
                'name' => 'maxlength',
                'type' => 'int|null',
                'default' => 'null',
                'description' => 'Maximum character limit enforced by the browser and displayed as a denominator when showCount is enabled.',
            ],
            [
                'name' => 'showCount',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays a live tabular character counter in the footer row (len, or len / maxlength).',
            ],
            [
                'name' => 'clearable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Shows a floating top-right clear (×) button whenever the textarea contains text (hidden when disabled or readonly).',
            ],
            [
                'name' => 'copyable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Shows a floating top-right button to copy the textarea content to the clipboard with checkmark feedback.',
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
                'description' => 'Disables the textarea and dims the container.',
            ],
            [
                'name' => 'readonly',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Makes the textarea read-only with a subtle elevated surface tint.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds the required attribute and renders a required asterisk (*) beside the label.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Initial text content rendered inside <textarea>. Takes precedence over the value prop when non-empty.',
        ],
        [
            'name' => 'labelTrailing',
            'description' => 'Trailing content aligned to the right side of the label row.',
        ],
        [
            'name' => 'actions',
            'description' => 'Bottom toolbar rendered inside the textarea box with a top divider, suited for composer hints or submit actions.',
        ],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Auto-Resize & Character Counter',
            'body' => 'When resize="auto" or showCount is enabled, textarea.js synchronizes height and character counts via delegated LazyUI.on listeners on input, change, DOMContentLoaded, and livewire:navigated.',
        ],
        [
            'title' => 'Clearable & Copyable Controls',
            'body' => 'Right padding adjusts automatically when clearable and/or copyable are active so text does not overlap the floating buttons. Clicking Clear empties the value, dispatches bubbling input and change events for Livewire sync, and refocuses the field.',
        ],
        [
            'title' => 'Composer Toolbar Slot',
            'body' => 'Use <x-slot:actions> to embed formatting notes, attachments, or submit buttons inside the same focus-within ring as the textarea.',
        ],
        [
            'title' => 'Attribute Forwarding',
            'body' => 'All extra attributes except class, id, and value (such as placeholder, wire:model, or autocomplete) pass straight through to the underlying <textarea> element.',
        ],
    ],
];
