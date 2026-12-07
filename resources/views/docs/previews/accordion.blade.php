@php
$usageCode = <<<'BLADE'
<x-lazy::accordion>
    <x-lazy::accordion.item title="How does LazyUI publish components?" open>
        Components are copied directly into the resources/views/lazy-components/ folder via Artisan, so you are free to modify the Blade, CSS, and JS code anytime.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Does it work with Livewire wire:navigate?">
        Yes. All interactive components use delegated event listeners (LazyUI.on) and the livewire:navigated hook, making them safe during DOM swaps.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Can I customize the theme & surface style?">
        All components use semantic tokens from theme.css and automatically adapt to Light/Dark mode as well as Shadow/Border/Flat surfaces.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;

$separatedCode = <<<'BLADE'
<x-lazy::accordion variant="separated" multiple icon-type="plus">
    <x-lazy::accordion.item
        title="Automated daily backups"
        description="Encrypted snapshots stored across 2 availability zones."
        open
    >
        Backups run daily at 02:00 UTC and are retained for the last 30 days.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item
        title="Custom domain & TLS certificates"
        description="Zero-config HTTPS provisioning via Let's Encrypt."
    >
        Simply point your CNAME to the edge endpoint and a TLS certificate will be issued automatically within seconds.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;

$ghostCode = <<<'BLADE'
<x-lazy::accordion variant="ghost" icon-position="left">
    <x-lazy::accordion.item title="Environment variables" open>
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
            </svg>
        </x-slot:icon>
        Secrets are encrypted with AES-256 and only decrypted when the container boots.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Build cache & artifacts">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
            </svg>
        </x-slot:icon>
        Composer and npm dependencies are cached between builds to speed up deployments.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Enterprise audit logs" disabled>
        Available on the Enterprise plan.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage (Grouped Card)"
        description="The default variant groups all items into a single unified card; opening a new item automatically closes the previous one."
        :code="$usageCode"
        bare
    >
        <div class="w-full">
            <x-lazy::accordion>
                <x-lazy::accordion.item title="How does LazyUI publish components?" open>
                    Components are copied directly into the <code class="text-xs text-primary">resources/views/lazy-components/</code> folder via Artisan, so you are free to modify the Blade, CSS, and JS code anytime.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Does it work with Livewire wire:navigate?">
                    Yes. All interactive components use delegated event listeners (<code class="text-xs text-primary">LazyUI.on</code>) and the <code class="text-xs text-primary">livewire:navigated</code> hook, making them safe during DOM swaps.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Can I customize the theme & surface style?">
                    All components use semantic tokens from <code class="text-xs text-primary">theme.css</code> and automatically adapt to Light/Dark mode as well as Shadow/Border/Flat surfaces.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Separated, Multiple & Plus Icon"
        description="Use variant='separated', multiple, and icon-type='plus' for separate cards that can be expanded simultaneously."
        :code="$separatedCode"
        bare
    >
        <div class="w-full">
            <x-lazy::accordion variant="separated" multiple icon-type="plus">
                <x-lazy::accordion.item
                    title="Automated daily backups"
                    description="Encrypted snapshots stored across 2 availability zones."
                    open
                >
                    Backups run daily at 02:00 UTC and are retained for the last 30 days.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item
                    title="Custom domain & TLS certificates"
                    description="Zero-config HTTPS provisioning via Let's Encrypt."
                >
                    Simply point your CNAME to the edge endpoint and a TLS certificate will be issued automatically within seconds.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Ghost Variant, Left Indicator & Icons"
        description="Ghost variant without an outer card, featuring a left-aligned indicator, icon slot, and a disabled item."
        :code="$ghostCode"
    >
        <div class="w-full">
            <x-lazy::accordion variant="ghost" icon-position="left">
                <x-lazy::accordion.item title="Environment variables" open>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        </svg>
                    </x-slot:icon>
                    Secrets are encrypted with AES-256 and only decrypted when the container boots.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Build cache & artifacts">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        </svg>
                    </x-slot:icon>
                    Composer and npm dependencies are cached between builds to speed up deployments.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Enterprise audit logs" disabled>
                    Available on the Enterprise plan.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>
</div>
