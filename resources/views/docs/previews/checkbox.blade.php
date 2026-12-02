@php
$usageCode = <<<'BLADE'
<div class="space-y-4">
    <x-lazy::checkbox
        name="terms"
        label="Accept terms and privacy policy"
        description="You agree to our service terms and data processing agreement."
        checked
    />

    <x-lazy::checkbox
        name="marketing"
        label="Subscribe to product changelog"
        description="Monthly summary of new components and breaking changes."
    />
</div>
BLADE;

$groupCode = <<<'BLADE'
<div class="grid gap-6 sm:grid-cols-2">
    <x-lazy::checkbox.group
        name="notifications"
        label="Email notifications"
        hint="You can change these preferences anytime."
    >
        <x-lazy::checkbox name="notifications[]" value="deploys" label="Deployment status" checked />
        <x-lazy::checkbox name="notifications[]" value="security" label="Security alerts" checked />
        <x-lazy::checkbox name="notifications[]" value="billing" label="Weekly billing digest" />
    </x-lazy::checkbox.group>

    <div>
        <x-lazy::checkbox label="Select all permissions" data-lazy-checkbox-all=".demo-perm" />
        <div class="mt-2.5 ml-6 space-y-2">
            <x-lazy::checkbox class="demo-perm" label="Read deployments" checked />
            <x-lazy::checkbox class="demo-perm" label="Trigger rollback" />
            <x-lazy::checkbox class="demo-perm" label="Manage environment secrets" />
        </div>
    </div>
</div>
BLADE;

$cardCode = <<<'BLADE'
<x-lazy::checkbox.group label="Workspace add-ons" orientation="grid">
    <x-lazy::checkbox
        variant="card"
        name="addons[]"
        value="backups"
        label="Automated backups"
        description="Daily encrypted snapshots retained for 30 days."
        checked
    >
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <ellipse cx="12" cy="5" rx="9" ry="3" />
                <path d="M3 5v14a9 3 0 0 0 18 0V5" />
                <path d="M3 12a9 3 0 0 0 18 0" />
            </svg>
        </x-slot:icon>
    </x-lazy::checkbox>

    <x-lazy::checkbox
        variant="card"
        name="addons[]"
        value="edge_cache"
        label="Edge caching"
        description="Serve static assets from 35 global edge locations."
    >
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
            </svg>
        </x-slot:icon>
    </x-lazy::checkbox>
</x-lazy::checkbox.group>
BLADE;

$sizesStatesCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <div class="flex flex-wrap items-center gap-5">
        <x-lazy::checkbox size="sm" label="Small" checked />
        <x-lazy::checkbox size="md" label="Medium" checked />
        <x-lazy::checkbox size="lg" label="Large" checked />
    </div>

    <div class="flex flex-wrap items-center gap-5">
        <x-lazy::checkbox label="Indeterminate" indeterminate />
        <x-lazy::checkbox label="Disabled" checked disabled />
        <x-lazy::checkbox label="Invalid" error="This field is required." />
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Basic checkbox with a label and description that adapts to the active surface style."
        :code="$usageCode"
    >
        <div class="w-full space-y-4">
            <x-lazy::checkbox
                name="preview_terms"
                label="Accept terms and privacy policy"
                description="You agree to our service terms and data processing agreement."
                checked
            />

            <x-lazy::checkbox
                name="preview_marketing"
                label="Subscribe to product changelog"
                description="Monthly summary of new components and breaking changes."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Group & Select All (Indeterminate)"
        description="Group checkboxes with <x-lazy::checkbox.group> or wire up an automatic Select All toggle."
        :code="$groupCode"
    >
        <div class="grid w-full gap-6 sm:grid-cols-2">
            <x-lazy::checkbox.group
                name="preview_notifications"
                label="Email notifications"
                hint="You can change these preferences anytime."
            >
                <x-lazy::checkbox name="preview_notifications[]" value="deploys" label="Deployment status" checked />
                <x-lazy::checkbox name="preview_notifications[]" value="security" label="Security alerts" checked />
                <x-lazy::checkbox name="preview_notifications[]" value="billing" label="Weekly billing digest" />
            </x-lazy::checkbox.group>

            <div>
                <x-lazy::checkbox label="Select all permissions" data-lazy-checkbox-all=".docs-perm-item" />
                <div class="mt-2.5 ml-6 space-y-2">
                    <x-lazy::checkbox class="docs-perm-item" label="Read deployments" checked />
                    <x-lazy::checkbox class="docs-perm-item" label="Trigger rollback" />
                    <x-lazy::checkbox class="docs-perm-item" label="Manage environment secrets" />
                </div>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Card Variant"
        description="Use variant='card' for more prominent settings or add-on selections."
        :code="$cardCode"
    >
        <div class="w-full">
            <x-lazy::checkbox.group label="Workspace add-ons" orientation="grid">
                <x-lazy::checkbox
                    variant="card"
                    name="preview_addons[]"
                    value="backups"
                    label="Automated backups"
                    description="Daily encrypted snapshots retained for 30 days."
                    checked
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <ellipse cx="12" cy="5" rx="9" ry="3" />
                            <path d="M3 5v14a9 3 0 0 0 18 0V5" />
                            <path d="M3 12a9 3 0 0 0 18 0" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::checkbox>

                <x-lazy::checkbox
                    variant="card"
                    name="preview_addons[]"
                    value="edge_cache"
                    label="Edge caching"
                    description="Serve static assets from 35 global edge locations."
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::checkbox>
            </x-lazy::checkbox.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & States"
        description="Supports sm, md, and lg sizes along with indeterminate, disabled, and error states."
        :code="$sizesStatesCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <div class="flex flex-wrap items-center gap-5">
                <x-lazy::checkbox size="sm" label="Small" checked />
                <x-lazy::checkbox size="md" label="Medium" checked />
                <x-lazy::checkbox size="lg" label="Large" checked />
            </div>

            <div class="flex flex-wrap items-center gap-5">
                <x-lazy::checkbox label="Indeterminate" indeterminate />
                <x-lazy::checkbox label="Disabled" checked disabled />
                <x-lazy::checkbox label="Invalid" error="This field is required." />
            </div>
        </div>
    </x-docs.preview>
</div>
