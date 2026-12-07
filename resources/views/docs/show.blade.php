@extends('docs.layouts.app')

@section('title', $doc['title'] . ' — LazyUI Docs')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}" navigate>Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>{{ $doc['category'] }}</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item active>{{ $doc['title'] }}</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@section('content')
    <div class="mx-auto flex w-full max-w-6xl items-start gap-10">
        <div data-docs-article class="min-w-0 flex-1 space-y-12 pb-16">
            {{-- 1. Header --}}
            <header class="space-y-3 border-b border-subtle/80 pb-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-medium text-muted">{{ $doc['category'] }}</p>
                        <h1 class="mt-1 text-2xl font-medium tracking-tight text-primary">{{ $doc['title'] }}</h1>
                        @if ($doc['description'])
                            <p class="mt-1.5 text-sm leading-relaxed text-secondary">{{ $doc['description'] }}</p>
                        @endif
                    </div>

                    @if ($doc['component'])
                        <code class="shrink-0 self-start rounded-md bg-elevated px-2.5 py-1 font-mono text-xs text-primary">
                            {{ $doc['component'] }}
                        </code>
                    @endif
                </div>

                @if (! empty($spec['presets']))
                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                        <span class="text-xs text-muted">Compatible presets:</span>
                        @foreach ($spec['presets'] as $preset)
                            <span class="rounded-md border border-subtle bg-card px-2 py-0.5 font-mono text-[11px] text-secondary">{{ $preset }}</span>
                        @endforeach
                    </div>
                @endif
            </header>

            {{-- 2. Installation --}}
            <x-docs.section
                id="installation"
                title="Installation"
                description="Publish the component and its assets directly into your application via Artisan."
            >
                <x-docs.code lang="bash" :code="'php artisan lazy:component ' . $installComponent" />

                @if (! empty($spec['composer']))
                    <div class="space-y-2 pt-1">
                        <p class="text-xs text-secondary">
                            Optional backend package for Server-Side Rendering (SSR) via Composer:
                        </p>
                        <x-docs.code
                            lang="bash"
                            :code="'composer require ' . implode(' ', array_keys($spec['composer']))"
                        />
                    </div>
                @endif
            </x-docs.section>

            {{-- 3. Examples (Basic Usage first, followed by variations) --}}
            <x-docs.section id="examples" title="Examples">
                @includeIf('docs.previews.' . $doc['slug'])
            </x-docs.section>

            {{-- 4. API Reference: Props --}}
            @if (! empty($spec['props']))
                <x-docs.section
                    id="props"
                    title="Props"
                    description="Blade component properties and default values."
                >
                    <div class="space-y-6">
                        @foreach ($spec['props'] as $componentTag => $rows)
                            <x-docs.api-table
                                variant="props"
                                :title="count($spec['props']) > 1 ? $componentTag : null"
                                :rows="$rows"
                            />
                        @endforeach
                    </div>
                </x-docs.section>
            @endif

            {{-- 5. API Reference: Slots --}}
            @if (! empty($spec['slots']))
                <x-docs.section
                    id="slots"
                    title="Slots"
                    description="Named and default Blade slots accepted by this component."
                >
                    <x-docs.api-table variant="slots" :rows="$spec['slots']" />
                </x-docs.section>
            @endif

            {{-- 6. API Reference: Events --}}
            @if (! empty($spec['events']))
                <x-docs.section
                    id="events"
                    title="Events"
                    description="DOM CustomEvents and lifecycle hooks emitted by this component."
                >
                    <x-docs.api-table variant="events" :rows="$spec['events']" />
                </x-docs.section>
            @endif

            {{-- 7. API Reference: JavaScript API --}}
            @if (! empty($spec['js_api']))
                <x-docs.section
                    id="javascript-api"
                    :title="$spec['js_api']['title'] ?? 'JavaScript API'"
                    :description="$spec['js_api']['description'] ?? 'Programmatic browser helpers exposed on window.'"
                >
                    @if (! empty($spec['js_api']['methods']))
                        <x-docs.api-table variant="methods" :rows="$spec['js_api']['methods']" />
                    @endif

                    @if (! empty($spec['js_api']['example']))
                        <x-docs.code lang="js" :code="$spec['js_api']['example']" />
                    @endif
                </x-docs.section>
            @endif

            {{-- 8. Details & Notes --}}
            @if (! empty($spec['notes']))
                <x-docs.section
                    id="notes"
                    title="Details & Notes"
                    description="Behavioral details, accessibility, and integration notes."
                >
                    <x-docs.notes :notes="$spec['notes']" />
                </x-docs.section>
            @endif

            {{-- 9. Published Files & Dependencies --}}
            @if ($publishedFiles !== [] || $npmPackages !== [] || ! empty($spec['composer']))
                <x-docs.section
                    id="published-files"
                    title="Published Files"
                    description="Files copied into your application and external packages managed by lazy:component."
                >
                    <x-docs.published-files
                        :files="$publishedFiles"
                        :npm="$npmPackages"
                        :composer="$spec['composer'] ?? []"
                    />
                </x-docs.section>
            @endif
        </div>

        {{-- Right-hand Sticky Table of Contents --}}
        <x-docs.toc />
    </div>
@endsection
