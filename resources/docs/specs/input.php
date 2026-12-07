<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/input/index.blade.php' => 'Main <x-lazy::input> template with label, hint, automatic $errors resolution, prefix/suffix, icons, keycap, and built-in action buttons.',
        'resources/views/lazy-components/input/group.blade.php' => 'Unified frame <x-lazy::input.group> that joins inputs, static addons, and buttons with shared borders and focus-within ring.',
        'resources/views/lazy-components/input/addon.blade.php' => 'Static text or icon segment <x-lazy::input.addon> designed to sit inside <x-lazy::input.group>.',
        'resources/js/lazy/components/input.js' => 'Delegated interactive controls for clearable, revealable password toggle, and copyable clipboard actions.',
        'resources/css/lazy/components/input.css' => 'Adaptive input surface, focus styling, file input button styling, and input-group border merging rules.',
    ],
    'props' => [
        '<x-lazy::input>' => [
            ['name' => 'type', 'type' => 'string', 'default' => "'text'", 'description' => 'Any native HTML input type (text, email, password, number, search, url, tel, date, file, etc.).'],
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Field name attribute. Automatically reads $errors->first($name) when error is not explicitly provided.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Input ID attribute. Generated automatically when label is provided so clicking the label focuses the input.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Optional label displayed above the input box.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text rendered on the right side of the label row (also supported as a named slot).'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text rendered below the input when there is no validation error.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message. Automatically falls back to $errors->first($name).'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Height and typography scale (h-7, h-8, h-9, h-10) matching <x-lazy::button> at every size.'],
            ['name' => 'variant', 'type' => "'outline'|'filled'", 'default' => "'outline'", 'description' => 'Visual surface style: bordered card surface (outline) or subtle tinted background (filled).'],
            ['name' => 'prefix', 'type' => '?string', 'default' => 'null', 'description' => 'Leading inline text inside the input frame (also supported as a named slot).'],
            ['name' => 'suffix', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing inline text inside the input frame (also supported as a named slot).'],
            ['name' => 'kbd', 'type' => '?string', 'default' => 'null', 'description' => 'Keyboard shortcut keycap displayed on the right side (for example, ⌘K).'],
            ['name' => 'clearable', 'type' => 'bool', 'default' => 'false', 'description' => 'Shows a clear button whenever the input is non-empty (hidden when disabled or readonly).'],
            ['name' => 'revealable', 'type' => 'bool', 'default' => 'false', 'description' => 'Shows an eye toggle button to switch between masked and plain text when type="password".'],
            ['name' => 'copyable', 'type' => 'bool', 'default' => 'false', 'description' => 'Shows a copy-to-clipboard button with a temporary checkmark confirmation state.'],
            ['name' => 'loading', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays a trailing loading spinner inside the input frame.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces invalid border styling and aria-invalid="true" without an error string.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables the input and applies reduced opacity and pointer-events-none.'],
            ['name' => 'readonly', 'type' => 'bool', 'default' => 'false', 'description' => 'Applies the native readonly attribute with a subtle elevated background tint.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds the native required attribute and displays a red asterisk next to the label.'],
        ],
    ],
    'slots' => [
        ['name' => 'icon', 'description' => 'Leading icon rendered on the left side inside the input frame.'],
        ['name' => 'iconTrailing', 'description' => 'Trailing icon rendered on the right side inside the input frame.'],
        ['name' => 'prefix', 'description' => 'Custom leading inline markup inside the input frame (overrides the prefix prop).'],
        ['name' => 'suffix', 'description' => 'Custom trailing inline markup inside the input frame (overrides the suffix prop).'],
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right of the label row (such as a Forgot password link).'],
        ['name' => 'default', 'description' => 'Child inputs, addons, and buttons inside <x-lazy::input.group>, or static addon text/icon inside <x-lazy::input.addon>.'],
    ],
    'events' => [
        [
            'name' => 'input / change',
            'detail' => 'Native Event',
            'description' => 'Standard bubbling DOM input and change events dispatched on the underlying <input> when cleared via the clearable button so Livewire wire:model and listeners stay in sync.',
        ],
    ],
    'js_api' => [],
    'notes' => [
        [
            'title' => 'Exact Size Parity with Buttons',
            'body' => 'Every size (xs = h-7, sm = h-8, md = h-9, lg = h-10) shares identical height and border-radius tokens with <x-lazy::button>, <x-lazy::select>, and <x-lazy::date-picker> for clean inline forms.',
        ],
        [
            'title' => 'Built-In Interactive Controls',
            'body' => 'clearable toggles visibility automatically on input, change, and livewire:navigated; revealable updates aria-pressed and aria-label when toggling password visibility; copyable uses navigator.clipboard.writeText with an automatic document.execCommand fallback.',
        ],
        [
            'title' => 'Validation & Attribute Forwarding',
            'body' => 'Class attributes apply to the outer wrapper while all other HTML and Livewire attributes (placeholder, value, min, max, step, autocomplete, wire:model) forward directly onto the native <input> element.',
        ],
        [
            'title' => 'Composing Input Groups & Addons',
            'body' => 'Wrap <x-lazy::input>, <x-lazy::input.addon>, and <x-lazy::button> inside <x-lazy::input.group> to merge borders into a single control frame with shared focus-within highlighting.',
        ],
    ],
];
