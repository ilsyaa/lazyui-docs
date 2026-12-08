<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/toast/index.blade.php' => 'Root <x-lazy::toast> viewport container and Laravel session flash serializer.',
        'resources/js/lazy/components/toast.js' => 'window.LazyToast API, fluent toast handles, swipe-to-dismiss, FLIP stack reflow, progress timer, and Livewire/flash listeners.',
        'resources/css/lazy/components/toast.css' => 'Position placement anchors, semantic status badge tints, and duration progress bar styles.',
    ],
    'presets' => [],
    'props' => [
        '<x-lazy::toast>' => [
            [
                'name' => 'position',
                'type' => "'top-left'|'top-center'|'top-right'|'bottom-left'|'bottom-center'|'bottom-right'",
                'default' => "'bottom-right'",
                'description' => 'Viewport corner or center edge where toast notifications stack.',
            ],
            [
                'name' => 'duration',
                'type' => 'int',
                'default' => '4000',
                'description' => 'Default auto-dismiss timeout in milliseconds (0 disables auto-dismiss).',
            ],
            [
                'name' => 'max',
                'type' => 'int',
                'default' => '4',
                'description' => 'Maximum number of simultaneously visible toasts; oldest toasts dismiss automatically when exceeded.',
            ],
            [
                'name' => 'flash',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Automatically reads and renders Laravel session flash keys (lazy-toast, lazy-toast-success, lazy-toast-error, lazy-toast-warning, lazy-toast-info).',
            ],
            [
                'name' => 'pauseOnHover',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Pauses the auto-dismiss timer and progress bar while the pointer hovers over a toast.',
            ],
        ],
    ],
    'slots' => [],
    'events' => [
        [
            'name' => 'lazy-toast',
            'detail' => 'ToastOptions | [ToastOptions]',
            'description' => 'Window event listener for Livewire/JS interop ($this->dispatch("lazy-toast", title: "Saved!", description: "...", variant: "success")).',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyToast)',
        'description' => 'Global notification manager returning a fluent toast handle ({ id, update, success, error, warning, info, dismiss }). Methods accept a string title or ToastOptions ({ id, title, description, variant, duration, dismissible, action: { label, onClick, dismiss? } }), plus an optional second argument as an options object or numeric duration in ms.',
        'methods' => [
            [
                'name' => 'show',
                'signature' => '(input: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Displays a toast notification (or updates it in place if an active toast shares the same id) and returns a fluent handle.',
            ],
            [
                'name' => 'success',
                'signature' => '(title: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Shorthand for show() with variant: "success".',
            ],
            [
                'name' => 'error',
                'signature' => '(title: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Shorthand for show() with variant: "danger".',
            ],
            [
                'name' => 'warning',
                'signature' => '(title: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Shorthand for show() with variant: "warning".',
            ],
            [
                'name' => 'info',
                'signature' => '(title: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Shorthand for show() with variant: "info".',
            ],
            [
                'name' => 'loading',
                'signature' => '(title: string | ToastOptions, extra?: ToastOptions | number) => ToastHandle',
                'description' => 'Displays a persistent, non-dismissible spinner toast (duration: 0, dismissible: false) that can later transition via handle.success(), handle.error(), handle.warning(), handle.info(), handle.update(), or handle.dismiss().',
            ],
            [
                'name' => 'promise',
                'signature' => '(promiseOrFn: Promise | Function, messages?: { loading?, success?, error? }) => Promise',
                'description' => 'Shows a loading toast and automatically updates it to success or error when the promise resolves or rejects; success and error accept strings or functions.',
            ],
            [
                'name' => 'update',
                'signature' => '(id: string, patch: ToastOptions) => void',
                'description' => 'Updates an active toast in place with FLIP stack animation and resets its countdown timer.',
            ],
            [
                'name' => 'dismiss',
                'signature' => '(id?: string | null, immediate?: boolean) => void',
                'description' => 'Dismisses the toast matching id, or the newest active toast when omitted.',
            ],
            [
                'name' => 'clear',
                'signature' => '() => void',
                'description' => 'Immediately dismisses all currently active toasts.',
            ],
            [
                'name' => 'setPosition',
                'signature' => '(position: string) => void',
                'description' => 'Dynamically updates the toast container position at runtime.',
            ],
        ],
        'example' => <<<'JS'
// Basic notifications
LazyToast.success('Saved changes', { description: 'Workspace settings updated.' });
LazyToast.info('Quick notice', 1500);

// Fluent loading handle
const toast = LazyToast.loading('Deploying build...');
try {
    await fetch('/api/deploy', { method: 'POST' });
    toast.success('Deployed!', { description: 'Release is live.' });
} catch {
    toast.error('Deploy failed', { description: 'Please retry.' });
}

// Promise wrapper
await LazyToast.promise(fetch('/api/sync'), {
    loading: 'Syncing repository...',
    success: 'Repository synced',
    error: 'Sync failed',
});
JS,
    ],
    'notes' => [
        [
            'title' => 'Root Layout Setup & Auto-Container',
            'body' => 'Place <x-lazy::toast /> once in your root layout to set default position, duration, max, pauseOnHover, and enable Laravel session flashes. If omitted, LazyToast creates a fallback container on document.body automatically.',
        ],
        [
            'title' => 'Laravel Session Flash Keys',
            'body' => 'Flash messages from controllers using lazy-toast (string or array), lazy-toast-success, lazy-toast-error, lazy-toast-warning, or lazy-toast-info. Flashes are consumed on DOMContentLoaded and livewire:navigated.',
        ],
        [
            'title' => 'Swipe-to-Dismiss & FLIP Stack Reflow',
            'body' => 'Dismissible toasts support horizontal pointer drag (>72px) to dismiss, while remaining items smoothly animate into their new vertical positions using FLIP spring physics.',
        ],
        [
            'title' => 'Livewire Dispatch Interop',
            'body' => 'Trigger toasts from Livewire components via $this->dispatch("lazy-toast", title: "Saved!", description: "Profile updated.", variant: "success").',
        ],
    ],
];
