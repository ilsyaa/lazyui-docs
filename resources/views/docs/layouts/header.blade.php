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
        @yield('header-actions')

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

        {{-- GitHub Link --}}
        <a
            href="https://github.com/ilsyaa/lazyui"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="GitHub"
            title="GitHub"
            class="inline-flex size-8 items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2Z" />
            </svg>
        </a>

        {{-- Fullscreen Toggle --}}
        <button
            type="button"
            data-lazy-fullscreen-toggle
            aria-label="Toggle fullscreen"
            title="Toggle fullscreen"
            class="hidden size-8 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary sm:inline-flex"
        >
            <svg data-fs-enter class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3" />
            </svg>
            <svg data-fs-exit class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 3v3a2 2 0 0 1-2 2H3M21 8h-3a2 2 0 0 1-2-2V3M3 16h3a2 2 0 0 1 2 2v3M16 21v-3a2 2 0 0 1 2-2h3" />
            </svg>
        </button>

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
            aria-label="Preferences"
            title="Preferences (Ctrl + D)"
            class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" x2="20" y1="6" y2="6" />
                <circle cx="9" cy="6" r="2" fill="currentColor" />
                <line x1="4" x2="20" y1="12" y2="12" />
                <circle cx="15" cy="12" r="2" fill="currentColor" />
                <line x1="4" x2="20" y1="18" y2="18" />
                <circle cx="10" cy="18" r="2" fill="currentColor" />
            </svg>
        </button>
    </div>
</header>

<script>
    (() => {
        const syncFullscreen = () => {
            const isFs = Boolean(document.fullscreenElement);
            document.querySelectorAll('[data-lazy-fullscreen-toggle]').forEach((btn) => {
                btn.setAttribute('aria-pressed', isFs ? 'true' : 'false');
                btn.querySelector('[data-fs-enter]')?.classList.toggle('hidden', isFs);
                btn.querySelector('[data-fs-exit]')?.classList.toggle('hidden', !isFs);
            });
        };

        if (!window.__lazyFullscreenBound) {
            window.__lazyFullscreenBound = true;
            document.addEventListener('click', (e) => {
                const btn = e.target.closest?.('[data-lazy-fullscreen-toggle]');
                if (!btn) return;
                if (document.fullscreenElement) {
                    document.exitFullscreen?.().catch(() => {});
                } else {
                    document.documentElement.requestFullscreen?.().catch(() => {});
                }
            });
            document.addEventListener('fullscreenchange', syncFullscreen);
            document.addEventListener('livewire:navigated', syncFullscreen);
        }

        syncFullscreen();
    })();
</script>
