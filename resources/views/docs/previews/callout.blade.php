@php
$basicCode = <<<'BLADE'
<x-lazy::callout variant="info" title="New billing cycle">
    Your workspace will renew automatically on the 1st of next month.
</x-lazy::callout>
BLADE;

$variantsCode = <<<'BLADE'
<x-lazy::callout title="Default note">
    General workspace notice with neutral surface tokens.
</x-lazy::callout>

<x-lazy::callout variant="info" title="Deployment queued">
    Preview environments take roughly 20 seconds to provision.
</x-lazy::callout>

<x-lazy::callout variant="success" title="Domain verified">
    TLS certificates are active for app.example.com.
</x-lazy::callout>

<x-lazy::callout variant="warning" title="Storage reaching 85%">
    Consider archiving older build artifacts to avoid overage fees.
</x-lazy::callout>

<x-lazy::callout variant="danger" title="Webhook failing">
    3 consecutive deliveries returned HTTP 500 from your endpoint.
</x-lazy::callout>
BLADE;

$appearancesCode = <<<'BLADE'
<x-lazy::callout variant="info" appearance="surface" title="Surface (Default)">
    Clean adaptive card surface with a semantic icon badge.
</x-lazy::callout>

<x-lazy::callout variant="warning" appearance="outline" title="Outline">
    Transparent surface with a crisp semantic border.
</x-lazy::callout>

<x-lazy::callout variant="danger" appearance="bar" title="Accent Bar">
    Card surface with a refined 2px semantic left accent bar.
</x-lazy::callout>
BLADE;

$actionsCode = <<<'BLADE'
<x-lazy::callout variant="warning" appearance="outline" title="API token expiring soon" dismissible>
    Your production token expires in 3 days. Rotate it before downtime occurs.

    <x-slot:actions>
        <x-lazy::button size="xs">Rotate token</x-lazy::button>
        <x-lazy::button size="xs" variant="ghost">Learn more</x-lazy::button>
    </x-slot:actions>
</x-lazy::callout>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Minimalist inline callout matching LazyToast & LazyAlert design tokens."
        :code="$basicCode"
        bare
    >
        <div class="w-full max-w-xl">
            <x-lazy::callout variant="info" title="New billing cycle">
                Your workspace will renew automatically on the 1st of next month.
            </x-lazy::callout>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Semantic Variants"
        description="Supports default, info, success, warning, and danger icon badges with high-contrast text."
        :code="$variantsCode"
        bare
    >
        <div class="w-full max-w-xl space-y-3">
            <x-lazy::callout title="Default note">
                General workspace notice with neutral surface tokens.
            </x-lazy::callout>

            <x-lazy::callout variant="info" title="Deployment queued">
                Preview environments take roughly 20 seconds to provision.
            </x-lazy::callout>

            <x-lazy::callout variant="success" title="Domain verified">
                TLS certificates are active for app.example.com.
            </x-lazy::callout>

            <x-lazy::callout variant="warning" title="Storage reaching 85%">
                Consider archiving older build artifacts to avoid overage fees.
            </x-lazy::callout>

            <x-lazy::callout variant="danger" title="Webhook failing">
                3 consecutive deliveries returned HTTP 500 from your endpoint.
            </x-lazy::callout>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Appearances (Surface, Outline & Accent Bar)"
        description="Switch between surface (default), outline, and bar appearances."
        :code="$appearancesCode"
        bare
    >
        <div class="w-full max-w-xl space-y-3">
            <x-lazy::callout variant="info" appearance="surface" title="Surface (Default)">
                Clean adaptive card surface with a semantic icon badge.
            </x-lazy::callout>

            <x-lazy::callout variant="warning" appearance="outline" title="Outline">
                Transparent surface with a crisp semantic border.
            </x-lazy::callout>

            <x-lazy::callout variant="danger" appearance="bar" title="Accent Bar">
                Card surface with a refined 2px semantic left accent bar.
            </x-lazy::callout>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Dismissible & Actions Slot"
        description="Add dismissible for an inline close button and use the actions slot for follow-up buttons."
        :code="$actionsCode"
        bare
    >
        <div class="w-full max-w-xl">
            <x-lazy::callout variant="warning" appearance="outline" title="API token expiring soon" dismissible>
                Your production token expires in 3 days. Rotate it before downtime occurs.

                <x-slot:actions>
                    <x-lazy::button size="xs">Rotate token</x-lazy::button>
                    <x-lazy::button size="xs" variant="ghost">Learn more</x-lazy::button>
                </x-slot:actions>
            </x-lazy::callout>
        </div>
    </x-docs.preview>
</div>
