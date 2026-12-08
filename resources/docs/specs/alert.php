<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/alert/index.blade.php' => 'Optional declarative <x-lazy::alert> native <dialog> template with trigger, icon, and custom action slots.',
        'resources/js/lazy/components/alert.js' => 'Promise-based window.LazyAlert API, dynamic alert builder, spring animations, attention shake, and wire:navigate cleanup.',
        'resources/css/lazy/components/alert.css' => 'Adaptive desktop modal / mobile bottom-sheet styles, backdrop transitions, and semantic ambient tint rules.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::alert>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Unique <dialog> ID used by data-lazy-alert-open, LazyAlert.open(id), and LazyAlert.close(id). Auto-generated if omitted.',
            ],
            [
                'name' => 'variant',
                'type' => "'default'|'info'|'success'|'warning'|'danger'",
                'default' => "'default'",
                'description' => 'Controls the hero icon badge styling, subtle top ambient tint, confirm button color, and entrance animation.',
            ],
            [
                'name' => 'title',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Primary alert heading text (wired to aria-labelledby).',
            ],
            [
                'name' => 'description',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Supporting body copy displayed beneath the title (wired to aria-describedby).',
            ],
            [
                'name' => 'confirmText',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Primary confirmation button label (data-lazy-alert-confirm). Renders side-by-side with cancelText when both are set and no custom actions slot is provided.',
            ],
            [
                'name' => 'cancelText',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Dismiss/cancel button label (data-lazy-alert-close).',
            ],
            [
                'name' => 'persistent',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Blocks dismissal on backdrop click or Escape key and triggers an attention focus animation on the card.',
            ],
            [
                'name' => 'open',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Automatically opens the declarative alert on initial page load and livewire:navigated.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'trigger',
            'description' => 'Optional trigger wrapper; clicking it opens the alert via data-lazy-alert-open.',
        ],
        [
            'name' => 'icon',
            'description' => 'Custom SVG/icon markup rendered inside the circular hero badge instead of the default variant icon.',
        ],
        [
            'name' => 'actions',
            'description' => 'Custom stacked action buttons placed in the alert footer instead of the default confirmText/cancelText buttons.',
        ],
        [
            'name' => 'default',
            'description' => 'Fallback custom footer action content used when the actions slot is not provided.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-alert-opened',
            'detail' => '{ id: string }',
            'description' => 'Fired on the <dialog> element after the open animation completes.',
        ],
        [
            'name' => 'lazy-alert-closed',
            'detail' => '{ id: string }',
            'description' => 'Fired on the <dialog> element after the alert closes and scroll lock is released.',
        ],
        [
            'name' => 'lazy-alert-confirmed',
            'detail' => '{ id: string }',
            'description' => 'Fired on a declarative <x-lazy::alert> when its [data-lazy-alert-confirm] button is clicked before closing.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyAlert)',
        'description' => 'Zero-component Promise API for dynamic alerts, confirmations, and multi-action sheets, plus programmatic open/close control for declarative <x-lazy::alert> elements. Options support { title, description, variant, confirmText, cancelText, confirmVariant, actions, persistent, icon, defaultCancelResult }.',
        'methods' => [
            [
                'name' => 'confirm',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a two-button confirmation dialog (Confirm / Cancel) resolving to true when confirmed or false when dismissed.',
            ],
            [
                'name' => 'danger',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Shorthand for confirm() with variant: "danger" and confirmText: "Delete" for destructive actions.',
            ],
            [
                'name' => 'choose',
                'signature' => '(options: AlertOptions) => Promise<any | null>',
                'description' => 'Displays stacked action choices (actions: [{ label, value, variant? }]) with an optional cancel button, resolving to the chosen value or null.',
            ],
            [
                'name' => 'fire',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a generic dynamic alert defaulting to a single "Ok" confirm button.',
            ],
            [
                'name' => 'error',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a single-button danger status alert with an "Ok" dismiss button.',
            ],
            [
                'name' => 'warning',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a single-button warning status alert with an "Ok" dismiss button.',
            ],
            [
                'name' => 'success',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a single-button success status alert with an "Ok" dismiss button.',
            ],
            [
                'name' => 'info',
                'signature' => '(options: string | AlertOptions) => Promise<boolean>',
                'description' => 'Displays a single-button info status alert with an "Ok" dismiss button.',
            ],
            [
                'name' => 'open',
                'signature' => '(id: string) => void',
                'description' => 'Programmatically opens a declarative <x-lazy::alert> by its DOM id.',
            ],
            [
                'name' => 'close',
                'signature' => '(id?: string | null) => void',
                'description' => 'Closes the alert with the given id, or the most recently opened alert when omitted.',
            ],
            [
                'name' => 'closeAll',
                'signature' => '() => void',
                'description' => 'Immediately closes all currently open alerts without exit animation.',
            ],
        ],
        'example' => <<<'JS'
// Destructive confirmation
const confirmed = await LazyAlert.danger({
    title: 'Delete project?',
    description: 'All deployments and environment variables will be permanently removed.',
    confirmText: 'Delete Project',
    cancelText: 'Cancel',
});

if (confirmed) {
    // Perform deletion
}

// Multi-action choice sheet
const method = await LazyAlert.choose({
    title: 'Verification Code',
    description: 'Choose how you want to receive a new code.',
    actions: [
        { label: 'Text message', value: 'sms' },
        { label: 'Call my number', value: 'call' },
    ],
    cancelText: 'Cancel',
});

// Status alerts & declarative control
await LazyAlert.success({ title: 'Saved', description: 'Changes have been applied.' });
LazyAlert.open('declarative-alert-demo');
JS,
    ],
    'notes' => [
        [
            'title' => 'Responsive Desktop Modal & Mobile Sheet',
            'body' => 'Alerts automatically render as centered modals on desktop viewports and slide up as bottom sheets with a top handle indicator on viewports below 640px.',
        ],
        [
            'title' => 'Persistent Attention Focus',
            'body' => 'When persistent is enabled, pressing Escape or clicking the backdrop keeps the alert open, focuses the primary button, and plays an attention pulse or shake animation.',
        ],
        [
            'title' => 'Declarative HTML Triggers',
            'body' => 'Use data-lazy-alert-open="alert-id" on any element to open a declarative alert, data-lazy-alert-close to dismiss it, and data-lazy-alert-confirm to emit lazy-alert-confirmed and close.',
        ],
        [
            'title' => 'Livewire wire:navigate Cleanup',
            'body' => 'All active alerts are closed immediately and body scroll lock is released on livewire:navigating. Dynamic <dialog> elements are automatically removed from the DOM once closed.',
        ],
    ],
];
