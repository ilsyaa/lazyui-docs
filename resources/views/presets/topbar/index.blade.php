@extends('presets.topbar.layouts.app')

@section('title', 'Topbar — Presets')

@section('content')
    <x-lazy::layout.container size="wide" class="space-y-6">
        {{-- Page Header --}}
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-primary">Topbar</h1>
            <p class="mt-1 text-sm text-secondary">
                Horizontal navigation shell with nested dropdown menus, automatic overflow handling, and adaptive theme settings.
            </p>
        </div>

        {{-- Install Guide Card --}}
        <section class="lazy-surface rounded-2xl bg-card p-6">
            <div>
                <h2 class="text-base font-semibold text-primary">Install this preset</h2>
                <p class="mt-1 text-sm text-secondary">
                    Generate the navbar layout, starter view, and route file into your application using Artisan.
                </p>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-subtle/60 bg-elevated/60 px-4 py-3">
                <code id="preset-topbar-install-cmd" class="truncate font-mono text-xs text-primary sm:text-[13px]">php artisan lazy:preset app --preset=topbar</code>
                <button
                    type="button"
                    onclick="navigator.clipboard?.writeText(document.getElementById('preset-topbar-install-cmd').textContent.trim()).then(() => window.LazyToast?.success?.('Copied', 'Artisan command copied to clipboard.'))"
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
                    <p class="font-medium text-primary">1. Layout &amp; Navbar</p>
                    <p class="mt-1 text-muted">
                        Published to <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/app/layouts/</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">2. Starter Page</p>
                    <p class="mt-1 text-muted">
                        Edit content in <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/app/index.blade.php</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">3. Shortcut</p>
                    <p class="mt-1 text-muted">
                        Press <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">Ctrl+D</kbd> to toggle light/dark theme
                    </p>
                </div>
            </div>
        </section>
    </x-lazy::layout.container>
@endsection
