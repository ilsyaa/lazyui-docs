<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/steps/index.blade.php' => 'Root stepper/wizard wrapper managing current step, orientation, variant, linear navigation, and validation mode.',
        'resources/views/lazy-components/steps/item.blade.php' => 'Step header indicator supporting default numbered circles, custom icons, bar progress style, and route links.',
        'resources/views/lazy-components/steps/panel.blade.php' => 'Step content panel automatically toggled and transitioned when switching wizard steps.',
        'resources/js/lazy/components/steps.js' => 'Interactive wizard controller with HTML5 required validation, async onBeforeChange guards, and window.LazySteps API.',
    ],
    'props' => [
        '<x-lazy::steps>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique ID used with window.LazySteps methods and onBeforeChange guards.'],
            ['name' => 'current', 'type' => 'int', 'default' => '1', 'description' => 'Initial active step number (1-based).'],
            ['name' => 'orientation', 'type' => 'string', 'default' => "'horizontal'", 'description' => 'Layout direction: horizontal (stacks on mobile) or vertical.'],
            ['name' => 'variant', 'type' => 'string', 'default' => "'default'", 'description' => 'Visual style: default, chevron, bar, centered, icon-bar, detailed, or cards.'],
            ['name' => 'linear', 'type' => 'bool', 'default' => 'true', 'description' => 'When true, users cannot jump ahead past the next step by clicking step headers.'],
            ['name' => 'validate', 'type' => 'bool', 'default' => 'true', 'description' => 'Automatically validates HTML5 required/constraint fields inside the active panel before advancing.'],
        ],
        '<x-lazy::steps.item>' => [
            ['name' => 'step', 'type' => 'int|null', 'default' => 'auto', 'description' => '1-based step number (auto-assigned sequentially when omitted).'],
            ['name' => 'title', 'type' => 'string|null', 'default' => 'null', 'description' => 'Step label displayed beside or below the indicator.'],
            ['name' => 'description', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional helper text describing the step.'],
            ['name' => 'status', 'type' => 'string', 'default' => "'auto'", 'description' => 'Override status: auto, complete, current, upcoming, or error.'],
            ['name' => 'href', 'type' => 'string|null', 'default' => 'null', 'description' => 'Optional link URL for route-based steppers.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate when href is set.'],
        ],
        '<x-lazy::steps.panel>' => [
            ['name' => 'step', 'type' => 'int', 'default' => 'required', 'description' => 'Step number this panel belongs to.'],
        ],
    ],
    'slots' => [
        ['name' => 'default', 'description' => 'Place <x-lazy::steps.item> entries here.'],
        ['name' => 'panels', 'description' => 'Optional slot containing <x-lazy::steps.panel> views for interactive multi-step wizards.'],
        ['name' => 'icon (item)', 'description' => 'Optional custom SVG icon replacing the step number.'],
    ],
    'events' => [
        ['name' => 'lazy-steps-change', 'detail' => '{ id, step, previous, direction }', 'description' => 'Dispatched on the root element whenever the active step changes.'],
        ['name' => 'lazy-steps-invalid', 'detail' => '{ id, step }', 'description' => 'Dispatched when advancing is blocked by invalid required fields in the current panel.'],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazySteps)',
        'description' => 'Control multi-step wizards programmatically, register async before-change guards, and update step statuses dynamically.',
        'methods' => [
            ['name' => 'next', 'signature' => '(id)', 'description' => 'Advances one step after running HTML5 validation and onBeforeChange guards.'],
            ['name' => 'prev', 'signature' => '(id)', 'description' => 'Returns to the previous step.'],
            ['name' => 'go', 'signature' => '(id, step)', 'description' => 'Navigates to a specific 1-based step number.'],
            ['name' => 'onBeforeChange', 'signature' => '(id, async ({ from, to, direction }) => boolean)', 'description' => 'Registers a sync or async guard; return false to block navigation.'],
            ['name' => 'setStatus', 'signature' => '(id, step, status)', 'description' => 'Overrides a step status (complete, current, upcoming, error, or auto).'],
            ['name' => 'get', 'signature' => '(id)', 'description' => 'Returns { current, total } for the stepper instance.'],
        ],
        'example' => <<<'JS'
// Async server-side guard before advancing from step 1
LazySteps.onBeforeChange('onboarding-wizard', async ({ from, direction }) => {
    if (direction === 'next' && from === 1) {
        const res = await fetch('/api/check-email');
        if (!res.ok) {
            LazySteps.setStatus('onboarding-wizard', 1, 'error');
            return false;
        }
    }
    return true;
});

// Navigate programmatically
LazySteps.next('onboarding-wizard');
JS,
    ],
    'notes' => [
        [
            'title' => 'Declarative Wizard Buttons',
            'body' => 'Add data-lazy-steps-next, data-lazy-steps-prev, or data-lazy-steps-go="2" to any button inside <x-lazy::steps> to navigate without writing custom click handlers.',
        ],
    ],
];
