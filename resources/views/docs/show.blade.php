@extends('docs.layouts.app')

@section('title', $doc['title'] . ' — LazyUI Docs')

@section('content')
    <div class="max-w-4xl">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs text-secondary">
            <a href="{{ route('docs.index') }}" class="font-medium text-primary hover:underline">Docs</a>
            <span class="text-muted">/</span>
            <span>{{ $doc['category'] }}</span>
            <span class="text-muted">/</span>
            <span>{{ $doc['title'] }}</span>
        </nav>

        {{-- Header --}}
        <header class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-primary">{{ $doc['title'] }}</h1>
                @if ($doc['description'])
                    <p class="mt-1.5 text-sm leading-relaxed text-secondary">{{ $doc['description'] }}</p>
                @endif
            </div>

            @if ($doc['component'])
                <code class="shrink-0 self-start rounded-lg bg-elevated px-2.5 py-1 font-mono text-xs text-primary">
                    {{ $doc['component'] }}
                </code>
            @endif
        </header>

        {{-- Live Preview for Sheet --}}
        @if ($doc['slug'] === 'sheet')
            <section class="lazy-surface mb-8 rounded-2xl bg-card p-6">
                <h2 class="text-sm font-semibold text-primary">Live Preview</h2>
                <p class="mt-1 text-xs text-secondary">Klik tombol di bawah untuk mencoba animasi &amp; posisi sheet secara langsung.</p>

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" data-lazy-sheet-open="docs-sheet-right" class="rounded-lg bg-accent px-3.5 py-2 text-sm font-medium text-accent-foreground">Right</button>
                    <button type="button" data-lazy-sheet-open="docs-sheet-left" class="lazy-control rounded-lg bg-elevated px-3.5 py-2 text-sm font-medium text-primary">Left</button>
                    <button type="button" data-lazy-sheet-open="docs-sheet-top" class="lazy-control rounded-lg bg-elevated px-3.5 py-2 text-sm font-medium text-primary">Top</button>
                    <button type="button" data-lazy-sheet-open="docs-sheet-bottom" class="lazy-control rounded-lg bg-elevated px-3.5 py-2 text-sm font-medium text-primary">Bottom</button>
                </div>

                <x-lazy::sheet id="docs-sheet-right" title="Right Sheet" description="Floating sheet from the right edge." side="right" size="md">
                    <p class="text-sm text-secondary">Konten preview sheet kanan. Coba buka sheet kedua di atasnya untuk menguji stack levelling &amp; tombol Esc.</p>
                    <div class="mt-4">
                        <button type="button" data-lazy-sheet-open="docs-sheet-nested" class="lazy-control rounded-lg bg-elevated px-3.5 py-2 text-sm font-medium text-primary">
                            Open Stacked Sheet (Level 2)
                        </button>
                    </div>
                </x-lazy::sheet>
                <x-lazy::sheet id="docs-sheet-nested" title="Stacked Sheet (Level 2)" description="Tekan Esc untuk menutup sheet ini saja tanpa menutup sheet di bawahnya." side="right" size="sm">
                    <p class="text-sm text-secondary">Sheet ini berada di level 2. Cek <code>LazySheet.active()</code> di console browser.</p>
                    <x-slot:footer>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="window.LazySheet?.closeAll()" class="lazy-control rounded-lg bg-elevated px-3 py-1.5 text-xs font-medium text-primary">Close All</button>
                            <button type="button" data-lazy-sheet-close class="rounded-lg bg-accent px-3 py-1.5 text-xs font-medium text-accent-foreground">Close Top</button>
                        </div>
                    </x-slot:footer>
                </x-lazy::sheet>
                <x-lazy::sheet id="docs-sheet-left" title="Left Sheet" description="Floating sheet from the left edge." side="left" size="sm">
                    <p class="text-sm text-secondary">Konten preview sheet kiri.</p>
                </x-lazy::sheet>
                <x-lazy::sheet id="docs-sheet-top" title="Top Sheet" description="Floating sheet from the top edge." side="top" size="sm">
                    <p class="text-sm text-secondary">Konten preview sheet atas.</p>
                </x-lazy::sheet>
                <x-lazy::sheet id="docs-sheet-bottom" title="Bottom Sheet" description="Floating sheet from the bottom edge." side="bottom" size="sm">
                    <p class="text-sm text-secondary">Konten preview sheet bawah.</p>
                </x-lazy::sheet>
            </section>
        @elseif ($doc['slug'] === 'button')
            <section class="lazy-surface mb-8 space-y-5 rounded-2xl bg-card p-6">
                <div>
                    <h2 class="text-sm font-semibold text-primary">Live Preview</h2>
                    <p class="mt-1 text-xs text-secondary">Varian, ukuran, ikon, loading state, dan button group.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-lazy::button>Primary</x-lazy::button>
                    <x-lazy::button variant="secondary">Secondary</x-lazy::button>
                    <x-lazy::button variant="outline">Outline</x-lazy::button>
                    <x-lazy::button variant="ghost">Ghost</x-lazy::button>
                    <x-lazy::button variant="danger">Danger</x-lazy::button>
                    <x-lazy::button variant="success">Success</x-lazy::button>
                    <x-lazy::button variant="warning">Warning</x-lazy::button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-lazy::button size="xs" variant="secondary">Extra Small</x-lazy::button>
                    <x-lazy::button size="sm" variant="secondary">Small</x-lazy::button>
                    <x-lazy::button size="md" variant="secondary">Medium</x-lazy::button>
                    <x-lazy::button size="lg" variant="secondary">Large</x-lazy::button>
                    <x-lazy::button shape="pill">Pill</x-lazy::button>
                    <x-lazy::button :loading="true">Loading</x-lazy::button>
                    <x-lazy::button variant="secondary" square aria-label="Add">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </x-slot:icon>
                    </x-lazy::button>
                </div>

                <div>
                    <x-lazy::button.group>
                        <x-lazy::button variant="secondary" size="sm">Day</x-lazy::button>
                        <x-lazy::button variant="secondary" size="sm">Week</x-lazy::button>
                        <x-lazy::button variant="secondary" size="sm">Month</x-lazy::button>
                    </x-lazy::button.group>
                </div>
            </section>
        @endif

        {{-- Rendered Markdown Content --}}
        <article class="lazy-prose">
            {!! $html !!}
        </article>
    </div>
@endsection
