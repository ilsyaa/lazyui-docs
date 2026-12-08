@php
    $searchGroups = [
        [
            'label' => 'Getting Started',
            'items' => [
                [
                    'title' => 'Overview',
                    'description' => 'Introduction, installation, and LazyUI architecture',
                    'category' => 'Getting Started',
                    'url' => route('docs.index'),
                    'keywords' => 'overview home intro getting started setup',
                    'action' => null,
                ],
                [
                    'title' => 'Installation & CLI',
                    'description' => 'Composer setup and Artisan commands (lazy:install, lazy:component, lazy:preset, lazy:template, lazy:skill)',
                    'category' => 'Getting Started',
                    'url' => route('docs.installation'),
                    'keywords' => 'install installation cli artisan composer lazy:install lazy:component lazy:preset lazy:template lazy:skill setup',
                    'action' => null,
                ],
                [
                    'title' => 'Motion Utility',
                    'description' => 'Core animation presets, stagger, sequence, scroll, count-up, and playground',
                    'category' => 'Getting Started',
                    'url' => route('docs.motion'),
                    'keywords' => 'motion animation animate lazymotion data-lazy-motion preset stagger sequence scroll count bounce spring playground',
                    'action' => null,
                ],
                [
                    'title' => 'Preferences',
                    'description' => 'Customize theme, surface, font, and sidebar mode',
                    'category' => 'Quick Action',
                    'url' => null,
                    'keywords' => 'preferences appearance theme dark light surface font settings',
                    'action' => 'settings',
                ],
            ],
        ],
    ];

    foreach ($navigation ?? [] as $category => $items) {
        $groupItems = [];
        foreach ($items as $item) {
            $groupItems[] = [
                'title' => $item['title'],
                'description' => $item['description'] ?? '',
                'category' => ucfirst($category),
                'url' => $item['url'],
                'keywords' => strtolower($item['title'] . ' ' . $item['slug'] . ' ' . $category . ' ' . ($item['description'] ?? '')),
                'action' => null,
            ];
        }

        if ($groupItems !== []) {
            $searchGroups[] = [
                'label' => ucfirst($category),
                'items' => $groupItems,
            ];
        }
    }
@endphp

<x-lazy::dialog
    id="lazy-docs-search"
    position="top"
    size="md"
    :bare="true"
    :closeButton="false"
    aria-label="Search documentation"
>
    <div id="lazy-docs-search-root" class="flex flex-col overflow-hidden">
        {{-- Search Input --}}
        <div class="flex items-center gap-3 border-b border-subtle/60 px-4 py-3">
            <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.75" aria-hidden="true">
                <circle cx="11.5" cy="11.5" r="8.5" />
                <path d="M18.5 18.5 22 22" />
            </svg>
            <input
                id="lazy-docs-search-input"
                type="search"
                autocomplete="off"
                spellcheck="false"
                placeholder="Search components or pages..."
                class="min-w-0 flex-1 bg-transparent text-sm text-primary placeholder:text-muted focus:outline-none [&::-webkit-search-cancel-button]:hidden"
            >
            <button
                type="button"
                data-lazy-dialog-close
                class="hidden rounded-md border border-subtle/70 bg-elevated/70 px-1.5 py-0.5 font-mono text-[10px] font-medium text-muted transition-colors hover:text-primary sm:inline-flex"
            >
                ESC
            </button>
        </div>

        {{-- Results List --}}
        <div id="lazy-docs-search-list" class="max-h-[min(56dvh,24rem)] overflow-y-auto p-2">
            @foreach ($searchGroups as $group)
                <div data-search-group class="mb-2 last:mb-0">
                    <div class="px-2.5 py-1.5 text-[11px] font-medium tracking-wide text-muted uppercase">
                        {{ $group['label'] }}
                    </div>

                    <div class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            @if ($item['action'] === 'settings')
                                <button
                                    type="button"
                                    data-search-item
                                    data-search-action="settings"
                                    data-search-text="{{ $item['keywords'] }}"
                                    class="group flex w-full items-center justify-between gap-3 rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-elevated/80 data-[active=true]:bg-elevated"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[13px] font-medium text-primary">{{ $item['title'] }}</div>
                                        @if ($item['description'])
                                            <div class="truncate text-xs text-muted">{{ $item['description'] }}</div>
                                        @endif
                                    </div>
                                    <span class="shrink-0 rounded-md border border-subtle/70 bg-card px-1.5 py-0.5 font-mono text-[10px] text-muted">
                                        ⌃D
                                    </span>
                                </button>
                            @else
                                <a
                                    href="{{ $item['url'] }}"
                                    wire:navigate
                                    data-search-item
                                    data-search-text="{{ $item['keywords'] }}"
                                    class="group flex w-full items-center justify-between gap-3 rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-elevated/80 data-[active=true]:bg-elevated"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[13px] font-medium text-primary">{{ $item['title'] }}</div>
                                        @if ($item['description'])
                                            <div class="truncate text-xs text-muted">{{ $item['description'] }}</div>
                                        @endif
                                    </div>
                                    <svg class="size-3.5 shrink-0 text-muted opacity-0 transition-opacity group-hover:opacity-100 group-data-[active=true]:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Empty State --}}
            <div id="lazy-docs-search-empty" hidden class="px-4 py-10 text-center">
                <p class="text-sm font-medium text-secondary">No matching results</p>
                <p class="mt-1 text-xs text-muted">Try searching for another component name or keyword.</p>
            </div>
        </div>

        {{-- Footer Hints --}}
        <div class="hidden items-center justify-between border-t border-subtle/60 bg-elevated/30 px-4 py-2 text-[11px] text-muted sm:flex">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1">
                    <kbd class="rounded border border-subtle/70 bg-card px-1 py-0.5 font-mono text-[10px]">↑↓</kbd>
                    Navigate
                </span>
                <span class="inline-flex items-center gap-1">
                    <kbd class="rounded border border-subtle/70 bg-card px-1 py-0.5 font-mono text-[10px]">↵</kbd>
                    Open
                </span>
            </div>
            <span class="inline-flex items-center gap-1">
                <kbd class="rounded border border-subtle/70 bg-card px-1 py-0.5 font-mono text-[10px]">⌘K</kbd>
                Toggle
            </span>
        </div>
    </div>
</x-lazy::dialog>
