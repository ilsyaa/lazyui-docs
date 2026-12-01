<div class="flex items-center gap-1.5" data-lazy-profile>
    {{-- Search --}}
    <button
        type="button"
        aria-label="Search"
        title="Search"
        class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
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
    <div class="relative ml-1">
        <button
            type="button"
            data-lazy-profile-toggle
            aria-haspopup="menu"
            aria-expanded="false"
            aria-controls="lazy-profile-menu"
            aria-label="Profile"
            class="relative flex size-8 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary transition-colors hover:bg-elevated/80"
        >
            IP
            <span class="absolute right-0 bottom-0 size-2 rounded-full bg-success ring-2 ring-sidebar" aria-hidden="true"></span>
        </button>

        {{-- Profile Dropdown --}}
        <div
            id="lazy-profile-menu"
            role="menu"
            hidden
            class="lazy-surface absolute top-full right-0 z-40 mt-2 w-56 overflow-hidden rounded-2xl bg-card ring-1 ring-subtle dark:bg-canvas"
        >
            <div class="flex items-center gap-2.5 px-3 py-2.5">
                <span class="relative flex size-8 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary">
                    IP
                    <span class="absolute right-0 bottom-0 size-2 rounded-full bg-success ring-2 ring-card" aria-hidden="true"></span>
                </span>
                <div class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-medium text-primary">Ilham Pratama</p>
                    <p class="truncate text-xs text-muted">ilham@lazyui.dev</p>
                </div>
            </div>

            <div class="h-px bg-subtle/70"></div>

            <div class="space-y-0.5 p-1.5">
                <a href="{{ route('docs.index') }}" wire:navigate role="menuitem" class="flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/70 hover:text-primary">
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                        <path d="M7.88403 3.86687L5.88403 5.10813C3.98695 6.28551 3.0384 6.87421 2.5192 7.82274C2 8.77128 2 9.91549 2 12.2039V13.725C2 17.6258 2 19.5763 3.17157 20.7881C4.34315 22 6.22876 22 10 22H14C17.7712 22 19.6569 22 20.8284 20.7881C22 19.5763 22 17.6258 22 13.725V12.2039C22 9.91549 22 8.77128 21.4808 7.82274C20.9616 6.87421 20.0131 6.28551 18.116 5.10812L16.116 3.86687C14.1106 2.62229 13.1079 2 12 2C10.8921 2 9.88939 2.62229 7.88403 3.86687Z" />
                        <path d="M12 15L12 18" />
                    </svg>
                    <span>Overview</span>
                </a>
                <button type="button" role="menuitem" data-lazy-sheet-open="lazy-settings-sheet" class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/70 hover:text-primary">
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                        <circle cx="12" cy="12" r="5" />
                        <path d="M12 2V4M12 20V22M4 12L2 12M22 12L20 12M19.7773 4.22217L17.5553 6.25375M4.22266 4.22217L6.44467 6.25375M6.44531 17.5557L4.22309 19.7779M19.7773 19.7778L17.5553 17.5555" />
                    </svg>
                    <span>Preferences</span>
                </button>
            </div>

            <div class="flex items-center justify-between gap-2 bg-elevated/35 px-3 py-2 dark:bg-sidebar/80">
                <a href="#" class="text-xs text-muted transition-colors hover:text-primary">Feedback</a>
                <button type="button" class="rounded-lg bg-elevated px-2.5 py-1 text-xs font-medium text-primary transition-colors hover:bg-elevated/80">
                    Logout
                </button>
            </div>
        </div>
    </div>
</div>
