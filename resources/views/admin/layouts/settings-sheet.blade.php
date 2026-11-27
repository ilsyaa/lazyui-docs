<dialog
    id="lazy-settings-sheet"
    aria-label="Appearance settings"
    class="fixed inset-0 m-0 ml-auto h-dvh max-h-none w-80 max-w-[90vw] border-0 bg-sidebar p-0 text-primary backdrop:bg-black/50"
>
    <div id="lazySettings" class="flex h-full flex-col">
        {{-- Header --}}
        <div class="flex h-14 shrink-0 items-center justify-between px-5">
            <h2 class="text-sm font-semibold text-primary">Appearance</h2>
            <button
                type="button"
                data-lazy-settings-close
                autofocus
                aria-label="Close settings"
                class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="flex-1 space-y-6 overflow-y-auto px-5 py-4">
            {{-- Theme Mode --}}
            <div>
                <p class="mb-2.5 text-xs font-medium text-muted">Theme Mode</p>
                <div class="grid grid-cols-3 gap-2">
                    <button
                        type="button"
                        data-theme-mode="light"
                        onclick="window.LazySettings?.setTheme('light')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                        <span>Light</span>
                    </button>

                    <button
                        type="button"
                        data-theme-mode="dark"
                        onclick="window.LazySettings?.setTheme('dark')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                        <span>Dark</span>
                    </button>

                    <button
                        type="button"
                        data-theme-mode="auto"
                        onclick="window.LazySettings?.setTheme('auto')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="14" x="2" y="3" rx="2" />
                            <line x1="8" x2="16" y1="21" y2="21" />
                            <line x1="12" x2="12" y1="17" y2="21" />
                        </svg>
                        <span>Auto</span>
                    </button>
                </div>
            </div>

            {{-- Surface Style --}}
            <div>
                <p class="mb-2.5 text-xs font-medium text-muted">Surface Style</p>
                <div class="grid grid-cols-3 gap-2">
                    <button
                        type="button"
                        data-theme-style="shadow"
                        onclick="window.LazySettings?.setStyle('shadow')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <span class="size-4 rounded bg-elevated shadow-sm"></span>
                        <span>Shadow</span>
                    </button>

                    <button
                        type="button"
                        data-theme-style="border"
                        onclick="window.LazySettings?.setStyle('border')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <span class="size-4 rounded border border-strong bg-elevated"></span>
                        <span>Border</span>
                    </button>

                    <button
                        type="button"
                        data-theme-style="flat"
                        onclick="window.LazySettings?.setStyle('flat')"
                        class="lazy-control flex flex-col items-center gap-1.5 rounded-xl bg-card px-3 py-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary data-active:bg-accent data-active:text-accent-foreground"
                    >
                        <span class="size-4 rounded bg-elevated"></span>
                        <span>Flat</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="p-5">
            <button
                type="button"
                onclick="window.LazySettings?.resetAppearance()"
                class="lazy-control w-full rounded-lg bg-card px-3 py-2 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
            >
                Reset to default
            </button>
        </div>
    </div>
</dialog>
