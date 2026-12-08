@php
$basicCode = <<<'BLADE'
<x-lazy::stat.group cols="3">
    <x-lazy::stat label="Total Revenue" value="$48,290" delta="+12.4%" description="vs last month" variant="success">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" /></svg>
        </x-slot:icon>
    </x-lazy::stat>

    <x-lazy::stat label="Active Users" value="1,420" delta="+4.8%" description="vs last week" variant="info">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>
        </x-slot:icon>
    </x-lazy::stat>

    <x-lazy::stat label="Bounce Rate" value="24.3%" delta="-2.1%" description="vs last month" variant="danger">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18" /><path d="m19 9-5 5-4-4-3 3" /></svg>
        </x-slot:icon>
    </x-lazy::stat>
</x-lazy::stat.group>
BLADE;

$footerLinkCode = <<<'BLADE'
<x-lazy::stat.group cols="2">
    <x-lazy::stat
        label="Pending Invoices"
        value="18"
        delta="0%"
        trend="neutral"
        description="unchanged today"
        variant="warning"
    >
        <x-slot:footer>
            <div class="flex items-center justify-between">
                <span>Total due: $6,420</span>
                <a href="#" class="font-medium text-primary hover:underline">Review →</a>
            </div>
        </x-slot:footer>
    </x-lazy::stat>

    <x-lazy::stat
        href="#"
        label="Monthly Deployments"
        value="312"
        delta="+18.2%"
        description="clickable stat card"
    >
        <x-slot:footer>
            <span>All 3 production regions healthy</span>
        </x-slot:footer>
    </x-lazy::stat>
</x-lazy::stat.group>
BLADE;
$realtimeCode = <<<'BLADE'
<x-lazy::stat.group cols="2">
    <x-lazy::stat id="live-revenue" label="Live Revenue" value="$48,290" delta="+12.4%" description="streaming updates" variant="success" />
    <x-lazy::stat id="live-latency" label="Avg Latency" value="42 ms" delta="-8.0%" description="edge p95" variant="info" />
</x-lazy::stat.group>

<script>
    const revenue = LazyStat.get('live-revenue');
    revenue?.update({
        value: '$54,810',
        delta: '+16.8%',
        description: 'updated just now',
    });
