<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::radio>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Radio group field name. Automatically inherited from a parent <x-lazy::radio.group> via @aware and used for old() and $errors resolution.',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique input ID. Auto-generated with a lazy-radio- prefix when omitted.',
            ],
            [
                'name' => 'value',
                'type' => 'string',
                'default' => "''",
                'description' => 'Value submitted when this radio option is selected.',
            ],
            [
                'name' => 'checked',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Initial checked state. Overridden automatically by Laravel old($name) when session flash data is present.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Primary label text. Can also be supplied via the default slot.',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Supporting description text displayed below the label in default and card variants.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit validation error message. Falls back to $errors->first($name) when omitted.',
            ],
            [
                'name' => 'size',
                'type' => "'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Radio circle, segmented control height, and typography scale. Inherited from <x-lazy::radio.group> via @aware.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'card'|'segmented'",
                'default' => "'default'",
                'description' => 'Visual presentation style. Inherited from <x-lazy::radio.group> via @aware.',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error styling and sets aria-invalid="true" on the radio input.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables the radio input. Inherited from <x-lazy::radio.group> via @aware.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds the required attribute and renders a required asterisk (*) beside the label.',
            ],
        ],
        '<x-lazy::radio.group>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Shared field name inherited by all child <x-lazy::radio> components and used for group-level $errors lookup.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Group heading rendered inside a semantic <legend> element.',
            ],
            [
                'name' => 'labelTrailing',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional trailing text or slot content aligned to the right side of the group legend row.',
            ],
            [
                'name' => 'hint',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Helper text displayed below the group when no error is active.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit group-level error message. Falls back to $errors->first($name) when omitted.',
            ],
            [
                'name' => 'orientation',
                'type' => "'vertical'|'horizontal'|'grid'",
                'default' => "'vertical'",
                'description' => 'Layout arrangement for child radio items (ignored when variant="segmented").',
            ],
            [
                'name' => 'size',
                'type' => "'sm'|'md'|'lg'",
                'default' => "'md'",
                'description' => 'Default size inherited by all child <x-lazy::radio> options.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'card'|'segmented'",
                'default' => "'default'",
                'description' => 'Default visual variant inherited by all child <x-lazy::radio> options.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables the entire <fieldset> and all nested radio options.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays a required asterisk (*) beside the group legend.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Option label content in <x-lazy::radio> when the label prop is omitted, or the child <x-lazy::radio> items inside <x-lazy::radio.group>.',
        ],
        [
            'name' => 'icon',
            'description' => 'Leading icon rendered inside <x-lazy::radio> when using variant="card" or variant="segmented".',
        ],
        [
            'name' => 'trailing',
            'description' => 'Trailing metadata (such as a price or badge) displayed on the right of the label row in <x-lazy::radio variant="card">.',
        ],
        [
            'name' => 'labelTrailing',
            'description' => 'Trailing content aligned to the right side of the <x-lazy::radio.group> legend header.',
        ],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Automatic @aware Prop Inheritance',
            'body' => 'Setting name, size, variant, or disabled on <x-lazy::radio.group> automatically propagates those values to every nested <x-lazy::radio> option without repeating them on each item.',
        ],
        [
            'title' => 'Zero-JS Native Behavior & Livewire',
            'body' => 'Built purely with native <input type="radio"> elements, semantic <fieldset>/<legend> markup, and CSS peer selectors. Extra attributes such as wire:model forward directly to the underlying radio input.',
        ],
        [
            'title' => 'Laravel old() & Validation Errors',
            'body' => 'Both <x-lazy::radio> and <x-lazy::radio.group> resolve $errors->first($name) automatically when no explicit error prop is provided, and <x-lazy::radio> restores the checked option from old($name).',
        ],
        [
            'title' => 'Card & Segmented Variants',
            'body' => 'Pair variant="card" with orientation="grid" and the icon/trailing slots for plan pickers. Setting variant="segmented" switches the group container into an inline segmented bar regardless of orientation.',
        ],
    ],
];
