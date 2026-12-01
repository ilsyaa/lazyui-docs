@extends('docs.layouts.app')

@section('title', $doc['title'] . ' — LazyUI Docs')

@section('header')
    <x-lazy::layout.header>
        <x-lazy::breadcrumb>
            <x-lazy::breadcrumb.item href="{{ route('docs.index') }}" navigate>Docs</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item>{{ $doc['category'] }}</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item active>{{ $doc['title'] }}</x-lazy::breadcrumb.item>
        </x-lazy::breadcrumb>

        <x-slot:actions>
            @include('docs.layouts.header-actions')
        </x-slot:actions>
    </x-lazy::layout.header>
@endsection

@section('content')
    @php
        $installComponent = match ($doc['slug']) {
            'container', 'nav' => 'layout',
            default => $doc['slug'],
        };
    @endphp

    <x-lazy::layout.container size="md">
        {{-- Header --}}
        <header class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-medium tracking-tight text-primary">{{ $doc['title'] }}</h1>
                @if ($doc['description'])
                    <p class="mt-1.5 text-sm leading-relaxed text-secondary">{{ $doc['description'] }}</p>
                @endif
            </div>

            @if ($doc['component'])
                <code class="shrink-0 self-start rounded-md bg-elevated px-2 py-1 font-mono text-xs text-primary">
                    {{ $doc['component'] }}
                </code>
            @endif
        </header>

        {{-- Install & Initial Setup --}}
        <section class="mb-10 space-y-4">
            <div class="space-y-2.5">
                <h2 class="text-base font-medium text-primary">Instalasi</h2>
                <p class="text-sm text-secondary">
                    Jalankan perintah ini untuk mem-publish komponen ke
                    <code class="rounded-md bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">resources/views/lazy-components</code>.
                </p>
                <x-docs.code lang="bash" :code="'php artisan lazy:component ' . $installComponent" />
            </div>

            @if (! empty($setupHtml))
                <div class="lazy-prose pt-1">
                    {!! $setupHtml !!}
                </div>
            @endif
        </section>

        {{-- Live Previews --}}
        @includeIf('docs.previews.' . $doc['slug'])

        {{-- API & Reference --}}
        @if (trim($html) !== '')
            <article class="lazy-prose">
                {!! $html !!}
            </article>
        @endif
    </x-lazy::layout.container>
@endsection
