<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/autocomplete/index.blade.php' => 'Main <x-lazy::autocomplete> combobox template with single/multiple chip support, JSON option hydration, and floating panel.',
        'resources/views/lazy-components/autocomplete/option.blade.php' => 'Manual <x-lazy::autocomplete.option> item template for slot-based rich suggestions.',
        'resources/js/lazy/components/autocomplete.js' => 'Client-side filtering, match highlighting, comma/Enter tag parsing, debounced remote fetch, keyboard navigation, and window.LazyAutocomplete API.',
        'resources/css/lazy/components/autocomplete.css' => 'Adaptive surface, chip, highlight mark, and floating listbox panel styles.',
    ],
    'props' => [
        '<x-lazy::autocomplete>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Form field name. Automatically appends [] in multiple mode and resolves Laravel old() values and $errors.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique ID for the combobox input. Generated automatically when omitted.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Field label displayed above the input box.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text rendered on the right side of the label row (also supported as a named slot).'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the input when there is no validation error.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message. Automatically falls back to $errors->first($name).'],
            ['name' => 'placeholder', 'type' => 'string', 'default' => "'Type to search...'", 'description' => 'Input placeholder text (hidden while chips are present in multiple mode).'],
            ['name' => 'value', 'type' => 'string|array|null', 'default' => 'null', 'description' => 'Initial selected value: string for single mode, or array of values/item arrays for multiple mode. Falls back to old().'],
            ['name' => 'options', 'type' => 'iterable', 'default' => '[]', 'description' => 'Static suggestions as a list of strings, key => label map, or objects/arrays with value, label, description, icon, image, and disabled keys.'],
            ['name' => 'size', 'type' => "'xs'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Control size aligned with LazyUI input and button heights.'],
            ['name' => 'variant', 'type' => "'outline'|'filled'", 'default' => "'outline'", 'description' => 'Visual surface style of the autocomplete input container.'],
            ['name' => 'prefix', 'type' => '?string', 'default' => 'null', 'description' => 'Leading text inside the input box (also supported as a named slot).'],
            ['name' => 'suffix', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text inside the input box (also supported as a named slot).'],
            ['name' => 'kbd', 'type' => '?string', 'default' => 'null', 'description' => 'Optional keyboard shortcut keycap displayed on the right side (for example, ⌘K).'],
            ['name' => 'minChars', 'type' => 'int', 'default' => '0', 'description' => 'Minimum trimmed query length required before opening and filtering suggestions.'],
            ['name' => 'openOnFocus', 'type' => 'bool', 'default' => 'true', 'description' => 'Automatically opens the suggestion panel when the input receives focus and meets minChars.'],
            ['name' => 'strict', 'type' => 'bool', 'default' => 'false', 'description' => 'Restricts selection to known options and rejects free-text entries (also forces allowCustom to false).'],
            ['name' => 'multiple', 'type' => 'bool', 'default' => 'false', 'description' => 'Enables multi-tag chip mode with hidden name[] inputs and inline Backspace removal.'],
            ['name' => 'separator', 'type' => '?string', 'default' => "','", 'description' => 'Delimiter character that converts typed or pasted text into chips in multiple mode.'],
            ['name' => 'allowCustom', 'type' => 'bool', 'default' => 'true', 'description' => 'Allows creating custom chips not present in options during multiple mode (ignored when strict is true).'],
            ['name' => 'highlight', 'type' => 'bool', 'default' => 'true', 'description' => 'Wraps matching query substrings inside <mark> elements in rendered suggestions.'],
            ['name' => 'clearable', 'type' => 'bool', 'default' => 'false', 'description' => 'Displays a clear button when text or chips are present.'],
            ['name' => 'src', 'type' => '?string', 'default' => 'null', 'description' => 'Remote JSON endpoint queried via GET ?q=... with a 250ms debounce and AbortController cancellation.'],
            ['name' => 'maxRender', 'type' => 'int', 'default' => '80', 'description' => 'Maximum number of matched option elements rendered into the DOM at once for large datasets.'],
            ['name' => 'emptyText', 'type' => 'string', 'default' => "'No suggestions found'", 'description' => 'Message shown inside the panel when no options match the query.'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Forces invalid styling and aria-invalid="true" even without an error message.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables user interaction and hides remove/clear controls.'],
            ['name' => 'readonly', 'type' => 'bool', 'default' => 'false', 'description' => 'Makes the text input read-only and hides chip remove and clear buttons.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the field as required with a red asterisk on the label.'],
        ],
        '<x-lazy::autocomplete.option>' => [
            ['name' => 'value', 'type' => 'string', 'default' => 'required', 'description' => 'Submitted option value stored in data-value.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Display text for the suggestion. Defaults to the stripped default slot text.'],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Secondary muted description displayed under the option label.'],
            ['name' => 'image', 'type' => '?string', 'default' => 'null', 'description' => 'Optional image or data:image/svg+xml URL rendered as a 16px leading thumbnail.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Prevents selecting the option and applies muted disabled styling.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Optional manual <x-lazy::autocomplete.option> elements when options and src are omitted, or label content inside <x-lazy::autocomplete.option>.'],
        ['name' => 'icon', 'description' => 'Leading icon rendered inside the input box, or leading option icon inside <x-lazy::autocomplete.option> when image is not set.'],
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right of the label row (overrides the labelTrailing prop).'],
        ['name' => 'prefix', 'description' => 'Custom leading inline content inside the input box (overrides the prefix prop).'],
        ['name' => 'suffix', 'description' => 'Custom trailing inline content inside the input box (overrides the suffix prop).'],
        ['name' => 'trailing', 'description' => 'Optional right-aligned metadata inside <x-lazy::autocomplete.option> displayed before the selected checkmark.'],
    ],
    'events' => [
        [
            'name' => 'lazy-autocomplete-change',
            'detail' => '{ value, item } | { value: string[], items: object[] }',
            'description' => 'Dispatched on the root [data-lazy-autocomplete] element when an option is selected, a tag is added or removed, or the input is cleared.',
        ],
        [
            'name' => 'lazy-autocomplete-search',
            'detail' => '{ query: string }',
            'description' => 'Dispatched whenever local filtering or a remote src lookup runs for the trimmed query string.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyAutocomplete)',
        'description' => 'Resolve the autocomplete instance with LazyAutocomplete.get(id) to open/close suggestions, update datasets or values, and subscribe to events via .on().',
        'methods' => [
            ['name' => 'LazyAutocomplete.get', 'signature' => '(id): AutocompleteComponent|null', 'description' => 'Returns the autocomplete instance for the given input or root element ID.'],
            ['name' => 'LazyAutocomplete.closeAll', 'signature' => '(): void', 'description' => 'Immediately closes any open autocomplete panel (automatically called on navigation).'],
            ['name' => 'autocomplete.open', 'signature' => '(): void', 'description' => 'Opens the suggestion panel.'],
            ['name' => 'autocomplete.close', 'signature' => '(): void', 'description' => 'Closes the suggestion panel.'],
            ['name' => 'autocomplete.getValue', 'signature' => '(): string|string[]|null', 'description' => 'Returns the current input string (single mode) or array of selected tag values (multiple mode).'],
            ['name' => 'autocomplete.setValue', 'signature' => '(value: string|array): void', 'description' => 'Programmatically sets the input text (single mode) or replaces selected chips and hidden inputs (multiple mode).'],
            ['name' => 'autocomplete.setOptions', 'signature' => '(options: object[]): void', 'description' => 'Replaces the dataset dynamically and re-filters immediately if the suggestion panel is open.'],
            ['name' => 'autocomplete.clear', 'signature' => '(): void', 'description' => 'Clears the input or all selected chips and dispatches change.'],
            ['name' => 'autocomplete.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change or search events. Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const city = LazyAutocomplete.get('city-autocomplete');

if (city) {
    city.on('change', ({ value, item }) => {
        console.log('Selected:', value, item);
    });

    city.setOptions([
        { value: 'jkt', label: 'Jakarta', description: 'DKI Jakarta' },
        { value: 'bdg', label: 'Bandung', description: 'West Java' },
    ]);
    city.open();
}

const tags = LazyAutocomplete.get('tags-autocomplete');
tags?.setValue(['laravel', 'livewire']);
console.log(tags?.getValue());
JS,
    ],
    'notes' => [
        [
            'title' => 'Free-Text, Strict, and Multi-Tag Modes',
            'body' => 'By default users may pick a suggestion or submit any typed text. Enable strict to revert unrecognized values on blur, or enable multiple to turn typed text into chips using separator (default comma), Enter, pasted comma-separated lists, and Backspace on an empty input.',
        ],
        [
            'title' => 'Windowed Large Datasets & Remote Search',
            'body' => 'Static arrays are hydrated via an inline JSON script and capped at maxRender DOM rows for smooth typing across thousands of entries. When src is set, queries are debounced by 250ms, previous requests are aborted via AbortController, and either a raw JSON array or { data: [...] } response is accepted.',
        ],
        [
            'title' => 'Laravel Form & Validation Integration',
            'body' => 'Single mode submits the visible text input directly, while multiple mode synchronizes hidden name[] inputs and dispatches bubbling change events. Both modes automatically repopulate from old() and display $errors->first($name) when error is omitted.',
        ],
        [
            'title' => 'Keyboard Accessibility & Lifecycle',
            'body' => 'Uses role="combobox" and role="listbox" with ArrowDown, ArrowUp, Enter, and Escape support. Open panels reposition on scroll/resize and close automatically during Livewire navigation.',
        ],
    ],
];
