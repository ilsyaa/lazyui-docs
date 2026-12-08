<header class="lazy-header sticky top-0 z-35 flex h-13 shrink-0 items-center justify-between gap-3 bg-sidebar px-4 sm:px-6 lg:h-12 lg:px-10">
    <div class="flex min-w-0 items-center gap-2.5">
        <button
            id="lazy-sidebar-open"
            type="button"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="lazy-sidebar"
            class="inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary lg:hidden"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                <path d="M4 8.5h16M4 15.5h10" />
            </svg>
        </button>

        <div class="hidden min-w-0 sm:block">
            @yield('breadcrumb')
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-1.5">
        <div class="hidden items-center gap-1 rounded-lg bg-elevated/70 p-0.5 sm:inline-flex">
            <a
                href="{{ route('templates.crud.sheet') }}"
                wire:navigate
                @class([
                    'rounded-md px-2.5 py-1 text-xs font-medium transition-colors',
                    'bg-card text-primary shadow-xs' => request()->routeIs('templates.crud.sheet'),
                    'text-muted hover:text-primary' => ! request()->routeIs('templates.crud.sheet'),
                ])
            >
                Sheet
            </a>
            <a
                href="{{ route('templates.crud.page.index') }}"
                wire:navigate
                @class([
                    'rounded-md px-2.5 py-1 text-xs font-medium transition-colors',
                    'bg-card text-primary shadow-xs' => request()->routeIs('templates.crud.page.*'),
                    'text-muted hover:text-primary' => ! request()->routeIs('templates.crud.page.*'),
                ])
            >
                Page
            </a>
        </div>

        <a
            href="{{ route('docs.index') }}"
            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-subtle/70 bg-elevated/50 px-2.5 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
        >
            <span>Docs</span>
        </a>

        {{-- Quick Theme Toggle --}}
        <button
            type="button"
            onclick="window.LazySettings?.setTheme('toggle')"
            aria-label="Toggle theme"
            title="Toggle light / dark theme"
            class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary"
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
            aria-label="Appearance settings"
            title="Appearance settings"
            class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v3m0 12v3M4.93 4.93l2.12 2.12m9.9 9.9 2.12 2.12M3 12h3m12 0h3M4.93 19.07l2.12-2.12m9.9-9.9 2.12-2.12" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </button>
    </div>
</header>
