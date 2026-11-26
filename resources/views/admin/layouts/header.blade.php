<header class="flex h-12 shrink-0 items-center justify-between gap-3 bg-sidebar px-3 sm:px-4">
    {{-- Left: Mobile trigger + Workspace selector --}}
    <div class="flex min-w-0 items-center gap-2">
        <button
            id="lazy-drawer-open"
            type="button"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="lazy-mobile-drawer"
            class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary lg:hidden"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>

        <a href="{{ url('/admin') }}" class="flex items-center gap-2 rounded-lg px-2 py-1 text-sm font-medium text-primary transition-colors hover:bg-elevated">
            <span class="flex size-5 items-center justify-center rounded-md bg-accent text-xs font-semibold text-accent-foreground">
                {{ strtoupper(substr('admin', 0, 1)) }}
            </span>
            <span class="truncate">{{ ucfirst('admin') }}</span>
            <svg class="size-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </a>
    </div>

    {{-- Center: Compact Command / Breadcrumb Bar --}}
    <div class="hidden max-w-md flex-1 items-center justify-between rounded-lg border border-subtle bg-elevated/60 px-3 py-1.5 text-xs text-secondary md:flex">
        <div class="flex items-center gap-1.5 truncate">
            <span class="size-1.5 shrink-0 rounded-full bg-success"></span>
            <span class="font-medium text-primary">{{ ucfirst('admin') }}</span>
            <span class="text-muted">/</span>
            <span class="truncate">@yield('breadcrumb', 'overview')</span>
        </div>
        <kbd class="rounded border border-subtle bg-sidebar px-1.5 py-0.5 font-mono text-xs text-muted">⌘K</kbd>
    </div>

    {{-- Right: Status & Actions --}}
    <div class="flex items-center gap-2">
        <span class="hidden items-center gap-1.5 rounded-lg border border-warning/25 bg-warning/10 px-2.5 py-1 text-xs font-medium text-warning sm:inline-flex">
            <span class="size-1.5 rounded-full bg-warning"></span>
            1 pending action
        </span>

        <button
            type="button"
            data-lazy-theme-toggle
            aria-label="Toggle color scheme"
            title="Toggle color scheme"
            class="inline-flex size-8 items-center justify-center rounded-lg border border-subtle bg-elevated/60 text-secondary transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2" />
                <path d="M12 20v2" />
                <path d="m4.93 4.93 1.41 1.41" />
                <path d="m17.66 17.66 1.41 1.41" />
                <path d="M2 12h2" />
                <path d="M20 12h2" />
                <path d="m6.34 17.66-1.41 1.41" />
                <path d="m19.07 4.93-1.41 1.41" />
            </svg>
        </button>
    </div>
</header>
