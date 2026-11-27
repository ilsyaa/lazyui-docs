<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand / Workspace Switcher --}}
    <div class="p-3">
        <a href="{{ url('/admin') }}" class="flex items-center justify-between rounded-lg px-2 py-1.5 transition-colors hover:bg-elevated">
            <div class="flex items-center gap-2.5 truncate">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-accent text-xs font-bold text-accent-foreground">
                    {{ strtoupper(substr('admin', 0, 1)) }}
                </span>
                <span class="truncate text-sm font-semibold text-primary">{{ ucfirst('admin') }} Inc.</span>
            </div>
            <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        </a>
    </div>

    {{-- Main Navigation --}}
    <div class="flex-1 overflow-y-auto px-3 py-2">
        <x-lazy::layout.nav>
            {{-- Group: Main --}}
            <x-lazy::layout.nav.group label="Main">
                <x-lazy::layout.nav.item href="{{ url('/admin') }}" :active="request()->is('admin')">
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </x-slot:icon>
                    Home
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" badge="12">
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                    </x-slot:icon>
                    Orders
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                            <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                        </svg>
                    </x-slot:icon>
                    Products
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </x-slot:icon>
                    Customers
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            {{-- Group: Collapsible Submenu --}}
            <x-lazy::layout.nav.group label="Channels">
                <x-lazy::layout.nav.group label="Sales channels" collapsible open>
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                            <path d="M2 7h20" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>

                <x-lazy::layout.nav.group label="Reports" collapsible>
                    <x-slot:icon>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3v18h18" />
                            <path d="m19 9-5 5-4-4-3 3" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="#">Revenue</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Traffic</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>

    {{-- Bottom Utility & User Profile --}}
    <div class="space-y-1 p-3">
        <x-lazy::layout.nav.item href="#">
            <x-slot:icon>
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                </svg>
            </x-slot:icon>
            Settings
        </x-lazy::layout.nav.item>

        <div class="flex items-center justify-between rounded-lg px-2 py-1.5">
            <div class="flex items-center gap-2.5 truncate">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary">
                    AD
                </span>
                <span class="truncate text-sm font-medium text-primary">Administrator</span>
            </div>

            <button
                type="button"
                onclick="window.LazySettings?.setTheme('toggle')"
                title="Toggle theme (Ctrl + D)"
                aria-label="Toggle theme"
                class="inline-flex size-7 shrink-0 items-center justify-center rounded-md text-secondary transition-colors hover:bg-elevated hover:text-primary"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                </svg>
            </button>
        </div>
    </div>
</div>
