<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/accordion/index.blade.php' => 'Accordion container handling variant layout (default, separated, ghost), single/multiple mode, and shared icon configuration.',
        'resources/views/lazy-components/accordion/item.blade.php' => 'Collapsible item template with accessible button trigger, optional icon/heading slots, and inert-managed panel region.',
        'resources/js/lazy/components/accordion.js' => 'Delegated click/keyboard controller, single-open enforcement, CustomEvent emitter, and window.LazyAccordion API.',
        'resources/css/lazy/components/accordion.css' => '60fps grid-template-rows panel expansion, chevron/plus indicator animations, and reduced-motion overrides.',
    ],
    'props' => [
        '<x-lazy::accordion>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique DOM id for resolving the container via LazyAccordion.get(id). Auto-generated when omitted.'],
            ['name' => 'variant', 'type' => "'default'|'separated'|'ghost'", 'default' => "'default'", 'description' => 'Container presentation: default (unified card), separated (individual cards), or ghost (borderless dividers).'],
            ['name' => 'multiple', 'type' => 'bool', 'default' => 'false', 'description' => 'Allow multiple accordion items to stay expanded simultaneously instead of closing siblings.'],
            ['name' => 'iconType', 'type' => "'chevron'|'plus'", 'default' => "'chevron'", 'description' => 'Toggle indicator style rendered on each item trigger (rotating chevron or morphing plus/minus).'],
            ['name' => 'iconPosition', 'type' => "'right'|'left'", 'default' => "'right'", 'description' => 'Placement of the toggle indicator inside each item trigger.'],
        ],
        '<x-lazy::accordion.item>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique DOM id for targeting this item via accordion.open(itemId), close(itemId), or toggle(itemId). Auto-generated when omitted.'],
            ['name' => 'title', 'type' => 'string|null', 'default' => 'null', 'description' => 'Primary heading text displayed inside the trigger button.'],
            ['name' => 'description', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional secondary subtitle rendered below the title.'],
            ['name' => 'open', 'type' => 'bool', 'default' => 'false', 'description' => 'Render the item expanded initially during SSR.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disable the trigger button and prevent expanding or collapsing this item.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'List of <x-lazy::accordion.item> elements on the container, or collapsible body content inside each item.'],
        ['name' => 'icon', 'description' => 'Optional leading icon slot on <x-lazy::accordion.item> rendered to the left of the title (16×16px).'],
        ['name' => 'heading', 'description' => 'Optional custom heading slot on <x-lazy::accordion.item> that replaces the default title and description markup.'],
    ],
    'events' => [
        ['name' => 'lazy-accordion-opened', 'detail' => '{ id: string }', 'description' => 'Bubbles from the <x-lazy::accordion> container when an item opens, carrying the opened item DOM id.'],
        ['name' => 'lazy-accordion-closed', 'detail' => '{ id: string }', 'description' => 'Bubbles from the <x-lazy::accordion> container when an item closes, carrying the closed item DOM id.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyAccordion)',
        'description' => 'Programmatic helpers exposed on window for opening, closing, and toggling accordion items.',
        'methods' => [
            ['name' => 'LazyAccordion.get', 'signature' => '(accordionId: string): AccordionComponent|null', 'description' => 'Returns the AccordionComponent instance (.open(itemId), .close(itemId), .toggle(itemId), .openAll(), .closeAll(), .on("opened"|"closed", fn)).'],
            ['name' => 'accordion.open', 'signature' => '(itemId: string)', 'description' => 'Opens the item with the given DOM id (closes open siblings when multiple is false).'],
            ['name' => 'accordion.close', 'signature' => '(itemId: string)', 'description' => 'Closes the item with the given DOM id.'],
            ['name' => 'accordion.toggle', 'signature' => '(itemId: string)', 'description' => 'Toggles the open/closed state of the item with the given DOM id.'],
            ['name' => 'accordion.openAll', 'signature' => '()', 'description' => 'Expands all non-disabled items inside the accordion (only effective when multiple is enabled).'],
            ['name' => 'accordion.closeAll', 'signature' => '()', 'description' => 'Collapses all currently open items inside the accordion.'],
            ['name' => 'accordion.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to opened or closed events ({ id }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const accordion = LazyAccordion.get('settings-accordion');

if (accordion) {
    accordion.on('opened', ({ id }) => console.log('Opened item:', id));
    accordion.on('closed', ({ id }) => console.log('Closed item:', id));

    accordion.open('faq-billing');
    accordion.toggle('faq-security');
    accordion.openAll();
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Single vs. Multiple Mode',
            'body' => 'By default, expanding an item automatically collapses any other open sibling. Add the multiple attribute to allow several panels to stay open concurrently and to enable accordion.openAll().',
        ],
        [
            'title' => 'Keyboard Navigation',
            'body' => 'Trigger buttons support ArrowDown, ArrowUp, Home, and End to move focus across enabled items with wrap-around navigation, skipping disabled triggers automatically.',
        ],
        [
            'title' => 'Accessibility & Inert Panels',
            'body' => 'Collapsed panels apply the native inert attribute so hidden links and inputs are removed from the tab order. Height transitions use CSS grid-template-rows and disable automatically under prefers-reduced-motion: reduce.',
        ],
        [
            'title' => 'Livewire wire:navigate Ready',
            'body' => 'All click and keyboard handlers are delegated through LazyUI.on, so dynamically swapped accordions work immediately without manual re-initialization.',
        ],
    ],
];
