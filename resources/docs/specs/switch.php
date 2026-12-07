<?php

return [
    'file_notes' => [],
    'props' => [
        '<x-lazy::switch>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Field name for form submission. Automatically resolves old($name) and $errors->first($name).',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Unique input ID. Auto-generated with a lazy-switch- prefix when omitted.',
            ],
            [
                'name' => 'value',
                'type' => 'string',
                'default' => "'1'",
                'description' => 'Value submitted with the form when the switch is toggled on.',
            ],
            [
                'name' => 'checked',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Initial on/off state. Overridden by Laravel old($name) when session flash data is present.',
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
                'description' => 'Supporting description text displayed below the label.',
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
                'description' => 'Track dimensions, thumb diameter, shift distance, and label typography scale.',
            ],
            [
                'name' => 'align',
                'type' => "'left'|'right'|'between'",
                'default' => "'left'",
                'description' => 'Places the toggle track on the left (default) or right-aligned opposite the label (right/between) for settings rows.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'card'",
                'default' => "'default'",
                'description' => 'Renders an inline switch or wraps the row in an interactive card container (automatically right-aligns the switch).',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error styling and sets aria-invalid="true" on the switch input.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables user interaction and dims the switch.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Adds the required attribute and displays a required asterisk (*) beside the label.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Custom label content rendered when the label prop is omitted.',
        ],
        [
            'name' => 'icon',
            'description' => 'Leading icon displayed inside an elevated badge when using variant="card" or align="right" / align="between".',
        ],
    ],
    'events' => [],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Zero-JS Accessible Toggle',
            'body' => 'Built on a native <input type="checkbox" role="switch"> with pure CSS transitions driven by --switch-shift. Works immediately without JavaScript and supports keyboard Space toggling.',
        ],
        [
            'title' => 'Settings Alignment & Card Layout',
            'body' => 'Use align="right" (or align="between") to push the switch to the far right in settings lists. Setting variant="card" automatically applies right alignment, an adaptive .lazy-control card surface, and support for the icon slot.',
        ],
        [
            'title' => 'Laravel Forms & Livewire',
            'body' => 'Automatically checks old($name) (matching either value or truthy booleans) and $errors->first($name). Extra attributes such as wire:model or wire:change forward directly to the underlying <input> element.',
        ],
    ],
];
