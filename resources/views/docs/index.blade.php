@extends('docs.layouts.app')

@section('title', 'LazyUI Documentation')

@section('header')
    <x-lazy::layout.header>
        <x-lazy::breadcrumb>
            <x-lazy::breadcrumb.item>LazyUI</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item active>Docs</x-lazy::breadcrumb.item>
        </x-lazy::breadcrumb>

        <x-slot:actions>
            @include('docs.layouts.header-actions')
        </x-slot:actions>
    </x-lazy::layout.header>
@endsection

@section('content')
    <x-lazy::layout.container size="md">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-medium tracking-tight text-primary">Components</h1>
                <p class="mt-1 text-sm text-secondary">
                    Komponen UI copy-paste untuk Laravel Blade dan Tailwind CSS v4.
                </p>
            </div>

            <x-lazy::button variant="secondary" data-lazy-sheet-open="lazy-settings-sheet">
                Customize Theme
            </x-lazy::button>
        </div>

        <div class="space-y-8">
            @foreach ($navigation as $category => $items)
                @continue($items === [])
                <section>
                    <h2 class="mb-3 text-xs font-medium text-muted">{{ ucfirst($category) }}</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($items as $item)
                            <a
                                href="{{ $item['url'] }}"
                                wire:navigate
                                class="lazy-surface group block rounded-2xl bg-card p-5 transition-colors duration-150 hover:bg-elevated/50"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-base font-medium text-primary">{{ $item['title'] }}</h3>
                                    @if ($item['component'])
                                        <code class="rounded-md bg-elevated px-1.5 py-0.5 font-mono text-xs text-secondary">{{ $item['component'] }}</code>
                                    @endif
                                </div>
                                @if ($item['description'])
                                    <p class="mt-2 text-sm leading-relaxed text-secondary">{{ $item['description'] }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </x-lazy::layout.container>
@endsection
