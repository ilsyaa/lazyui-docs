<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand --}}
    <div data-lazy-sidebar-header class="relative flex items-center px-3 pt-3 pb-2">
        <a data-lazy-sidebar-brand href="{{ route('docs.index') }}" wire:navigate class="flex min-w-0 flex-1 items-center justify-between rounded-lg px-2.5 py-1.5 transition-colors hover:bg-elevated lg:mr-10">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-accent text-xs font-bold text-accent-foreground">
                    L
                </span>
                <span data-sidebar-hide class="truncate text-sm font-semibold text-primary">LazyUI Docs</span>
            </div>
            <span data-sidebar-hide class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-muted">v2</span>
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

    {{-- Docs Navigation --}}
    <div data-lazy-scroll class="flex-1 overflow-y-auto px-3 py-2">
        <x-lazy::layout.nav label="Documentation">
            <x-lazy::layout.nav.group label="Getting Started" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="{{ route('docs.index') }}" :active="request()->routeIs('docs.index')" :navigate="true">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M7.88403 3.86687L5.88403 5.10813C3.98695 6.28551 3.0384 6.87421 2.5192 7.82274C2 8.77128 2 9.91549 2 12.2039V13.725C2 17.6258 2 19.5763 3.17157 20.7881C4.34315 22 6.22876 22 10 22H14C17.7712 22 19.6569 22 20.8284 20.7881C22 19.5763 22 17.6258 22 13.725V12.2039C22 9.91549 22 8.77128 21.4808 7.82274C20.9616 6.87421 20.0131 6.28551 18.116 5.10812L16.116 3.86687C14.1106 2.62229 13.1079 2 12 2C10.8921 2 9.88939 2.62229 7.88403 3.86687Z" />
                            <path d="M12 15L12 18" />
                        </svg>
                    </x-slot:icon>
                    Overview
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="{{ route('docs.installation') }}" :active="request()->routeIs('docs.installation')" :navigate="true">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" aria-hidden="true">
                            <polyline points="4 17 10 11 4 5" />
                            <line x1="12" x2="20" y1="19" y2="19" />
                        </svg>
                    </x-slot:icon>
                    Installation & CLI
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="{{ route('docs.motion') }}" :active="request()->routeIs('docs.motion')" :navigate="true">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
                        </svg>
                    </x-slot:icon>
                    Motion
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Showcase" variant="label" collapsible open>
                <x-lazy::layout.nav.group label="Presets" collapsible :open="request()->is('presets/*')">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="3" />
                            <path d="M9 4v16" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="{{ route('presets.sidebar-inset') }}" :active="request()->routeIs('presets.sidebar-inset')">
                        Sidebar Inset
                    </x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="{{ route('presets.topbar') }}" :active="request()->routeIs('presets.topbar')">
                        Topbar
                    </x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="{{ route('presets.dual-sidebar') }}" :active="request()->routeIs('presets.dual-sidebar')">
                        Dual Sidebar
                    </x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>

                <x-lazy::layout.nav.group label="Templates" collapsible :open="request()->is('templates/*')">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <path d="M3 9h18M9 21V9" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="{{ route('templates.crud.sheet') }}" :active="request()->routeIs('templates.crud.sheet')">
                        CRUD (Sheet)
                    </x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="{{ route('templates.crud.page.index') }}" :active="request()->routeIs('templates.crud.page.*')">
                        CRUD (Page)
                    </x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Components" variant="label" collapsible open>
                @foreach ($navigation ?? [] as $category => $items)
                    <x-lazy::layout.nav.group
                        :label="ucfirst($category)"
                        collapsible
                        :open="request()->is('docs/' . $category . '/*')"
                    >
                        @if ($category === 'overlay')
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M4.979 9.685C2.993 8.891 2 8.494 2 8s.993-.89 2.979-1.685l2.808-1.123C9.773 4.397 10.767 4 12 4s2.227.397 4.213 1.192l2.808 1.123C21.007 7.109 22 7.506 22 8s-.993.89-2.979 1.685l-2.808 1.124C14.227 11.603 13.233 12 12 12s-2.227-.397-4.213-1.191z" />
                                        <path d="m5.766 10l-.787.315C2.993 11.109 2 11.507 2 12s.993.89 2.979 1.685l2.808 1.124C9.773 15.603 10.767 16 12 16s2.227-.397 4.213-1.191l2.808-1.124C21.007 12.891 22 12.493 22 12s-.993-.89-2.979-1.685L18.234 10M5.766 14l-.787.315C2.993 15.109 2 15.507 2 16s.993.89 2.979 1.685l2.808 1.124C9.773 19.603 10.767 20 12 20s2.227-.397 4.213-1.192l2.808-1.123C21.007 16.891 22 16.494 22 16c0-.493-.993-.89-2.979-1.685L18.234 14" opacity=".5" />
                                    </g>
                                </svg>
                            </x-slot:icon>
                        @elseif ($category === 'layout')
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M22 17v-6c0-3.771 0-5.657-1.172-6.828S17.771 3 14 3h-4C6.229 3 4.343 3 3.172 4.172S2 7.229 2 11v2c0 3.771 0 5.657 1.172 6.828S6.229 21 10 21h8" opacity=".5" />
                                        <path d="M13 17c0-1.886 0-2.828.586-3.414S15.114 13 17 13h1c1.886 0 2.828 0 3.414.586S22 15.114 22 17s0 2.828-.586 3.414S19.886 21 18 21h-1c-1.886 0-2.828 0-3.414-.586S13 18.886 13 17Z" />
                                    </g>
                                </svg>
                            </x-slot:icon>
                        @elseif ($category === 'display')
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" d="M20 18.415a3 3 0 0 0 .828-.587C22 16.657 22 14.771 22 11s0-5.657-1.172-6.828S17.771 3 14 3h-4C6.229 3 4.343 3 3.172 4.172S2 7.229 2 11s0 5.657 1.172 6.828c.242.243.514.435.828.587" />
                                        <path d="M9.95 16.05c.93-.93 1.396-1.396 1.97-1.427q.08-.003.159 0c.574.03 1.04.496 1.971 1.427c2.026 2.026 3.039 3.039 2.755 3.913a1.5 1.5 0 0 1-.09.218C16.297 21 14.865 21 12 21s-4.298 0-4.715-.819a1.5 1.5 0 0 1-.09-.218c-.284-.874.729-1.887 2.755-3.913Z" />
                                    </g>
                                </svg>
                            </x-slot:icon>
                        @elseif ($category === 'input')
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                        <path d="M2 12c0-2.828 0-4.243.879-5.121C3.757 6 5.172 6 8 6h8c2.828 0 4.243 0 5.121.879C22 7.757 22 9.172 22 12s0 4.243-.879 5.121C20.243 18 18.828 18 16 18H8c-2.828 0-4.243 0-5.121-.879C2 16.243 2 14.828 2 12Z" opacity=".5" />
                                        <path d="M6 9.5v5" />
                                    </g>
                                </svg>
                            </x-slot:icon>
                        @elseif ($category === 'external')
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                        <path d="M21 12c0 4.243 0 6.364-1.318 7.682S16.242 21 12 21s-6.364 0-7.682-1.318S3 16.242 3 12s0-6.364 1.318-7.682S7.758 3 12 3" opacity=".5" />
                                        <path stroke-linejoin="round" d="M13 11l8-8m0 0h-5.344M21 3v5.344" />
                                    </g>
                                </svg>
                            </x-slot:icon>
                        @endif
                        @foreach ($items as $item)
                            <x-lazy::layout.nav.item
                                href="{{ $item['url'] }}"
                                :active="request()->is('docs/' . $category . '/' . $item['slug'])"
                                :navigate="true"
                            >
                                {{ $item['title'] }}
                            </x-lazy::layout.nav.item>
                        @endforeach
                    </x-lazy::layout.nav.group>
                @endforeach
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Other" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="2" y="3" width="20" height="18" rx="4" opacity=".5" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 15l-4.586-4.586a2 2 0 0 0-2.828 0L7 18" />
                            </g>
                        </svg>
                    </x-slot:icon>
                    SVG Gallery
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" badge="12">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="1.5" d="m5.67 9.914l3.062-4.143c1.979-2.678 2.969-4.017 3.892-3.734s.923 1.925.923 5.21v.31c0 1.185 0 1.777.379 2.148l.02.02c.387.363 1.003.363 2.236.363c2.22 0 3.329 0 3.704.673l.018.034c.354.683-.289 1.553-1.574 3.29l-3.062 4.144c-1.98 2.678-2.969 4.017-3.892 3.734s-.923-1.925-.923-5.21v-.31c0-1.185 0-1.777-.379-2.148l-.02-.02c-.387-.363-1.003-.363-2.236-.363c-2.22 0-3.329 0-3.703-.673l-.019-.034c-.354-.683.289-1.552 1.574-3.29Z" />
                        </svg>
                    </x-slot:icon>
                    Badge Nav
                </x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" :disabled="true">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" d="m18.5 5.5l-13 13" />
                                <circle cx="12" cy="12" r="10" />
                            </g>
                        </svg>
                    </x-slot:icon>
                    Disabled Nav
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Example Dot" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#" dot="success">Changelog</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" dot="warning">Roadmap</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#" dot="chart-4">Tokens</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>
</div>
