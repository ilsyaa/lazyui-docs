@extends('presets.sidebar-inset.layouts.app')

@section('title', 'Sidebar Inset — Presets')

@section('breadcrumb')
    <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-xs whitespace-nowrap text-muted">
        <span class="hidden sm:inline">Presets</span>
        <svg class="hidden size-3 shrink-0 text-muted/60 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
        </svg>
        <span class="truncate font-medium text-primary">Sidebar Inset</span>
    </nav>
@endsection

@section('content')
    <x-lazy::layout.container size="wide" class="space-y-6">
        {{-- Page Header --}}
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-primary">Sidebar Inset</h1>
            <p class="mt-1 text-sm text-secondary">
                Collapsible sidebar shell with minimal icon rail, flyout submenus, and adaptive theme settings.
            </p>
        </div>

        {{-- Install Guide Card --}}
        <section class="lazy-surface rounded-2xl bg-card p-6">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-primary">Install this preset</h2>
                    <p class="mt-1 text-sm text-secondary">
                        Generate the layout files, starter view, and route file into your application using Artisan.
                    </p>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-subtle/60 bg-elevated/60 px-4 py-3">
                <code id="preset-install-cmd" class="truncate font-mono text-xs text-primary sm:text-[13px]">php artisan lazy:preset admin --preset=sidebar-inset</code>
                <button
                    type="button"
                    onclick="navigator.clipboard?.writeText(document.getElementById('preset-install-cmd').textContent.trim()).then(() => window.LazyToast?.success?.('Copied', 'Artisan command copied to clipboard.'))"
                    class="inline-flex h-7 shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-subtle/60 bg-card px-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                    Copy
                </button>
            </div>

            <div class="mt-5 grid gap-4 border-t border-subtle/60 pt-5 text-xs sm:grid-cols-3">
                <div>
                    <p class="font-medium text-primary">1. Layout &amp; Partials</p>
                    <p class="mt-1 text-muted">
                        Published to <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/admin/layouts/</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">2. Starter Page</p>
                    <p class="mt-1 text-muted">
                        Edit content in <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/admin/index.blade.php</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">3. Shortcuts</p>
                    <p class="mt-1 text-muted">
                        Press <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">Ctrl+B</kbd> for minimal sidebar or <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">Ctrl+D</kbd> for theme
                    </p>
                </div>
            </div>
        </section>
    </x-lazy::layout.container>
@endsection
