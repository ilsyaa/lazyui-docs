<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand --}}
    <div data-lazy-sidebar-header class="relative flex items-center px-3 pt-3 pb-2">
        <a data-lazy-sidebar-brand href="{{ route('templates.crud.sheet') }}" wire:navigate class="flex min-w-0 flex-1 items-center justify-between rounded-lg px-2.5 py-1.5 transition-colors hover:bg-elevated lg:mr-10">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-accent text-xs font-bold text-accent-foreground">
                    L
                </span>
                <span data-sidebar-hide class="truncate text-sm font-semibold text-primary">LazyUI Demo</span>
            </div>
            <span data-sidebar-hide class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[10px] text-muted">Template</span>
        </a>

        <button
            type="button"
            data-lazy-sidebar-toggle
            aria-label="Toggle sidebar"
            title="Toggle sidebar (Ctrl + B)"
            class="hidden size-8 shrink-0 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary lg:absolute lg:top-3.5 lg:right-3.5 lg:inline-flex"
        >
            <svg data-lazy-sidebar-toggle-icon class="size-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="3" />
                <path d="M9 4v16" />
                <path d="m15 10-2 2 2 2" />
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <div data-lazy-scroll class="flex-1 overflow-y-auto px-3 py-2">
        <x-lazy::layout.nav label="Templates Navigation">
            <x-lazy::layout.nav.group label="Templates" variant="label" collapsible open>
                <x-lazy::layout.nav.item
                    href="{{ route('templates.crud.sheet') }}"
                    :active="request()->routeIs('templates.crud.sheet')"
                    :navigate="true"
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="3" />
                            <path d="M14 4v16" />
                        </svg>
                    </x-slot:icon>
                    CRUD (Sheet)
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item
                    href="{{ route('templates.crud.page.index') }}"
                    :active="request()->routeIs('templates.crud.page.*')"
                    :navigate="true"
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6" />
                            <path d="M8 13h8M8 17h5" />
                        </svg>
                    </x-slot:icon>
                    CRUD (Page)
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Documentation" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="{{ route('docs.installation') }}">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 19-7-7 7-7" />
                            <path d="M19 12H5" />
                        </svg>
                    </x-slot:icon>
                    Installation &amp; CLI
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="{{ route('docs.index') }}">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                    </x-slot:icon>
                    Components Docs
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>

    {{-- Footer Hint --}}
    <div data-sidebar-hide class="border-t border-subtle/60 px-4 py-3">
        <p class="text-[11px] font-medium text-primary">1,500 Seeded Users</p>
        <p class="mt-0.5 text-[11px] leading-relaxed text-muted">Backed by <code class="font-mono text-primary">App\Models\User</code> &amp; <code class="font-mono text-primary">Department</code>.</p>
    </div>
</div>
