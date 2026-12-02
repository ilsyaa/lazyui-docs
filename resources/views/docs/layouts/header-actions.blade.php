<div class="flex items-center gap-1.5" data-lazy-profile>
    {{-- Search --}}
    <button
        type="button"
        data-lazy-dialog-open="lazy-docs-search"
        aria-label="Search"
        title="Search (Ctrl + K)"
        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
    >
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
            <circle cx="11.5" cy="11.5" r="8.5" />
            <path d="M18.5 18.5 22 22" />
        </svg>
    </button>

    {{-- Appearance --}}
    <button
        type="button"
        data-lazy-sheet-open="lazy-settings-sheet"
        aria-label="Appearance"
        title="Appearance (Ctrl + D)"
        class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
    >
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="5" />
            <path d="M12 2V4M12 20V22M4 12L2 12M22 12L20 12M19.7773 4.22217L17.5553 6.25375M4.22266 4.22217L6.44467 6.25375M6.44531 17.5557L4.22309 19.7779M19.7773 19.7778L17.5553 17.5555" />
        </svg>
    </button>

    {{-- Profile --}}
    <x-lazy::dropdown position="bottom-end" width="w-56" class="ml-1">
        <x-slot:trigger>
            <button
                type="button"
                aria-label="Profile"
                class="relative flex size-8 cursor-pointer items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary ring-1 ring-subtle/70 transition-all hover:bg-elevated/80 hover:ring-strong/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                IP
                <span class="absolute -right-0.5 -bottom-0.5 size-2.5 rounded-full bg-success ring-2 ring-canvas" aria-hidden="true"></span>
            </button>
        </x-slot:trigger>

        {{-- Account Header --}}
        <div class="flex items-center gap-2.5 px-2 py-2">
            <span class="relative flex size-8 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary ring-1 ring-subtle/70">
                IP
                <span class="absolute -right-0.5 -bottom-0.5 size-2 rounded-full bg-success ring-2 ring-card" aria-hidden="true"></span>
            </span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-[13px] font-medium text-primary">Ilham Pratama</p>
                <p class="truncate text-[11px] text-muted">ilham@lazyui.dev</p>
            </div>
        </div>

        <x-lazy::dropdown.separator />

        <x-lazy::dropdown.item :href="route('docs.index')" :navigate="true">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>
            </x-slot:icon>
            Overview
        </x-lazy::dropdown.item>

        <x-lazy::dropdown.item data-lazy-sheet-open="lazy-settings-sheet" kbd="⌃D">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                </svg>
            </x-slot:icon>
            Preferences
        </x-lazy::dropdown.item>

        <x-lazy::dropdown.item href="#">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
            </x-slot:icon>
            Feedback
        </x-lazy::dropdown.item>

        <x-lazy::dropdown.separator />

        <x-lazy::dropdown.item variant="danger">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
            </x-slot:icon>
            Log out
        </x-lazy::dropdown.item>
    </x-lazy::dropdown>
</div>
