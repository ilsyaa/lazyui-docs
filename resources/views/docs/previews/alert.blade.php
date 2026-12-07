@php
    $basicCode = <<<'BLADE'
<x-lazy::button
    onclick="(async () => {
        const confirmed = await LazyAlert.confirm({
            title: 'Publish release?',
            description: 'This will immediately deploy the latest build to production.',
            confirmText: 'Publish',
            cancelText: 'Cancel',
        });
        if (confirmed) LazyToast?.success('Release published');
    })()"
>
    Confirm Action
</x-lazy::button>
BLADE;

    $chooseCode = <<<'BLADE'
<x-lazy::button
    variant="secondary"
    onclick="LazyAlert.choose({
        title: 'New Code',
        description: 'How do you want to receive your new verification code?',
        actions: [
            { label: 'Text message', value: 'sms' },
            { label: 'Call My Number', value: 'call' },
        ],
        cancelText: 'Cancel',
    }).then((res) => res && LazyToast?.info('Selected: ' + res))"
>
    Request New Code
</x-lazy::button>
BLADE;

    $statusCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-2.5">
    <x-lazy::button
        variant="danger"
        onclick="LazyAlert.error({
            title: 'Authentication Error',
            description: 'It seems that your phone number does not support SMS. Please try again later (30 minutes) or now with a new number.',
            cancelText: 'Ok',
        })"
    >
        Error Alert
    </x-lazy::button>

    <x-lazy::button
        variant="secondary"
        onclick="LazyAlert.success({
            title: 'Payment Confirmed',
            description: 'Your invoice #INV-2048 has been settled and a receipt was sent to your email.',
        })"
    >
        Success Alert
    </x-lazy::button>

    <x-lazy::button
        variant="secondary"
        onclick="LazyAlert.warning({
            title: 'Storage Almost Full',
            description: 'You have used 92% of your workspace storage quota.',
        })"
    >
        Warning Alert
    </x-lazy::button>

    <x-lazy::button
        variant="secondary"
        onclick="LazyAlert.info({
            title: 'System Update',
            description: 'A new runtime patch will be applied on your next deployment.',
        })"
    >
        Info Alert
    </x-lazy::button>
</div>
BLADE;

    $confirmCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-2.5">
    <x-lazy::button
        variant="danger"
        onclick="(async () => {
            const ok = await LazyAlert.danger({
                title: 'Delete Project?',
                description: 'This action cannot be undone. All deployments and environment variables will be permanently removed.',
                confirmText: 'Delete Project',
                cancelText: 'Cancel',
            });
            if (ok) LazyToast?.success('Project deleted');
        })()"
    >
        Delete Project
    </x-lazy::button>

    <x-lazy::button
        variant="secondary"
        onclick="LazyAlert.confirm({
            title: 'Unsaved Changes',
            description: 'Please confirm or cancel before leaving this page.',
            confirmText: 'Discard',
            cancelText: 'Stay',
            persistent: true,
        })"
    >
        Persistent (Attention Focus)
    </x-lazy::button>
</div>
BLADE;

    $declarativeCode = <<<'BLADE'
<x-lazy::alert
    id="declarative-alert-demo"
    variant="info"
    title="Update Available"
    description="LazyUI v2.4 includes new Date, Time, Color, and Slider components."
    confirm-text="Update Now"
    cancel-text="Later"
>
    <x-slot:trigger>
        <x-lazy::button variant="secondary">Open Declarative Alert</x-lazy::button>
    </x-slot:trigger>
</x-lazy::alert>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Call LazyAlert.confirm() from anywhere without writing Blade markup to await a simple boolean confirmation."
        :code="$basicCode"
    >
        <x-lazy::button
            onclick="(async () => {
                const confirmed = await LazyAlert.confirm({
                    title: 'Publish release?',
                    description: 'This will immediately deploy the latest build to production.',
                    confirmText: 'Publish',
                    cancelText: 'Cancel',
                });
                if (confirmed) LazyToast?.success('Release published');
            })()"
        >
            Confirm Action
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Semantic Status Alerts"
        description="Error/danger, success, and warning variants with semantic hero icons and a subtle top ambient tint."
        :code="$statusCode"
    >
        <div class="flex flex-wrap items-center gap-2.5">
            <x-lazy::button
                variant="danger"
                onclick="LazyAlert.error({
                    title: 'Authentication Error',
                    description: 'It seems that your phone number does not support SMS. Please try again later (30 minutes) or now with a new number.',
                    cancelText: 'Ok',
                })"
            >
                Error Alert
            </x-lazy::button>

            <x-lazy::button
                variant="secondary"
                onclick="LazyAlert.success({
                    title: 'Payment Confirmed',
                    description: 'Your invoice #INV-2048 has been settled and a receipt was sent to your email.',
                })"
            >
                Success Alert
            </x-lazy::button>

            <x-lazy::button
                variant="secondary"
                onclick="LazyAlert.warning({
                    title: 'Storage Almost Full',
                    description: 'You have used 92% of your workspace storage quota.',
                })"
            >
                Warning Alert
            </x-lazy::button>

            <x-lazy::button
                variant="secondary"
                onclick="LazyAlert.info({
                    title: 'System Update',
                    description: 'A new runtime patch will be applied on your next deployment.',
                })"
            >
                Info Alert
            </x-lazy::button>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Action Choice Alert (Zero-Component)"
        description="Call LazyAlert.choose() directly without any Blade tags to display multi-action choices with a separate cancel button."
        :code="$chooseCode"
    >
        <x-lazy::button
            variant="secondary"
            onclick="LazyAlert.choose({
                title: 'New Code',
                description: 'How do you want to receive your new verification code?',
                actions: [
                    { label: 'Text message', value: 'sms' },
                    { label: 'Call My Number', value: 'call' },
                ],
                cancelText: 'Cancel',
            }).then((res) => res && LazyToast?.info('Selected: ' + res))"
        >
            Request New Code
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Delete Confirmation & Persistent Mode"
        description="By default, alerts can be dismissed via backdrop click or Esc. Add persistent: true to keep the modal open and trigger attention focus."
        :code="$confirmCode"
    >
        <div class="flex flex-wrap items-center gap-2.5">
            <x-lazy::button
                variant="danger"
                onclick="(async () => {
                    const ok = await LazyAlert.danger({
                        title: 'Delete Project?',
                        description: 'This action cannot be undone. All deployments and environment variables will be permanently removed.',
                        confirmText: 'Delete Project',
                        cancelText: 'Cancel',
                    });
                    if (ok) LazyToast?.success('Project deleted');
                })()"
            >
                Delete Project
            </x-lazy::button>

            <x-lazy::button
                variant="secondary"
                onclick="LazyAlert.confirm({
                    title: 'Unsaved Changes',
                    description: 'Please confirm or cancel before leaving this page.',
                    confirmText: 'Discard',
                    cancelText: 'Stay',
                    persistent: true,
                })"
            >
                Persistent (Attention Focus)
            </x-lazy::button>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Declarative Blade Component (Optional)"
        description="If you need custom Blade slots, you can still use the <x-lazy::alert> tag declaratively."
        :code="$declarativeCode"
    >
        <x-lazy::alert
            id="declarative-alert-demo"
            variant="info"
            title="Update Available"
            description="LazyUI v2.4 includes new Date, Time, Color, and Slider components."
            confirm-text="Update Now"
            cancel-text="Later"
        >
            <x-slot:trigger>
                <x-lazy::button variant="secondary">Open Declarative Alert</x-lazy::button>
            </x-slot:trigger>
        </x-lazy::alert>
    </x-docs.preview>
</div>
