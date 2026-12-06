<div data-dual-panel class="flex h-full min-h-0 w-58 flex-col bg-sidebar">
    {{-- Mobile Module Title (Desktop module pill sits in top header) --}}
    <div class="flex h-12 shrink-0 items-center justify-between gap-2 px-3 lg:hidden">
        <div class="flex min-w-0 flex-1 items-center gap-2 rounded-lg bg-elevated/70 px-2.5 py-1.5">
            <span data-dual-title="overview" class="truncate text-xs font-semibold text-primary">Overview</span>
            <span data-dual-title="automations" class="truncate text-xs font-semibold text-primary">Automations</span>
            <span data-dual-title="analytics" class="truncate text-xs font-semibold text-primary">Analytics</span>
            <span data-dual-title="settings" class="truncate text-xs font-semibold text-primary">Settings</span>
        </div>
    </div>

    {{-- Module Nav Sections --}}
    <div data-lazy-scroll class="flex-1 overflow-y-auto px-3 py-3 lg:pt-2">
        {{-- Automations Module --}}
        <div data-dual-section="automations" class="space-y-5">
            <x-lazy::layout.nav.group label="General" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="{{ route('presets.dual-sidebar') }}" :active="request()->routeIs('presets.dual-sidebar')">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <path d="M9 3v18M3 9h18" />
                        </svg>
                    </x-slot:icon>
                    Overview
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" badge="12">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="6" cy="6" r="2.5" />
                            <circle cx="18" cy="18" r="2.5" />
                            <path d="M8.5 6H14a4 4 0 0 1 4 4v5.5" />
                        </svg>
                    </x-slot:icon>
                    All automations
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </x-slot:icon>
                    History
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Folders" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#" badge="4">Budget protection</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" badge="2">Growth</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Creative refresh</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Reporting</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </div>

        {{-- Overview Module --}}
        <div data-dual-section="overview" class="space-y-5">
            <x-lazy::layout.nav.group label="Workspace" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">Dashboard</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" dot="success">Activity</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Team</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
            <x-lazy::layout.nav.group label="Shortcuts" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">Saved Views</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Reports</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </div>

        {{-- Analytics Module --}}
        <div data-dual-section="analytics" class="space-y-5">
            <x-lazy::layout.nav.group label="Metrics" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">Traffic</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Conversions</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Retention</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
            <x-lazy::layout.nav.group label="Exports" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">Scheduled</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">CSV History</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </div>

        {{-- Settings Module --}}
        <div data-dual-section="settings" class="space-y-5">
            <x-lazy::layout.nav.group label="Configuration" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">General</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Billing</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">API Keys</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Audit Logs</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </div>
    </div>
</div>
