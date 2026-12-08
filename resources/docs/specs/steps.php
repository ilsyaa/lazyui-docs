<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/steps/index.blade.php' => 'Root stepper/wizard wrapper managing current step, orientation, variant, linear navigation, and validation mode.',
        'resources/views/lazy-components/steps/item.blade.php' => 'Step header indicator supporting default numbered circles, custom icons, bar progress style, and route links.',
        'resources/views/lazy-components/steps/panel.blade.php' => 'Step content panel automatically toggled and transitioned when switching wizard steps.',
        'resources/js/lazy/components/steps.js' => 'Interactive wizard controller with HTML5 required validation, async before-change guards via .on(), and window.LazySteps.get(id).',
    ],
    'props' => [
        '<x-lazy::steps>' => [
            ['name' => 'id', 'type' => 'string|null', 'default' => 'auto', 'description' => 'Unique ID used to resolve the instance via LazySteps.get(id).'],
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
        'description' => 'Resolve the component instance with LazySteps.get(id) to navigate steps, register async before-change guards via .on(), and update step statuses dynamically.',
        'methods' => [
            ['name' => 'LazySteps.get', 'signature' => '(id): StepsComponent|null', 'description' => 'Returns the stepper instance for the given element ID (or DOM element).'],
            ['name' => 'steps.next', 'signature' => '()', 'description' => 'Advances one step after running HTML5 validation and registered before-change guards.'],
            ['name' => 'steps.prev', 'signature' => '()', 'description' => 'Returns to the previous step.'],
            ['name' => 'steps.go', 'signature' => '(step: number)', 'description' => 'Navigates to a specific 1-based step number.'],
            ['name' => 'steps.setStatus', 'signature' => '(step: number, status: string)', 'description' => 'Overrides a step status (complete, current, upcoming, error, or auto).'],
            ['name' => 'steps.getState', 'signature' => '(): { current, total }', 'description' => 'Returns the current 1-based step and total step count.'],
            ['name' => 'steps.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to before-change (sync/async guard returning false to cancel), change, or invalid. Returns an unsubscribe function.'],
            ['name' => 'steps.off', 'signature' => '(event, handler)', 'description' => 'Removes a previously registered event listener or before-change guard.'],
        ],
        'example' => <<<'JS'
const steps = LazySteps.get('onboarding-wizard');

if (steps) {
    // Async server-side guard before advancing from step 1
    const unbindGuard = steps.on('before-change', async ({ from, direction }) => {
        if (direction === 'next' && from === 1) {
            const res = await fetch('/api/check-email');
            if (!res.ok) {
                steps.setStatus(1, 'error');
                return false;
            }
            steps.setStatus(1, 'auto');
        }
        return true;
    });

    // React whenever the active step changes
    steps.on('change', ({ step, previous, direction }) => {
        console.log(`Moved ${direction}: ${previous} -> ${step}`, steps.getState());
    });

    // React when HTML5 required validation blocks advancing
    steps.on('invalid', ({ step }) => {
        console.warn(`Step ${step} has incomplete required fields`);
    });

    // Navigate programmatically
    steps.next();

    // Optional: remove guard manually (also auto-cleaned on wire:navigate)
    // unbindGuard();
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Declarative Wizard Buttons',
            'body' => 'Add data-lazy-steps-next, data-lazy-steps-prev, or data-lazy-steps-go="2" to any button inside <x-lazy::steps> to navigate without writing custom click handlers.',
        ],
    ],
];
