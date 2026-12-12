<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/form/index.blade.php' => 'Main <x-lazy::form> wrapper with automatic @csrf, @method spoofing, validation error summary, AJAX/confirm attributes, and optional actions slot.',
        'resources/views/lazy-components/form/section.blade.php' => 'Sectioned layout sub-component <x-lazy::form.section> supporting stacked or 12-column aside settings headers.',
        'resources/views/lazy-components/form/grid.blade.php' => 'Responsive multi-column field layout <x-lazy::form.grid> (1 to 4 columns).',
        'resources/views/lazy-components/form/actions.blade.php' => 'Form footer action bar <x-lazy::form.actions> with alignment presets and optional top divider.',
        'resources/js/lazy/components/form.js' => 'Lifecycle event bus (lazy-form), built-in fetch AJAX submission, LazyAlert confirmation guard, safe deferred submit locking, Livewire commit unlock, and window.LazyForm API.',
        'resources/css/lazy/components/form.css' => 'Submitting state styling and visual feedback while a form is locked.',
    ],
    'props' => [
        '<x-lazy::form>' => [
            ['name' => 'method', 'type' => 'string', 'default' => "'POST'", 'description' => 'HTTP verb (GET, POST, PUT, PATCH, DELETE). Automatically uses POST with @method(...) spoofing for PUT, PATCH, and DELETE.'],
            ['name' => 'action', 'type' => '?string', 'default' => 'null', 'description' => 'Target URL or Laravel route. Omit when using Livewire wire:submit.'],
            ['name' => 'csrf', 'type' => 'bool', 'default' => 'true', 'description' => 'Automatically inserts @csrf for all non-GET forms.'],
            ['name' => 'files', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds enctype="multipart/form-data" for file upload forms.'],
            ['name' => 'ajax', 'type' => 'bool', 'default' => 'false', 'description' => 'Submits via fetch() with Accept: application/json (ignored on wire:submit Livewire forms), automatically navigates if response includes redirect, emits after-submit with parsed JSON, renders field-level errors by default on 422, and populates error-summary when enabled.'],
            ['name' => 'toast', 'type' => "bool|'input'|'summary'|'first'|'each'", 'default' => 'false', 'description' => "Connects ajax forms to LazyToast. Pass true or 'input' for loading/success toasts with inline input errors, 'summary' for a concise single-toast error count, 'first' to show only the first validation error, or 'each' to spawn one separate toast per specific error."],
            ['name' => 'novalidate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds the native novalidate attribute to bypass browser validation bubbles.'],
            ['name' => 'spacing', 'type' => "'none'|'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Vertical spacing applied between direct child elements inside the form.'],
            ['name' => 'preventDoubleSubmit', 'type' => 'bool', 'default' => 'true', 'description' => 'Blocks repeat submissions and safely disables submit buttons while a request is in flight.'],
            ['name' => 'disableOnSubmit', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables all interactive form controls (inputs, selects, textareas, buttons) while submitting, deferred so the payload still submits intact.'],
            ['name' => 'confirm', 'type' => '?string', 'default' => 'null', 'description' => 'Confirmation prompt shown before submitting. Uses window.LazyAlert.confirm when installed, falling back to window.confirm.'],
            ['name' => 'confirmTitle', 'type' => '?string', 'default' => 'null', 'description' => 'Optional dialog heading when LazyAlert confirmation is shown.'],
            ['name' => 'confirmVariant', 'type' => '?string', 'default' => 'null', 'description' => "Optional LazyAlert variant (default, danger, warning, info, success). Defaults to 'danger' for DELETE forms."],
            ['name' => 'errorSummary', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders an alert banner listing all validation errors from $errors (and dynamically displays AJAX 422 errors).'],
            ['name' => 'errorTitle', 'type' => 'string', 'default' => "'Please fix the following errors:'", 'description' => 'Heading displayed inside the validation error summary banner.'],
            ['name' => 'errorBag', 'type' => 'string', 'default' => "'default'", 'description' => 'Named Laravel MessageBag read by errorSummary on server-rendered responses.'],
        ],
        '<x-lazy::form.section>' => [
            ['name' => 'title', 'type' => '?string', 'default' => 'null', 'description' => 'Section heading text displayed above (or beside, with aside) the fields.'],
            ['name' => 'description', 'type' => '?string', 'default' => 'null', 'description' => 'Supporting description rendered beneath the section title.'],
            ['name' => 'aside', 'type' => 'bool', 'default' => 'false', 'description' => 'Switches to a responsive 12-column settings layout (4-column header beside 8-column fields on md+ screens).'],
            ['name' => 'divided', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds a bottom border divider between consecutive sections (omitted on the last section).'],
        ],
        '<x-lazy::form.grid>' => [
            ['name' => 'cols', 'type' => 'int|string', 'default' => '2', 'description' => 'Responsive column count: 1, 2, 3, or 4 columns.'],
            ['name' => 'gap', 'type' => "'sm'|'md'|'lg'", 'default' => "'md'", 'description' => 'Grid spacing between columns and rows (gap-3, gap-4, or gap-6).'],
        ],
        '<x-lazy::form.actions>' => [
            ['name' => 'align', 'type' => "'start'|'center'|'end'|'between'", 'default' => "'end'", 'description' => 'Horizontal flex justification for action buttons and status text.'],
            ['name' => 'divided', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds a subtle top border and padding above the action bar.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Form fields, sections, grids, or action buttons inside <x-lazy::form> and its layout sub-components.'],
        ['name' => 'actions', 'description' => 'Optional footer shortcut slot on <x-lazy::form>, rendered inside a right-aligned flex container.'],
        ['name' => 'header', 'description' => 'Custom header markup inside <x-lazy::form.section> that replaces the default title and description block.'],
    ],
    'events' => [
        [
            'name' => 'lazy-form (before-submit)',
            'detail' => '{ type, id, form, submitter, submitterName, intent, method, action, event, formData }',
            'description' => 'Cancelable CustomEvent fired before confirmation and locking. Call event.preventDefault() or return false from form.on("before-submit", fn) to abort submission.',
        ],
        [
            'name' => 'lazy-form (cancelled)',
            'detail' => '{ type, id, form, submitter, submitterName, intent, method, action, reason }',
            'description' => "Fired when submission is cancelled by a before-submit listener (reason: 'before-submit') or when the user dismisses the confirm prompt (reason: 'confirm').",
        ],
        [
            'name' => 'lazy-form (submitting)',
            'detail' => '{ type, id, form, submitter, submitterName, intent, method, action, event, formData, finish, reset }',
            'description' => 'Fired right as submission starts and controls lock. Call detail.event.preventDefault() to run a custom async handler, then call detail.finish(options) when complete.',
        ],
        [
            'name' => 'lazy-form (after-submit)',
            'detail' => '{ type, id, form, submitter, submitterName, intent, method, action, status, httpStatus, response, errors, error }',
            'description' => 'Fired after an ajax fetch completes, a Livewire commit finishes, or finish() is invoked manually.',
        ],
        [
            'name' => 'lazy-form (reset)',
            'detail' => '{ type, id, form, submitter, submitterName, intent, method, action, reason? }',
            'description' => "Fired when form.reset() unlocks the form or when a native HTML reset button is triggered (reason: 'native-reset').",
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyForm)',
        'description' => 'Resolve a form handle with LazyForm.get(id) to subscribe to lifecycle events and programmatically finish or unlock forms.',
        'methods' => [
            ['name' => 'LazyForm.get', 'signature' => '(target: string|HTMLFormElement): FormHandle|null', 'description' => 'Returns a handle ({ element, on, off, finish, reset }) bound to the resolved <form> element, or null if not found.'],
            ['name' => 'LazyForm.resetAll', 'signature' => '(): void', 'description' => 'Silently unlocks every submitting LazyUI form on the page (automatically run on pageshow and Livewire navigation).'],
            ['name' => 'form.on', 'signature' => '(typeOrHandler, maybeHandler?): () => void', 'description' => 'Listens to all lazy-form events via (type, detail, customEvent) or a specific lifecycle type via (detail, customEvent). Returns an unsubscribe function.'],
            ['name' => 'form.off', 'signature' => '(typeOrHandler, maybeHandler?): void', 'description' => 'Removes a previously registered listener from the form handle.'],
            ['name' => 'form.finish', 'signature' => '(options?: { status?, httpStatus?, response?, errors?, error? }): FormHandle', 'description' => 'Unlocks the form controls and dispatches the after-submit lifecycle event.'],
            ['name' => 'form.reset', 'signature' => '(): FormHandle', 'description' => 'Unlocks controls, clears submitter mirrors, and dispatches the reset event.'],
        ],
        'example' => <<<'JS'
const form = LazyForm.get('post-editor-form');
let toast = null;

if (form) {
    const off = form.on((type, detail) => {
        if (type === 'submitting') {
            toast = window.LazyToast?.loading(
                detail.intent === 'stay' ? 'Saving draft...' : 'Saving & exiting...',
            );
        }

        if (type === 'after-submit') {
            if (detail.status === 'success') {
                toast?.success(detail.response?.message || 'Saved.');
            } else {
                toast?.error(detail.error || 'Failed to save.');
            }
            toast = null;
        }

        if (type === 'cancelled') {
            window.LazyToast?.info('Action cancelled.');
        }
    });
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Three Submission Modes',
            'body' => 'Works as a Standard HTML Form (Mode 1, full browser submit/redirect with @csrf and @method spoofing), Built-in AJAX Form (Mode 2, add ajax for fetch JSON + automatic 422 error-summary), or Livewire Form (Mode 3, auto-detected via wire:submit without intercepting Livewire requests).',
        ],
        [
            'title' => 'Multi-Submit Buttons & Deferred Locking',
            'body' => 'When multiple submit buttons share a name (such as name="intent" with value="stay" or "exit"), form.js mirrors the clicked submitter into a hidden input and defers disabling controls via setTimeout(..., 0) so native browser FormData never drops the button intent or field values.',
        ],
        [
            'title' => 'Confirmation Guard with LazyAlert',
            'body' => 'Setting confirm prompts the user before submitting. If window.LazyAlert.confirm is available it renders a styled confirmation modal (defaulting confirmVariant to danger on DELETE forms); otherwise it falls back seamlessly to window.confirm.',
        ],
        [
            'title' => 'Automatic Recovery on Navigation & Livewire',
            'body' => 'Locked forms automatically restore on browser back/forward cache restore (pageshow), LazyUI navigation transitions, and Livewire commit succeed/fail hooks so controls never get stuck disabled.',
        ],
    ],
];
