<?php

return [
    'categories' => [
        'display' => [
            'accordion' => [
                'title' => 'Accordion',
                'description' => 'Collapsible stacked panels with smooth height animation, single/multiple modes, grouped/separated/ghost variants, and keyboard navigation.',
                'component' => '<x-lazy::accordion>',
            ],
            'avatar' => [
                'title' => 'Avatar',
                'description' => 'User profile avatar with automatic initials fallback, image error handling, semantic status indicators, sizes, shapes, and stacked avatar groups.',
                'component' => '<x-lazy::avatar>',
            ],
            'badge' => [
                'title' => 'Badge',
                'description' => 'Compact status and category label supporting semantic variants, soft/solid/outline appearances, status dots, icons, links, and removable tags.',
                'component' => '<x-lazy::badge>',
            ],
            'breadcrumb' => [
                'title' => 'Breadcrumb',
                'description' => 'Hierarchical page navigation with chevron, slash, dot, or arrow separators, icon support, and wire:navigate integration.',
                'component' => '<x-lazy::breadcrumb>',
            ],
            'button' => [
                'title' => 'Button',
                'description' => 'Versatile interactive button supporting semantic variants, sizes, pill shapes, icons, loading states, links, and button groups.',
                'component' => '<x-lazy::button>',
            ],
            'callout' => [
                'title' => 'Callout',
                'description' => 'Inline static banner for notices, tips, warnings, and errors with soft/outline/bar appearances, actions slot, and dismiss support.',
                'component' => '<x-lazy::callout>',
            ],
            'card' => [
                'title' => 'Card',
                'description' => 'Adaptive content card supporting headers, footers, flexible padding, and composable sub-components.',
                'component' => '<x-lazy::card>',
            ],
            'pagination' => [
                'title' => 'Pagination',
                'description' => 'Adaptive pagination component supporting Laravel LengthAwarePaginator/Paginator, manual counts, wire:navigate, and Livewire WithPagination.',
                'component' => '<x-lazy::pagination>',
            ],
            'stat' => [
                'title' => 'Stat',
                'description' => 'Dashboard KPI metric card with auto-detected trend delta, semantic icon badge, footer slot, link support, and responsive stat.group grid.',
                'component' => '<x-lazy::stat>',
            ],
            'steps' => [
                'title' => 'Steps',
                'description' => 'Multi-step progress indicator and interactive wizard supporting horizontal/vertical/bar variants, per-step required validation, async guards, and LazySteps JS API.',
                'component' => '<x-lazy::steps>',
            ],
            'table' => [
                'title' => 'Table',
                'description' => 'Lightweight zero-JS HTML table with composable sub-components, striped/bordered/compact density, sticky headers, empty state, and pagination footer.',
                'component' => '<x-lazy::table>',
            ],
            'tabs' => [
                'title' => 'Tabs',
                'description' => 'Tab component with 3 variants (pill, underline, vertical), Motion spring sliding active indicator, keyboard navigation, and route-link support.',
                'component' => '<x-lazy::tabs>',
            ],
            'timeline' => [
                'title' => 'Timeline',
                'description' => 'Zero-JS vertical activity log and audit feed with semantic status dots, custom icons, timestamps, dashed/solid connectors, and rich body slots.',
                'component' => '<x-lazy::timeline>',
            ],
        ],

        'input' => [
            'autocomplete' => [
                'title' => 'Autocomplete',
                'description' => 'Text input with automatic suggestions, matching word highlight, free-text mode, strict mode, multi-tag with commas (,), large datasets, and async remote search.',
                'component' => '<x-lazy::autocomplete>',
            ],
            'checkbox' => [
                'title' => 'Checkbox',
                'description' => 'Adaptive checkbox component with support for descriptions, indeterminate state, card variant, and checkbox groups.',
                'component' => '<x-lazy::checkbox>',
            ],
            'color-picker' => [
                'title' => 'Color Picker',
                'description' => 'Zero-dependency color picker component with a 2D HSV canvas, hue & alpha sliders, direct hex input, EyeDropper API, and preset swatches.',
                'component' => '<x-lazy::color-picker>',
            ],
            'date-picker' => [
                'title' => 'Date Picker',
                'description' => 'Zero-dependency date picker component with single, range, and multiple modes, quick month/year switcher, presets, and automatic ISO formatting.',
                'component' => '<x-lazy::date-picker>',
            ],
            'form' => [
                'title' => 'Form',
                'description' => 'Structured HTML form wrapper with Standard, AJAX, and Livewire modes, CSRF & method spoofing, Save & Stay / Save & Exit support, and layout sub-components.',
                'component' => '<x-lazy::form>',
            ],
            'input' => [
                'title' => 'Input',
                'description' => 'Versatile input component with label support, automatic validation, prefix/suffix, input groups, and built-in interactive controls.',
                'component' => '<x-lazy::input>',
            ],
            'number-input' => [
                'title' => 'Number Input',
                'description' => 'Numeric stepper input with split/stacked controls, hold-to-repeat, decimal precision math, min/max clamping, prefix/suffix, and LazyNumberInput JS API.',
                'component' => '<x-lazy::number-input>',
            ],
            'otp-input' => [
                'title' => 'OTP Input',
                'description' => 'Verification code and PIN input with auto-advance, full-code paste, separator groups, mask mode, and completion events.',
                'component' => '<x-lazy::otp-input>',
            ],
            'radio' => [
                'title' => 'Radio',
                'description' => 'Adaptive radio button and radio group component with description support, card variant, @aware prop inheritance, and zero-JS native behavior.',
                'component' => '<x-lazy::radio>',
            ],
            'repeater' => [
                'title' => 'Repeater',
                'description' => 'Dynamic form field repeater supporting add, clone with values, remove, reorder, min/max limits, collapsible rows, and automatic Laravel array name indexing.',
                'component' => '<x-lazy::repeater>',
            ],
            'select' => [
                'title' => 'Select',
                'description' => 'Unified select component supporting basic, native, searchable, multi-select chips, rich icon/image + description options, thousands-of-items datasets, and async remote search.',
                'component' => '<x-lazy::select>',
            ],
            'slider' => [
                'title' => 'Slider',
                'description' => 'Zero-dependency single-value and range slider component with pointer capture, marks, tooltips, and full keyboard accessibility.',
                'component' => '<x-lazy::slider>',
            ],
            'switch' => [
                'title' => 'Switch',
                'description' => 'Accessible zero-JS toggle switch component (role="switch") with label, description, left/right alignment, and card variant support.',
                'component' => '<x-lazy::switch>',
            ],
            'textarea' => [
                'title' => 'Textarea',
                'description' => 'Adaptive textarea component with auto-resize, character counter, clear/copy buttons, and an actions slot for prompts or comments.',
                'component' => '<x-lazy::textarea>',
            ],
            'time-picker' => [
                'title' => 'Time Picker',
                'description' => 'Zero-dependency time picker component with hour/minute/second columns, 24h & 12h formats, step intervals, min/max bounds, and quick presets.',
                'component' => '<x-lazy::time-picker>',
            ],
        ],

        'layout' => [
            'container' => [
                'title' => 'Layout Container',
                'description' => 'Responsive content wrapper with configurable max-width, auto-centering, and optional padding.',
                'component' => '<x-lazy::layout.container>',
            ],
            'nav' => [
                'title' => 'Layout Navigation',
                'description' => 'Vertical sidebar navigation component with group labels, badges, automatic icon sizing, and JavaScript-free collapsible submenus.',
                'component' => '<x-lazy::layout.nav>',
            ],
        ],

        'overlay' => [
            'alert' => [
                'title' => 'Alert',
                'description' => 'Zero-component alert & confirmation modal (LazyAlert.confirm / choose / error / success) that adapts to desktop and mobile bottom sheets.',
                'component' => '<x-lazy::alert>',
            ],
            'command' => [
                'title' => 'Command',
                'description' => 'Command palette (⌘K / Ctrl+K) and inline search with scope filter chips, live group counts, match highlighting, and async remote search.',
                'component' => '<x-lazy::command>',
            ],
            'context-menu' => [
                'title' => 'Context Menu',
                'description' => 'Right-click and mobile long-press menu with viewport-clamped pointer positioning, keyboard navigation, nested submenus, and multi-target row binding.',
                'component' => '<x-lazy::context-menu>',
            ],
            'dialog' => [
                'title' => 'Dialog',
                'description' => 'Centered modal dialog powered by native <dialog> with spring animations, optional header & footer, bare mode for advanced layouts, and automatic scrollable body.',
                'component' => '<x-lazy::dialog>',
            ],
            'dropdown' => [
                'title' => 'Dropdown',
                'description' => 'Floating action menu with viewport-aware positioning, keyboard navigation, shortcut keycaps, checkbox items, and nested submenus.',
                'component' => '<x-lazy::dropdown>',
            ],
            'popover' => [
                'title' => 'Popover',
                'description' => 'Floating panel for interactive content (filters, mini forms, profile cards) with click/hover triggers, 8 positioning directions, and an optional arrow.',
                'component' => '<x-lazy::popover>',
            ],
            'sheet' => [
                'title' => 'Sheet',
                'description' => 'Slide-over panel powered by native <dialog> with smooth spring animations, 4 edge directions, and full customization options.',
                'component' => '<x-lazy::sheet>',
            ],
            'toast' => [
                'title' => 'Toast',
                'description' => 'Non-blocking notifications with spring animations, a fluent handle for loading -> success/error, automatic Laravel session flash support, and Livewire dispatch.',
                'component' => '<x-lazy::toast>',
            ],
        ],

        'external' => [
            'chart' => [
                'title' => 'Chart',
                'description' => 'Adaptive ApexCharts wrapper that automatically syncs with LazyUI light/dark mode, surface tokens, and Default/Soft palettes.',
                'component' => '<x-lazy::chart>',
            ],
            'datatable' => [
                'title' => 'DataTable',
                'description' => 'DataTables.net integration styled with LazyUI semantic tokens, supporting dark/light modes, adaptive surface styles, CSR, and Laravel SSR Ajax.',
                'component' => '<x-lazy::datatable>',
            ],
            'filepond' => [
                'title' => 'FilePond',
                'description' => 'FilePond-based file upload component with image preview, type & size validation, drag-and-drop reordering, existing files + baseUrl, Livewire wire:model, and Direct R2/S3 Presigned URLs.',
                'component' => '<x-lazy::filepond>',
            ],
            'tiptap' => [
                'title' => 'Tiptap (Rich Editor)',
                'description' => 'Headless Tiptap v3 rich text editor with Simple Editor UI, PHP-controlled tools & extensions, inline Image Upload/URL blocks, server-side HTML sanitizer, and Livewire wire:model sync.',
                'component' => '<x-lazy::tiptap>',
            ],
            'tiptap-document' => [
                'title' => 'Tiptap Document',
                'description' => 'Open-source Word / Google Docs-style A4/Letter document editor with Zoom, Font Family/Size/Color, Document Settings, Headers & Footers, Split Preview, DOCX Import/Export, and PDF Print.',
                'component' => '<x-lazy::tiptap-document>',
            ],
        ],
    ],
];
