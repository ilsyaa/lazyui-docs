@extends('admin.layouts.app')

@section('title', 'Example')

@section('content')
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs text-secondary">
        <span class="font-medium text-primary">{{ ucfirst('admin') }} Inc.</span>
        <span class="text-muted">/</span>
        <span>Home</span>
    </nav>

    {{-- Page Heading + Actions --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-semibold tracking-tight text-primary">Dashboard</h1>

        <div class="flex items-center gap-2">
            <button
                type="button"
                class="lazy-control inline-flex items-center justify-center rounded-lg bg-elevated px-3.5 py-2 text-sm font-medium text-primary transition-colors hover:bg-elevated/80"
            >
                Export
            </button>
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg bg-accent px-3.5 py-2 text-sm font-medium text-accent-foreground transition-opacity hover:opacity-90"
            >
                Add item
            </button>
        </div>
    </div>

    {{-- Adaptive Surface Card (shadow / border / flat) --}}
    <section class="lazy-surface rounded-2xl bg-card p-6">
        <h2 class="text-base font-semibold text-primary">Welcome to {{ ucfirst('admin') }}</h2>
        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-secondary">
            Buka <strong class="font-medium text-primary">Settings</strong> di sidebar untuk mengganti tema (Light / Dark / Auto) dan gaya permukaan (Shadow / Border / Flat), atau tekan <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">Ctrl + D</kbd>.
        </p>

        <div class="mt-5 flex flex-wrap items-center gap-2.5">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg bg-accent px-4 py-2 text-sm font-medium text-accent-foreground transition-opacity hover:opacity-90"
            >
                Primary Button
            </button>
            <button
                type="button"
                class="lazy-control inline-flex items-center justify-center rounded-lg bg-elevated px-4 py-2 text-sm font-medium text-primary transition-colors hover:bg-elevated/80"
            >
                Secondary Button
            </button>
        </div>
    </section>
@endsection