</script>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Responsive KPI stat cards with auto-detected trend badges (+ up, - down), tabular numbers, and semantic icon badges."
        :code="$basicCode"
        bare
    >
        <x-lazy::stat.group cols="3">
            <x-lazy::stat label="Total Revenue" value="$48,290" delta="+12.4%" description="vs last month" variant="success">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" /></svg>
                </x-slot:icon>
            </x-lazy::stat>

            <x-lazy::stat label="Active Users" value="1,420" delta="+4.8%" description="vs last week" variant="info">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                </x-slot:icon>
            </x-lazy::stat>

            <x-lazy::stat label="Bounce Rate" value="24.3%" delta="-2.1%" description="vs last month" variant="danger">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18" /><path d="m19 9-5 5-4-4-3 3" /></svg>
                </x-slot:icon>
            </x-lazy::stat>
        </x-lazy::stat.group>
    </x-docs.preview>

    <x-docs.preview
        title="Footer Slot & Clickable Link"
        description="Add a footer summary bar or pass href to turn the entire stat card into a navigable link."
        :code="$footerLinkCode"
        bare
    >
        <x-lazy::stat.group cols="2">
            <x-lazy::stat
                label="Pending Invoices"
                value="18"
                delta="0%"
                trend="neutral"
                description="unchanged today"
                variant="warning"
            >
                <x-slot:footer>
                    <div class="flex items-center justify-between">
                        <span>Total due: $6,420</span>
                        <a href="#" class="font-medium text-primary hover:underline">Review →</a>
                    </div>
                </x-slot:footer>
            </x-lazy::stat>

            <x-lazy::stat
                href="#"
                label="Monthly Deployments"
                value="312"
                delta="+18.2%"
                description="clickable stat card"
            >
                <x-slot:footer>
                    <span>All 3 production regions healthy</span>
                </x-slot:footer>
            </x-lazy::stat>
        </x-lazy::stat.group>
    </x-docs.preview>

    <x-docs.preview
        title="Realtime Updates & Count-Up Animation"
        description="Stat cards automatically animate in and count up on load. Resolve an instance with LazyStat.get(id) and call .update(payload) for smooth realtime value and delta transitions."
        :code="$realtimeCode"
        bare
    >
        <div class="w-full space-y-4">
            <x-lazy::stat.group cols="2">
                <x-lazy::stat id="docs-live-revenue" label="Live Revenue" value="$48,290" delta="+12.4%" description="streaming updates" variant="success">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" /></svg>
                    </x-slot:icon>
                </x-lazy::stat>
                <x-lazy::stat id="docs-live-latency" label="Avg Latency" value="42 ms" delta="-8.0%" description="edge p95" variant="info">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" /></svg>
                    </x-slot:icon>
                </x-lazy::stat>
            </x-lazy::stat.group>

            <div class="flex flex-wrap items-center gap-2">
                <x-lazy::button size="xs" variant="secondary" onclick="window.__docsBumpStats?.('surge')">
                    Simulate Revenue Surge
                </x-lazy::button>
                <x-lazy::button size="xs" variant="secondary" onclick="window.__docsBumpStats?.('dip')">
                    Simulate Traffic Dip
                </x-lazy::button>
                <x-lazy::button id="docs-live-stream-btn" size="xs" variant="secondary" onclick="window.__docsToggleStatStream?.(this)">
                    Start Live Stream
                </x-lazy::button>
                <x-lazy::button size="xs" variant="ghost" onclick="LazyStat.get('docs-live-revenue')?.animate(); LazyStat.get('docs-live-latency')?.animate();">
                    Replay Load Animation
                </x-lazy::button>
            </div>
        </div>
    </x-docs.preview>
</div>

<script>
    window.__docsBumpStats = (mode) => {
        const revenue = window.LazyStat?.get('docs-live-revenue');
        const latency = window.LazyStat?.get('docs-live-latency');

        if (mode === 'surge') {
            const nextRev = 50000 + Math.floor(Math.random() * 18000);
            const pct = (12 + Math.random() * 14).toFixed(1);
            revenue?.update({
                value: `$${nextRev.toLocaleString('en-US')}`,
                delta: `+${pct}%`,
                description: 'updated just now',
            });
            latency?.update({
                value: `${24 + Math.floor(Math.random() * 14)} ms`,
                delta: `-${(4 + Math.random() * 9).toFixed(1)}%`,
                trend: 'up',
                description: 'faster than baseline',
            });
        } else {
            const nextRev = 38000 + Math.floor(Math.random() * 7000);
            const pct = (2 + Math.random() * 6).toFixed(1);
            revenue?.update({
                value: `$${nextRev.toLocaleString('en-US')}`,
                delta: `-${pct}%`,
                description: 'vs previous hour',
            });
            latency?.update({
                value: `${65 + Math.floor(Math.random() * 30)} ms`,
                delta: `+${(8 + Math.random() * 10).toFixed(1)}%`,
                trend: 'down',
                description: 'elevated p95',
            });
        }
    };

    window.__docsToggleStatStream = (btn) => {
        if (window.__docsStatStreamTimer) {
            clearInterval(window.__docsStatStreamTimer);
            window.__docsStatStreamTimer = null;
            if (btn) btn.textContent = 'Start Live Stream';
            return;
        }
        window.__docsBumpStats('surge');
        window.__docsStatStreamTimer = setInterval(() => {
            window.__docsBumpStats(Math.random() > 0.4 ? 'surge' : 'dip');
        }, 2200);
        if (btn) btn.textContent = 'Stop Live Stream';
    };

    document.addEventListener('livewire:navigating', () => {
        if (window.__docsStatStreamTimer) {
            clearInterval(window.__docsStatStreamTimer);
            window.__docsStatStreamTimer = null;
        }
    }, { once: true });
</script>
