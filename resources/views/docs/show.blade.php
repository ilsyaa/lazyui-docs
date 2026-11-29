@extends('docs.layouts.app')

@section('title', $doc['title'] . ' — LazyUI Docs')

@section('content')
    @php
        $installComponent = match ($doc['slug']) {
            'container', 'nav' => 'layout',
            default => $doc['slug'],
        };
    @endphp

    <x-lazy::layout.container size="md">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs text-secondary">
            <a href="{{ route('docs.index') }}" wire:navigate class="font-medium text-primary hover:underline">Docs</a>
            <span class="text-muted">/</span>
            <span>{{ $doc['category'] }}</span>
            <span class="text-muted">/</span>
            <span>{{ $doc['title'] }}</span>
        </nav>

        {{-- Header --}}
        <header class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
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

        {{-- Install Command Bar --}}
        <div class="mb-10 space-y-2.5">
            <p class="text-sm text-secondary">
                Before you can use this component, run this command to publish it to
                <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">resources/views/lazy-components</code>.
            </p>
            <x-docs.code lang="bash" :code="'php artisan lazy:component ' . $installComponent" />
        </div>

        {{-- Tabbed Live Previews (Preview | Code) --}}
        @includeIf('docs.previews.' . $doc['slug'])

        {{-- Rendered Markdown Content --}}
        <article class="lazy-prose">
            {!! $html !!}
        </article>
    </x-lazy::layout.container>
@endsection
