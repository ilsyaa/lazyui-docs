@php
$usageCode = <<<'BLADE'
<x-lazy::radio.group
    name="visibility"
    label="Repository visibility"
    hint="You can change visibility later in repository settings."
>
    <x-lazy::radio
        value="public"
        label="Public"
        description="Anyone on the internet can see this repository."
        checked
    />
    <x-lazy::radio
        value="private"
        label="Private"
        description="Only invited workspace members can access."
    />
</x-lazy::radio.group>
BLADE;

$cardCode = <<<'BLADE'
<x-lazy::radio.group name="plan" label="Select a plan" variant="card" orientation="grid">
    <x-lazy::radio
        value="starter"
        label="Starter"
        description="Up to 3 team members and 10 deployments/day."
        checked
    >
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 8v8M8 12h8" />
            </svg>
        </x-slot:icon>
        <x-slot:trailing>$0/mo</x-slot:trailing>
    </x-lazy::radio>

    <x-lazy::radio
        value="pro"
        label="Pro"
        description="Unlimited members, previews, and custom domains."
    >
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
            </svg>
        </x-slot:icon>
        <x-slot:trailing>$20/mo</x-slot:trailing>
    </x-lazy::radio>
</x-lazy::radio.group>
BLADE;

$segmentedCode = <<<'BLADE'
<x-lazy::radio.group name="interval" label="Billing interval" variant="segmented">
    <x-lazy::radio value="monthly" label="Monthly" checked />
    <x-lazy::radio value="quarterly" label="Quarterly" />
    <x-lazy::radio value="yearly" label="Yearly" />
</x-lazy::radio.group>
BLADE;

$horizontalCode = <<<'BLADE'
<div class="grid gap-6 sm:grid-cols-2">
    <x-lazy::radio.group name="billing_cycle" label="Billing cycle" orientation="horizontal">
        <x-lazy::radio value="monthly" label="Monthly" checked />
        <x-lazy::radio value="yearly" label="Yearly (Save 20%)" />
    </x-lazy::radio.group>

    <x-lazy::radio.group name="delivery" label="Validation & Disabled" error="Please choose a shipping method.">
        <x-lazy::radio value="standard" label="Standard" invalid />
        <x-lazy::radio value="express" label="Express (Unavailable)" disabled />
    </x-lazy::radio.group>
</div>
BLADE;

$sizesCode = <<<'BLADE'
<x-lazy::radio.group name="sizes" label="Sizes" orientation="horizontal">
    <x-lazy::radio size="sm" value="sm" label="Small" checked />
    <x-lazy::radio size="md" value="md" label="Medium" />
    <x-lazy::radio size="lg" value="lg" label="Large" />
</x-lazy::radio.group>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Basic radio group with automatic name inheritance via @aware."
        :code="$usageCode"
    >
        <div class="w-full">
            <x-lazy::radio.group
                name="preview_visibility"
                label="Repository visibility"
                hint="You can change visibility later in repository settings."
            >
                <x-lazy::radio
                    value="public"
                    label="Public"
                    description="Anyone on the internet can see this repository."
                    checked
                />
                <x-lazy::radio
                    value="private"
                    label="Private"
                    description="Only invited workspace members can access."
                />
            </x-lazy::radio.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Card Variant"
        description="Use variant='card' with icon and trailing slots for plan or configuration selection."
        :code="$cardCode"
    >
        <div class="w-full">
            <x-lazy::radio.group name="preview_plan" label="Select a plan" variant="card" orientation="grid">
                <x-lazy::radio
                    value="starter"
                    label="Starter"
                    description="Up to 3 team members and 10 deployments/day."
                    checked
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v8M8 12h8" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:trailing>$0/mo</x-slot:trailing>
                </x-lazy::radio>

                <x-lazy::radio
                    value="pro"
                    label="Pro"
                    description="Unlimited members, previews, and custom domains."
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:trailing>$20/mo</x-slot:trailing>
                </x-lazy::radio>
            </x-lazy::radio.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Segmented Variant"
        description="Compact segmented control built on native radio inputs for quick selection."
        :code="$segmentedCode"
    >
        <div class="w-full">
            <x-lazy::radio.group name="preview_interval" label="Billing interval" variant="segmented">
                <x-lazy::radio value="monthly" label="Monthly" checked />
                <x-lazy::radio value="quarterly" label="Quarterly" />
                <x-lazy::radio value="yearly" label="Yearly" />
            </x-lazy::radio.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Horizontal & Validation States"
        description="Supports horizontal layout, group errors, and disabled options."
        :code="$horizontalCode"
    >
        <div class="grid w-full gap-6 sm:grid-cols-2">
            <x-lazy::radio.group name="preview_billing_cycle" label="Billing cycle" orientation="horizontal">
                <x-lazy::radio value="monthly" label="Monthly" checked />
                <x-lazy::radio value="yearly" label="Yearly (Save 20%)" />
            </x-lazy::radio.group>

            <x-lazy::radio.group name="preview_delivery" label="Validation & Disabled" error="Please choose a shipping method.">
                <x-lazy::radio value="standard" label="Standard" invalid />
                <x-lazy::radio value="express" label="Express (Unavailable)" disabled />
            </x-lazy::radio.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes"
        description="Available in sm, md, and lg sizes."
        :code="$sizesCode"
    >
        <div class="w-full">
            <x-lazy::radio.group name="preview_sizes" label="Sizes" orientation="horizontal">
                <x-lazy::radio size="sm" value="sm" label="Small" checked />
                <x-lazy::radio size="md" value="md" label="Medium" />
                <x-lazy::radio size="lg" value="lg" label="Large" />
            </x-lazy::radio.group>
        </div>
    </x-docs.preview>
</div>
