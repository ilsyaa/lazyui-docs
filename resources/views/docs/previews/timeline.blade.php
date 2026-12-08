@php
$basicCode = <<<'BLADE'
<x-lazy::timeline>
    <x-lazy::timeline.item
        title="Production deployment succeeded"
        description="Release v2.4.0 rolled out across all 3 edge regions with zero downtime."
        time="2 mins ago"
        variant="success"
    >
        <x-slot:meta>
            <x-lazy::badge size="xs" variant="success">v2.4.0</x-lazy::badge>
        </x-slot:meta>
    </x-lazy::timeline.item>

    <x-lazy::timeline.item
        title="Automated migrations verified"
        description="Schema diff passed staging verification and backup snapshot was archived."
        time="18 mins ago"
        variant="info"
    />

    <x-lazy::timeline.item
        title="Webhook retry triggered"
        description="Endpoint returned HTTP 503 on first attempt; succeeded on retry #2."
        time="1 hour ago"
        variant="warning"
    />

    <x-lazy::timeline.item
        title="Pull request #418 merged"
        description="Merged by Alya Putri into main after 2 approvals."
        time="Yesterday"
    />
</x-lazy::timeline>
BLADE;

$iconsBodyCode = <<<'BLADE'
<x-lazy::timeline line="dashed">
    <x-lazy::timeline.item title="Invoice #INV-2041 paid" time="10:24 AM" variant="success">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
        </x-slot:icon>
        <div class="lazy-surface rounded-xl bg-card p-3.5 text-xs text-secondary">
            Payment of <strong class="font-mono text-primary">$1,240.00</strong> settled via Stripe (Visa •••• 4242).
        </div>
    </x-lazy::timeline.item>

    <x-lazy::timeline.item title="Security alert resolved" time="09:10 AM" variant="danger">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4" /><path d="M12 16h.01" /><circle cx="12" cy="12" r="10" /></svg>
        </x-slot:icon>
        <p class="text-xs text-secondary">Rate limit threshold adjusted for public webhook endpoint.</p>
    </x-lazy::timeline.item>

    <x-lazy::timeline.item title="Workspace created" time="Jan 14" active>
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
        </x-slot:icon>
    </x-lazy::timeline.item>
</x-lazy::timeline>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Activity Log"
        description="Vertical timeline with semantic status dots, timestamps, inline meta badges, and choreographed draw-down animation."
        :code="$basicCode"
        bare
    >
        <div class="w-full space-y-3">
            <div class="lazy-surface w-full rounded-2xl bg-card p-6">
                <x-lazy::timeline id="docs-timeline-basic">
                    <x-lazy::timeline.item
                        title="Production deployment succeeded"
                        description="Release v2.4.0 rolled out across all 3 edge regions with zero downtime."
                        time="2 mins ago"
                        variant="success"
                    >
                        <x-slot:meta>
                            <x-lazy::badge size="xs" variant="success">v2.4.0</x-lazy::badge>
                        </x-slot:meta>
                    </x-lazy::timeline.item>

                    <x-lazy::timeline.item
                        title="Automated migrations verified"
                        description="Schema diff passed staging verification and backup snapshot was archived."
                        time="18 mins ago"
                        variant="info"
                    />

                    <x-lazy::timeline.item
                        title="Webhook retry triggered"
                        description="Endpoint returned HTTP 503 on first attempt; succeeded on retry #2."
                        time="1 hour ago"
                        variant="warning"
                    />

                    <x-lazy::timeline.item
                        title="Pull request #418 merged"
                        description="Merged by Alya Putri into main after 2 approvals."
                        time="Yesterday"
                    />
                </x-lazy::timeline>
            </div>

            <div class="flex justify-end">
                <x-lazy::button size="xs" variant="secondary" onclick="window.LazyTimeline?.get('docs-timeline-basic')?.animate()">
                    Replay Animation
                </x-lazy::button>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Custom Icons, Dashed Line & Rich Body"
        description="Replace status dots with custom icons, switch to a dashed connector line, and embed rich cards inside the default slot."
        :code="$iconsBodyCode"
        bare
    >
        <div class="w-full">
            <x-lazy::timeline line="dashed">
                <x-lazy::timeline.item title="Invoice #INV-2041 paid" time="10:24 AM" variant="success">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    </x-slot:icon>
                    <div class="lazy-surface rounded-xl bg-card p-3.5 text-xs text-secondary">
                        Payment of <strong class="font-mono text-primary">$1,240.00</strong> settled via Stripe (Visa •••• 4242).
                    </div>
                </x-lazy::timeline.item>

                <x-lazy::timeline.item title="Security alert resolved" time="09:10 AM" variant="danger">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4" /><path d="M12 16h.01" /><circle cx="12" cy="12" r="10" /></svg>
                    </x-slot:icon>
                    <p class="text-xs text-secondary">Rate limit threshold adjusted for public webhook endpoint.</p>
                </x-lazy::timeline.item>

                <x-lazy::timeline.item title="Workspace created" time="Jan 14" active>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
                    </x-slot:icon>
                </x-lazy::timeline.item>
            </x-lazy::timeline>
        </div>
    </x-docs.preview>
</div>
