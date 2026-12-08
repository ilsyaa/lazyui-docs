<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/tabs/index.blade.php' => 'Root tabs container configuring variant (pill, underline, vertical), size, default active tab, URL hash sync, and localStorage persistence.',
        'resources/views/lazy-components/tabs/list.blade.php' => 'Accessible role="tablist" wrapper containing the animated sliding indicator and tab triggers.',
        'resources/views/lazy-components/tabs/tab.blade.php' => 'Individual role="tab" trigger supporting icons, count badges, disabled state, and route-link (href) mode.',
        'resources/views/lazy-components/tabs/panel.blade.php' => 'Accessible role="tabpanel" container toggled in sync with its matching tab name.',
        'resources/js/lazy/components/tabs.js' => 'Tab switching engine, ResizeObserver-tracked sliding indicator, keyboard navigation, hash/localStorage persistence, and window.LazyTabs API.',
        'resources/css/lazy/components/tabs.css' => 'Hidden tablist scrollbar rules, adaptive surface indicator shadows/borders, and reduced-motion transitions.',
    ],
    'props' => [
        '<x-lazy::tabs>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique DOM id for resolving the container via LazyTabs.get(id). Auto-generated when omitted.'],
            ['name' => 'default', 'type' => 'string|null', 'default' => 'null', 'description' => 'Initial active tab name. Falls back to an explicitly active tab or the first enabled tab when omitted.'],
            ['name' => 'variant', 'type' => "'pill'|'underline'|'vertical'", 'default' => "'pill'", 'description' => 'Tab bar layout and active indicator style: segmented pill, bottom underline, or vertical sidebar.'],
            ['name' => 'size', 'type' => "'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Controls trigger height, horizontal padding, and label text size on horizontal tabs.'],
            ['name' => 'hash', 'type' => 'bool', 'default' => 'false', 'description' => 'Syncs the active tab name with the browser URL hash (#tab-name) using history.replaceState().'],
            ['name' => 'persist', 'type' => 'string|null', 'default' => 'null', 'description' => 'Saves and restores the last selected tab in localStorage under the key lazy_tabs_{persist}.'],
        ],
        '<x-lazy::tabs.tab>' => [
            ['name' => 'name', 'type' => 'string', 'default' => '(required)', 'description' => 'Unique identifier matching the name prop of its corresponding <x-lazy::tabs.panel>.'],
            ['name' => 'badge', 'type' => 'string|int|null', 'default' => 'null', 'description' => 'Optional compact count or status pill displayed to the right of the tab label.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Renders the tab as an <a> route link instead of toggling local panels.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is set for Livewire SPA navigation.'],
            ['name' => 'active', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the tab as active on initial render (especially useful in href route-link mode).'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables selection and keyboard focus on this tab (always renders a disabled <button>).'],
        ],
        '<x-lazy::tabs.panel>' => [
            ['name' => 'name', 'type' => 'string', 'default' => '(required)', 'description' => 'Panel identifier matching the corresponding <x-lazy::tabs.tab> name.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Contains <x-lazy::tabs.list> and <x-lazy::tabs.panel> on the root, tab triggers in <x-lazy::tabs.list>, label text in <x-lazy::tabs.tab>, or panel content in <x-lazy::tabs.panel>.'],
        ['name' => 'icon', 'description' => 'Optional leading icon slot on <x-lazy::tabs.tab> rendered to the left of the tab label (16×16px).'],
    ],
    'events' => [
        ['name' => 'lazy-tabs-change', 'detail' => '{ id: string, tab: string }', 'description' => 'Bubbles from the <x-lazy::tabs> container whenever the active tab changes, carrying the container DOM id and new tab name.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyTabs)',
        'description' => 'Programmatic helpers exposed on window for activating or inspecting the current tab.',
        'methods' => [
            ['name' => 'LazyTabs.get', 'signature' => '(id: string): TabsComponent|null', 'description' => 'Returns the TabsComponent instance (.select(name), .active(), .on("change", fn)).'],
            ['name' => 'tabs.select', 'signature' => '(name: string)', 'description' => 'Activates the tab and matching panel with the given name.'],
            ['name' => 'tabs.active', 'signature' => '(): string|null', 'description' => 'Returns the currently active tab name, or null if unavailable.'],
            ['name' => 'tabs.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ id, tab }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const tabs = LazyTabs.get('account-tabs');

if (tabs) {
    tabs.on('change', ({ tab }) => {
        console.log('Switched to:', tab);
    });

    tabs.select('security');
    console.log('Active tab:', tabs.active());
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Initial Active Tab Resolution',
            'body' => 'On mount, the initial tab resolves in priority order: URL #hash (when hash is enabled), localStorage lazy_tabs_{persist} (when persist is set), the default prop, a tab marked active, and finally the first enabled tab.',
        ],
        [
            'title' => 'Keyboard Navigation & Roving Tabindex',
            'body' => 'Horizontal tabs support ArrowLeft/ArrowRight and vertical tabs support ArrowUp/ArrowDown, plus Home and End. Non-link tabs activate automatically on focus while href link tabs move focus without triggering navigation.',
        ],
        [
            'title' => 'Route-Link Tabs',
            'body' => 'Pass href (and optionally navigate for wire:navigate) to turn tabs into server-routed navigation links while keeping the sliding indicator aligned to whichever tab has active set.',
        ],
        [
            'title' => 'Responsive Indicator & Nested Scrollbars',
            'body' => 'A ResizeObserver repositions the sliding indicator when the tab bar resizes, overflowed horizontal lists scroll the active tab into view, and showing a panel refreshes any nested [data-lazy-scroll] custom scrollbars.',
        ],
    ],
];
