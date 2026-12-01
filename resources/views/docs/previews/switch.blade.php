@php
$usageCode = <<<'BLADE'
<div class="space-y-4">
    <x-lazy::switch
        name="auto_deploy"
        label="Automatic deployments"
        description="Deploy automatically whenever changes are pushed to main."
        checked
    />

    <x-lazy::switch
        name="email_alerts"
        label="Failure alerts"
        description="Send an immediate email when a production health check fails."
    />
</div>
BLADE;

$alignCardCode = <<<'BLADE'
<div class="grid gap-6 sm:grid-cols-2">
    <div class="space-y-4">
        <x-lazy::switch
            align="right"
            label="Two-factor authentication"
            description="Require an authenticator code on sign in."
            checked
        />
        <x-lazy::switch
            align="right"
            label="Maintenance mode"
            description="Temporarily disable public access while migrating."
        />
    </div>

    <div class="space-y-3">
        <x-lazy::switch
            variant="card"
            label="Public preview URLs"
            description="Generate shareable preview links for every pull request."
            checked
        >
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z" />
                </svg>
            </x-slot:icon>
        </x-lazy::switch>
    </div>
</div>
BLADE;

$sizesStatesCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <div class="flex flex-wrap items-center gap-5">
        <x-lazy::switch size="sm" label="Small" checked />
        <x-lazy::switch size="md" label="Medium" checked />
        <x-lazy::switch size="lg" label="Large" checked />
    </div>

    <div class="flex flex-wrap items-center gap-5">
        <x-lazy::switch label="Disabled On" checked disabled />
        <x-lazy::switch label="Disabled Off" disabled />
        <x-lazy::switch label="Invalid" error="Consent is required." />
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Toggle switch dasar dengan label dan deskripsi yang mengikuti surface style."
        :code="$usageCode"
    >
        <div class="w-full space-y-4">
            <x-lazy::switch
                name="preview_auto_deploy"
                label="Automatic deployments"
                description="Deploy automatically whenever changes are pushed to main."
                checked
            />

            <x-lazy::switch
                name="preview_email_alerts"
                label="Failure alerts"
                description="Send an immediate email when a production health check fails."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Right Alignment & Card Variant"
        description="Gunakan align='right' untuk daftar pengaturan atau variant='card' dengan slot icon."
        :code="$alignCardCode"
    >
        <div class="grid w-full gap-6 sm:grid-cols-2">
            <div class="space-y-4">
                <x-lazy::switch
                    align="right"
                    label="Two-factor authentication"
                    description="Require an authenticator code on sign in."
                    checked
                />
                <x-lazy::switch
                    align="right"
                    label="Maintenance mode"
                    description="Temporarily disable public access while migrating."
                />
            </div>

            <div class="space-y-3">
                <x-lazy::switch
                    variant="card"
                    label="Public preview URLs"
                    description="Generate shareable preview links for every pull request."
                    checked
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::switch>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & States"
        description="Tersedia dalam ukuran sm, md, dan lg serta state disabled dan error."
        :code="$sizesStatesCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <div class="flex flex-wrap items-center gap-5">
                <x-lazy::switch size="sm" label="Small" checked />
                <x-lazy::switch size="md" label="Medium" checked />
                <x-lazy::switch size="lg" label="Large" checked />
            </div>

            <div class="flex flex-wrap items-center gap-5">
                <x-lazy::switch label="Disabled On" checked disabled />
                <x-lazy::switch label="Disabled Off" disabled />
                <x-lazy::switch label="Invalid" error="Consent is required." />
            </div>
        </div>
    </x-docs.preview>
</div>
