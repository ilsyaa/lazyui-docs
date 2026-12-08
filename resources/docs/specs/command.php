<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/command/index.blade.php' => 'Command palette wrapper supporting modal (<dialog>) and inline modes, global shortcut, clear button, and scope filter chips.',
        'resources/views/lazy-components/command/group.blade.php' => 'Result group with automatic live item count and empty-group hiding.',
        'resources/views/lazy-components/command/item.blade.php' => 'Command row supporting icon, inline subtitle, match highlighting, meta badge, shortcut keycap, and nested tree sub-items.',
        'resources/views/lazy-components/command/empty.blade.php' => 'Empty state shown automatically when no items match the query or active scopes.',
        'resources/js/lazy/components/command.js' => 'Instant client filtering, match highlighting, async remote search with debounce + AbortController, keyboard navigation, and window.LazyCommand.',
    ],
    'props' => [
        '<x-lazy::command>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique ID used with data-lazy-command-open="id" and window.LazyCommand.'],
            ['name' => 'placeholder', 'type' => 'string', 'default' => "'Search for actions, people, or pages...'", 'description' => 'Placeholder text inside the command search input.'],
            ['name' => 'inline', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders the command palette inline on the page instead of inside a modal <dialog>.'],
            ['name' => 'shortcut', 'type' => 'string|bool', 'default' => "'k'", 'description' => 'Global Cmd/Ctrl + key shortcut to toggle the modal, or false to disable.'],
            ['name' => 'scopes', 'type' => 'array|string', 'default' => '[]', 'description' => 'Optional scope filter chips ([["value" => "people", "label" => "People", "icon" => "..."]]).'],
            ['name' => 'scopesLabel', 'type' => 'string', 'default' => "\"I'm looking for...\"", 'description' => 'Heading label above the scope filter chips row.'],
            ['name' => 'src', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional JSON endpoint URL for async remote search (?q=...&scope=...).'],
            ['name' => 'debounce', 'type' => 'int', 'default' => '200', 'description' => 'Debounce delay in milliseconds before firing async remote search requests.'],
            ['name' => 'width', 'type' => 'string', 'default' => "'max-w-xl'", 'description' => 'Max-width Tailwind class for the command panel.'],
            ['name' => 'maxHeight', 'type' => 'string', 'default' => "'max-h-[min(60dvh,26rem)]'", 'description' => 'Scrollable results container max-height class.'],
            ['name' => 'emptyText', 'type' => 'string', 'default' => "'No results found.'", 'description' => 'Fallback empty-state heading when no <x-lazy::command.empty> slot is provided.'],
        ],
        '<x-lazy::command.group>' => [
            ['name' => 'label', 'type' => 'string|null', 'default' => 'null', 'description' => 'Section heading displayed above the group items.'],
            ['name' => 'count', 'type' => 'bool', 'default' => 'true', 'description' => 'Displays a live count of matching items beside the group label.'],
        ],
        '<x-lazy::command.item>' => [
            ['name' => 'value', 'type' => 'string|null', 'default' => 'null', 'description' => 'Value emitted in lazy-command-select detail.'],
            ['name' => 'scope', 'type' => 'string|null', 'default' => 'null', 'description' => 'Scope key matched against active scope filter chips.'],
            ['name' => 'subtitle', 'type' => 'string|null', 'default' => 'null', 'description' => 'Inline muted secondary text (e.g. email or action context), also highlighted when matching.'],
            ['name' => 'meta', 'type' => 'string|null', 'default' => 'null', 'description' => 'Right-aligned count or status text displayed before kbd.'],
            ['name' => 'kbd', 'type' => 'string|null', 'default' => 'null', 'description' => 'Shortcut keycap badge aligned to the right.'],
            ['name' => 'keywords', 'type' => 'string|null', 'default' => 'null', 'description' => 'Extra hidden search terms matched during filtering.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the item as an anchor link instead of a button.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is set.'],
            ['name' => 'keepOpen', 'type' => 'bool', 'default' => 'false', 'description' => 'Keeps the modal open after clicking the item.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables interaction and keyboard selection.'],
        ],
    ],
    'slots' => [
        ['name' => 'trigger', 'description' => 'Optional element that opens the modal command palette on click.'],
        ['name' => 'scopesSlot', 'description' => 'Optional custom chip buttons appended to the scope filter bar.'],
        ['name' => 'default', 'description' => 'Place <x-lazy::command.group>, .item, .separator, and .empty here.'],
        ['name' => 'tree (item)', 'description' => 'Optional nested sub-items rendered with a vertical tree connector line under the item.'],
        ['name' => 'footer', 'description' => 'Optional custom footer bar replacing the default keyboard hint footer.'],
    ],
    'events' => [
        ['name' => 'lazy-command-open', 'detail' => '{ id }', 'description' => 'Dispatched when the modal command palette opens.'],
        ['name' => 'lazy-command-search', 'detail' => '{ id, query, scopes }', 'description' => 'Dispatched whenever the search query changes.'],
        ['name' => 'lazy-command-select', 'detail' => '{ id, value, label, item }', 'description' => 'Dispatched when a command item is clicked or activated with Enter.'],
        ['name' => 'lazy-command-close', 'detail' => '{ id }', 'description' => 'Dispatched when the modal command palette closes.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyCommand)',
        'description' => 'Control command palettes programmatically, switch scope filters, or inject dynamic async search results.',
        'methods' => [
            ['name' => 'open', 'signature' => '(id)', 'description' => 'Opens a modal command palette and focuses the search input.'],
            ['name' => 'close', 'signature' => '(id)', 'description' => 'Closes an open modal command palette.'],
            ['name' => 'toggle', 'signature' => '(id)', 'description' => 'Toggles the modal command palette open/closed.'],
            ['name' => 'setQuery', 'signature' => '(id, query)', 'description' => 'Sets the search query programmatically and updates filtering + highlights.'],
            ['name' => 'setScope', 'signature' => '(id, scope)', 'description' => 'Activates a scope filter chip (or pass null to clear).'],
            ['name' => 'setResults', 'signature' => '(id, groupsOrItems)', 'description' => 'Replaces the results list dynamically from JSON/async responses.'],
        ],
        'example' => <<<'JS'
// Open palette & pre-filter by scope/query
LazyCommand.open('global-command');
LazyCommand.setScope('global-command', 'users');
LazyCommand.setQuery('global-command', 'alya');

// Listen for item selection
document.getElementById('global-command').addEventListener('lazy-command-select', (e) => {
    console.log('Selected:', e.detail.value, e.detail.label);
});
JS,
    ],
];
