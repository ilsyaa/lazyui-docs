<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand --}}
    <div class="p-3">
        <a href="{{ route('docs.index') }}" class="flex items-center justify-between rounded-lg px-2 py-1.5 transition-colors hover:bg-elevated">
            <div class="flex items-center gap-2.5 truncate">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-accent text-xs font-bold text-accent-foreground">
                    L
                </span>
                <span class="truncate text-sm font-semibold text-primary">LazyUI Docs</span>
            </div>
            <span class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-muted">v2</span>
        </a>
    </div>

    {{-- Docs Navigation --}}
    <div class="flex-1 overflow-y-auto px-3 py-2">
        <x-lazy::layout.nav label="Documentation">
            <x-lazy::layout.nav.group label="Getting Started">
                <x-lazy::layout.nav.item href="{{ route('docs.index') }}" :active="request()->routeIs('docs.index')">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M7.88403 3.86687L5.88403 5.10813C3.98695 6.28551 3.0384 6.87421 2.5192 7.82274C2 8.77128 2 9.91549 2 12.2039V13.725C2 17.6258 2 19.5763 3.17157 20.7881C4.34315 22 6.22876 22 10 22H14C17.7712 22 19.6569 22 20.8284 20.7881C22 19.5763 22 17.6258 22 13.725V12.2039C22 9.91549 22 8.77128 21.4808 7.82274C20.9616 6.87421 20.0131 6.28551 18.116 5.10812L16.116 3.86687C14.1106 2.62229 13.1079 2 12 2C10.8921 2 9.88939 2.62229 7.88403 3.86687Z" />
                            <path d="M12 15L12 18" />
                        </svg>
                    </x-slot:icon>
                    Overview
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Components">
                @foreach ($navigation ?? [] as $category => $items)
                    <x-lazy::layout.nav.group :label="ucfirst($category)" collapsible open>
                        @foreach ($items as $item)
                            <x-lazy::layout.nav.item
                                href="{{ $item['url'] }}"
                                :active="request()->is('docs/' . $category . '/' . $item['slug'])"
                            >
                                {{ $item['title'] }}
                            </x-lazy::layout.nav.item>
                        @endforeach
                    </x-lazy::layout.nav.group>
                @endforeach
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>

    {{-- Bottom Appearance Trigger --}}
    <div class="space-y-1 p-3">
        <button
            type="button"
            data-lazy-sheet-open="lazy-settings-sheet"
            class="flex w-full items-center justify-between gap-2.5 rounded-lg px-2.5 py-2 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary"
        >
            <span class="flex items-center gap-2.5">
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="5" />
                    <path d="M12 2V4M12 20V22M4 12L2 12M22 12L20 12M19.7773 4.22217L17.5553 6.25375M4.22266 4.22217L6.44467 6.25375M6.44531 17.5557L4.22309 19.7779M19.7773 19.7778L17.5553 17.5555" />
                </svg>
                <span>Appearance</span>
            </span>
            <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-muted">⌃D</kbd>
        </button>
    </div>
</div>
