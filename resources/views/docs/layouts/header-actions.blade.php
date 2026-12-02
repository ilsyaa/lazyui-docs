<div class="flex items-center gap-1.5">
    {{-- Command Search --}}
    <button
        type="button"
        data-lazy-dialog-open="lazy-docs-search"
        aria-label="Search documentation"
        title="Search documentation (Ctrl + K)"
        class="inline-flex h-8 cursor-pointer items-center gap-2 rounded-lg border border-subtle/70 bg-elevated/50 px-2.5 text-xs text-muted transition-colors hover:border-strong/60 hover:bg-elevated hover:text-primary"
    >
        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.75" aria-hidden="true">
            <circle cx="11.5" cy="11.5" r="8.5" />
            <path d="M18.5 18.5 22 22" />
        </svg>
        <span class="hidden sm:inline">Search docs...</span>
        <kbd class="hidden rounded border border-subtle/70 bg-card px-1.5 py-0.5 font-mono text-[10px] leading-none text-muted sm:inline-block">
            ⌘K
        </kbd>
    </button>

    <span class="mx-0.5 h-4 w-px bg-subtle/60" aria-hidden="true"></span>

    {{-- Quick Theme Toggle --}}
    <button
        type="button"
        onclick="window.LazySettings?.setTheme('toggle')"
        aria-label="Toggle theme"
        title="Toggle light / dark theme"
        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
    >
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 3v18" />
            <path d="M12 8l5.5-3.2M12 12l7.5-4.3M12 16l6.5-3.8" />
        </svg>
    </button>

    {{-- Preferences Sheet --}}
    <button
        type="button"
        data-lazy-sheet-open="lazy-settings-sheet"
        aria-label="Preferences"
        title="Preferences (Ctrl + D)"
        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg px-2.5 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
    >
        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" x2="20" y1="6" y2="6" />
            <circle cx="9" cy="6" r="2" fill="currentColor" />
            <line x1="4" x2="20" y1="12" y2="12" />
            <circle cx="15" cy="12" r="2" fill="currentColor" />
            <line x1="4" x2="20" y1="18" y2="18" />
            <circle cx="10" cy="18" r="2" fill="currentColor" />
        </svg>
        <span class="hidden sm:inline">Preferences</span>
    </button>
</div>
