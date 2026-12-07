<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/checkbox/index.blade.php' => 'Main <x-lazy::checkbox> template supporting default and card variants, descriptions, indeterminate icon, and Laravel old()/$errors integration.',
        'resources/views/lazy-components/checkbox/group.blade.php' => 'Semantic <fieldset> wrapper <x-lazy::checkbox.group> with vertical, horizontal, and responsive grid layouts.',
        'resources/js/lazy/components/checkbox.js' => 'Applies initial indeterminate DOM properties and synchronizes parent/child Select All checkbox groups.',
        'resources/css/lazy/components/checkbox.css' => 'Adaptive checkbox indicator, checkmark/indeterminate transitions, focus ring, and card variant styles.',
    ],
    'props' => [
        '<x-lazy::checkbox>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Checkbox input name. Strips trailing [] automatically when resolving Laravel old() values and $errors.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique ID connecting the label and hidden native checkbox input. Generated automatically when omitted.'],
            ['name' => 'value', 'type' => 'string', 'default' => "'1'", 'description' => 'Value submitted when the checkbox is checked (also matched against array old() values).'],
            ['name' => 'checked', 'type' => 'bool', 'default' => 'false', 'description' => 'Initial checked state when no Laravel old() value overrides it.'],
            ['name' => 'indeterminate', 'type' => 'bool', 'default' => 'false', 'description' => 'Sets data-indeterminate="true" so checkbox.js applies the native indeterminate dash state on load and navigation.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Primary label text. Falls back to the default slot when omitted.'],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Secondary muted helper text displayed directly beneath the label.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message. Automatically resolves $errors->first($cleanName) when omitted.'],
            ['name' => 'size', 'type' => "'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Controls the checkbox indicator dimensions and label font size.'],
            ['name' => 'variant', 'type' => "'default'|'card'", 'default' => "'default'", 'description' => 'Renders either a standard inline checkbox or an interactive selectable card surface with optional icon slot.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces invalid border styling and aria-invalid="true" without requiring an error string.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables the checkbox input and applies muted non-interactive styling.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds the native required attribute and displays a red asterisk next to the label.'],
        ],
        '<x-lazy::checkbox.group>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Optional group field name used to automatically read $errors->first($name).'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Accessible <legend> heading rendered above the grouped checkboxes.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Right-aligned metadata on the legend row (also supported as a named slot).'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed beneath the group when no error is present.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit group-level validation error message. Falls back to $errors->first($cleanName).'],
            ['name' => 'orientation', 'type' => "'vertical'|'horizontal'|'grid'", 'default' => "'vertical'", 'description' => 'Layout direction for child checkboxes: stacked column, wrapping row, or 2-column responsive grid.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays a required asterisk indicator next to the group legend.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Rich label markup for <x-lazy::checkbox> when the label prop is omitted, or child <x-lazy::checkbox> items inside <x-lazy::checkbox.group>.'],
        ['name' => 'icon', 'description' => 'Leading icon badge rendered on the left side of <x-lazy::checkbox variant="card">.'],
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right side of the <x-lazy::checkbox.group> legend row.'],
    ],
    'events' => [
        [
            'name' => 'change',
            'detail' => 'Native Event',
            'description' => 'Standard bubbling DOM change event fired on each .lazy-checkbox-input whenever toggled manually or updated by a data-lazy-checkbox-all parent.',
        ],
    ],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Select All & Indeterminate Sync',
            'body' => 'Add data-lazy-checkbox-all=".item-class" to a parent checkbox to bind it to matching child checkboxes. Toggling the parent checks or unchecks all enabled children and dispatches bubbling change events, while toggling children automatically updates the parent checked and indeterminate states.',
        ],
        [
            'title' => 'Array Names, old(), and Validation',
            'body' => 'When name ends in [] (such as notifications[]), the component automatically strips the brackets before looking up old() arrays and $errors, keeping multi-checkbox selections intact after validation redirects.',
        ],
        [
            'title' => 'Attribute Forwarding & Livewire Compatibility',
            'body' => 'Custom class attributes apply to the outer wrapper while all other attributes (such as wire:model, data-lazy-checkbox-all, or x-model) forward directly onto the native <input type="checkbox">. Indeterminate states re-initialize automatically on livewire:navigated.',
        ],
    ],
];
