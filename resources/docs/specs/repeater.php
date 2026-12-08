<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/repeater/index.blade.php' => 'Repeater container with label/hint/error, <template> cloning slot, min/max counter, and empty state.',
        'resources/views/lazy-components/repeater/item.blade.php' => 'Repeatable row card with sequential #N badge, move up/down, clone, remove, and optional collapse controls.',
        'resources/js/lazy/components/repeater.js' => 'Add, clone (preserving input/select values), remove, reorder, Laravel array re-indexing, and window.LazyRepeater API.',
    ],
    'props' => [
        '<x-lazy::repeater>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique ID used with window.LazyRepeater methods.'],
            ['name' => 'name', 'type' => 'string', 'default' => "'items'", 'description' => 'Base Laravel array name automatically re-indexed on every add/clone/remove/reorder (e.g. items[0][title]).'],
            ['name' => 'label', 'type' => 'string|null', 'default' => 'null', 'description' => 'Field group heading displayed above the repeater list.'],
            ['name' => 'hint', 'type' => 'string|null', 'default' => 'null', 'description' => 'Helper text aligned beside the label.'],
            ['name' => 'error', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Validation error message (auto-reads $errors->first($name)).'],
            ['name' => 'min', 'type' => 'int', 'default' => '0', 'description' => 'Minimum number of rows (disables Remove button when count <= min).'],
            ['name' => 'max', 'type' => 'int|null', 'default' => 'null', 'description' => 'Maximum number of rows (disables Add & Clone buttons when count >= max).'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'card'", 'description' => 'Row layout style: card (one card per row with header) or inline (compact flat rows ideal inside an existing <x-lazy::card>).'],
            ['name' => 'addLabel', 'type' => 'string', 'default' => "'Add item'", 'description' => 'Label for the bottom Add Row button.'],
            ['name' => 'emptyText', 'type' => 'string', 'default' => "'No items added yet.'", 'description' => 'Message displayed when the repeater has 0 rows.'],
            ['name' => 'reorderable', 'type' => 'bool', 'default' => 'true', 'description' => 'Shows Move Up and Move Down controls on each row.'],
            ['name' => 'cloneable', 'type' => 'bool', 'default' => 'true', 'description' => 'Shows the Duplicate/Clone control that copies live field values into a new row.'],
            ['name' => 'collapsible', 'type' => 'bool', 'default' => 'false', 'description' => 'Enables collapsing and expanding individual repeater rows.'],
        ],
        '<x-lazy::repeater.item>' => [
            ['name' => 'title', 'type' => 'string', 'default' => "'Item'", 'description' => 'Row header title displayed before the #N sequence badge.'],
            ['name' => 'index', 'type' => 'int|string', 'default' => "'__INDEX__'", 'description' => 'Row index (pass $loop->index for initial rows, omit or "__INDEX__" inside <x-slot:template>).'],
            ['name' => 'collapsed', 'type' => 'bool', 'default' => 'false', 'description' => 'Starts the row collapsed when collapsible is enabled.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Initial <x-lazy::repeater.item> rows rendered on page load (e.g. from old() or Eloquent).'],
        ['name' => 'template', 'description' => 'Blueprint <x-lazy::repeater.item> using __INDEX__ placeholders cloned when Add is clicked.'],
    ],
    'events' => [
        ['name' => 'lazy-repeater-add', 'detail' => '{ id, index, item }', 'description' => 'Dispatched when a new row is added from the template.'],
        ['name' => 'lazy-repeater-clone', 'detail' => '{ id, index, item }', 'description' => 'Dispatched when an existing row is duplicated.'],
        ['name' => 'lazy-repeater-remove', 'detail' => '{ id, index }', 'description' => 'Dispatched after a row is removed.'],
        ['name' => 'lazy-repeater-reorder', 'detail' => '{ id, from, to }', 'description' => 'Dispatched when a row is moved up or down.'],
        ['name' => 'lazy-repeater-change', 'detail' => '{ id, count }', 'description' => 'Dispatched on any structural change (add, clone, remove, reorder).'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyRepeater)',
        'description' => 'Programmatically add, clone, remove, reorder, or inspect row counts.',
        'methods' => [
            ['name' => 'add', 'signature' => '(id)', 'description' => 'Appends a new row from the template (respecting max).'],
            ['name' => 'clone', 'signature' => '(id, index)', 'description' => 'Duplicates the row at index along with its current input/select values.'],
            ['name' => 'remove', 'signature' => '(id, index)', 'description' => 'Removes the row at index (respecting min).'],
            ['name' => 'move', 'signature' => '(id, from, to)', 'description' => 'Moves a row and re-indexes all Laravel array input names.'],
            ['name' => 'count', 'signature' => '(id)', 'description' => 'Returns the current number of rows.'],
        ],
        'example' => <<<'JS'
// Add or clone a row programmatically
LazyRepeater.add('invoice-items');
LazyRepeater.clone('invoice-items', 0);

// Move first row to second position & read total count
LazyRepeater.move('invoice-items', 0, 1);
console.log(LazyRepeater.count('invoice-items'));

// Listen for structural changes (add, clone, remove, reorder)
document.getElementById('invoice-items').addEventListener('lazy-repeater-change', (e) => {
    console.log('Total rows:', e.detail.count);
});
JS,
    ],
];
