@extends('docs.layouts.app')

@section('title', 'Installation & CLI — LazyUI Docs')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}" navigate>Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>Getting Started</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item active>Installation</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@php
$composerCode = 'composer require ilsyaa/lazyui';

$installCode = 'php artisan lazy:install';

$presetCode = <<<'BASH'
# Interactive preset selection, or specify directly:
php artisan lazy:preset admin --preset=sidebar-inset
php artisan lazy:preset app --preset=topbar
php artisan lazy:preset workspace --preset=dual-sidebar
BASH;

$viteCode = <<<'BLADE'
<head>
    ...
    <script src="{{ asset('lazy/theme.js') }}" data-navigate-once></script>
    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
</head>
BLADE;

$componentCode = <<<'BASH'
# Publish individual components as needed
php artisan lazy:component button
php artisan lazy:component form
php artisan lazy:component stat
php artisan lazy:component datatable

# Or publish all available components at once
php artisan lazy:component all

# Skip automatic npm install for external packages (chart, datatable, tiptap, etc.)
php artisan lazy:component datatable --no-npm
BASH;

$templateCode = <<<'BASH'
php artisan lazy:template
BASH;

$skillCode = <<<'BASH'
# Interactive target selection (.agents, .claude, .cursor, or custom)
php artisan lazy:skill

# Publish directly without prompting
php artisan lazy:skill --target=.agents/skills/lazyui --force
BASH;

$commandSummaryRows = [
    ['name' => 'lazy:install', 'type' => 'artisan', 'default' => '—', 'description' => 'Required first step: installs core CSS tokens, core JS (LazyUI, LazyBaseComponent, animate, LazyMotion), and public/lazy/theme.js.'],
    ['name' => 'lazy:preset {path}', 'type' => '--preset=', 'default' => 'interactive', 'description' => 'Optional (if you want a ready-made shell): generates a full layout preset (sidebar-inset, topbar, or dual-sidebar) with views, JS, and routes.'],
    ['name' => 'lazy:component {name}', 'type' => '--silent, --no-npm', 'default' => '—', 'description' => 'Publishes a Blade component (<x-lazy::name>) along with its companion JS/CSS and npm dependencies, or pass "all".'],
    ['name' => 'lazy:template', 'type' => 'interactive', 'default' => '—', 'description' => 'Optional: launches an interactive step-by-step generator for ready-to-use feature templates (e.g. CRUD with DataTable).'],
    ['name' => 'lazy:skill', 'type' => '--target=, --force', 'default' => 'interactive', 'description' => 'Optional: publishes SKILL.md and references/ into your AI coding agent directory (.agents, .claude, .cursor, or custom).'],
];
@endphp

@section('content')
    <div class="mx-auto flex w-full max-w-6xl items-start gap-10">
        <div data-docs-article class="min-w-0 flex-1 space-y-12 pb-16">
            {{-- Header --}}
            <header class="space-y-3 border-b border-subtle/80 pb-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-medium text-muted">Getting Started</p>
                        <h1 class="mt-1 text-2xl font-medium tracking-tight text-primary">Installation & CLI Commands</h1>
                        <p class="mt-1.5 text-sm leading-relaxed text-secondary">
                            Follow these steps in order — from installing LazyUI core, choosing a layout preset or your own layout, to publishing components.
                        </p>
                    </div>
                    <code class="shrink-0 self-start rounded-md bg-elevated px-2.5 py-1 font-mono text-xs text-primary">
                        ilsyaa/lazyui
                    </code>
                </div>

                {{-- Quick Flow Summary --}}
                <div class="grid gap-2.5 pt-2 sm:grid-cols-4">
                    <div class="rounded-xl border border-subtle bg-card px-3.5 py-2.5">
                        <span class="font-mono text-[11px] font-medium text-muted">Step 1</span>
                        <p class="mt-0.5 text-xs font-medium text-primary">Install Package & Core</p>
                    </div>
                    <div class="rounded-xl border border-subtle bg-card px-3.5 py-2.5">
                        <span class="font-mono text-[11px] font-medium text-muted">Step 2</span>
                        <p class="mt-0.5 text-xs font-medium text-primary">Setup Layout / Vite</p>
                    </div>
                    <div class="rounded-xl border border-subtle bg-card px-3.5 py-2.5">
                        <span class="font-mono text-[11px] font-medium text-muted">Step 3</span>
                        <p class="mt-0.5 text-xs font-medium text-primary">Publish Components & Build</p>
                    </div>
                    <div class="rounded-xl border border-subtle bg-card px-3.5 py-2.5">
                        <span class="font-mono text-[11px] font-medium text-muted">Step 4 (Optional)</span>
                        <p class="mt-0.5 text-xs font-medium text-primary">Publish AI Agent Skill</p>
                    </div>
                </div>
            </header>

            {{-- Step 1 --}}
            <x-docs.section
                id="step-1-install"
                title="Step 1 — Install Package & Core"
                description="Run this first in any new or existing Laravel application."
            >
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-primary">1.1 Require the package via Composer</p>
                        <x-docs.code lang="bash" :code="$composerCode" />
                    </div>

                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-primary">1.2 Run the core installer</p>
                        <x-docs.code lang="bash" :code="$installCode" />
                        <p class="text-xs text-secondary">
                            This copies theme CSS tokens (<code class="font-mono text-primary">resources/css/lazy/</code>), core JS including <code class="font-mono text-primary">LazyMotion</code> (<code class="font-mono text-primary">resources/js/lazy/core/</code>), and <code class="font-mono text-primary">public/lazy/theme.js</code>.
                        </p>
                    </div>
                </div>
            </x-docs.section>

            {{-- Step 2 --}}
            <x-docs.section
                id="step-2-layout"
                title="Step 2 — Prepare Your Layout (Choose One)"
                description="Decide whether you want to scaffold a LazyUI layout preset or wire LazyUI into your own existing Blade layout."
            >
                <div class="space-y-4">
                    <div class="lazy-surface space-y-3 rounded-2xl bg-card p-5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-medium text-primary">Option A: Generate a Layout Preset</h3>
                            <x-lazy::badge size="xs" variant="info">Recommended</x-lazy::badge>
                        </div>
                        <p class="text-xs leading-relaxed text-secondary">
                            Ideal for new admin panels or dashboards. Generates a complete layout shell (<code class="font-mono">app.blade.php</code>, sidebar/topbar, settings sheet, preset JS, and starter routes).
                        </p>
                        <x-docs.code lang="bash" :code="$presetCode" />
                        <p class="text-[11px] text-muted">
                            Note: reserved path names (<code class="font-mono">components</code>, <code class="font-mono">lazy</code>, <code class="font-mono">lazy-components</code>) cannot be used as <code class="font-mono">{path}</code>.
                        </p>
                    </div>

                    <div class="lazy-surface space-y-3 rounded-2xl bg-card p-5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-medium text-primary">Option B: Use Your Own Layout</h3>
                            <x-lazy::badge size="xs">Custom</x-lazy::badge>
                        </div>
                        <p class="text-xs leading-relaxed text-secondary">
                            Already have a Blade layout? Include <code class="font-mono">theme.js</code> and the LazyUI Vite entry points inside your layout <code class="font-mono">&lt;head&gt;</code>:
                        </p>
                        <x-docs.code lang="blade" :code="$viteCode" />
                    </div>
                </div>
            </x-docs.section>

            {{-- Step 3 --}}
            <x-docs.section
                id="step-3-components"
                title="Step 3 — Publish Components & Build Assets"
                description="Once core and your layout are ready, publish only the components you need."
            >
                <div class="space-y-4">
                    <x-docs.code lang="bash" :code="$componentCode" />
                    <p class="text-xs text-secondary">
                        Published Blade views live in <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">resources/views/lazy-components/</code> and are rendered with <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">&lt;x-lazy::name&gt;</code>. Run <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">npm run dev</code> during development or <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">npm run build</code> for production.
                    </p>
                </div>
            </x-docs.section>

            {{-- Step 4 --}}
            <x-docs.section
                id="step-4-templates"
                title="Step 4 — Generate Feature Templates (Optional)"
                description="Run the interactive generator to scaffold complete CRUD modules step by step."
            >
                <div class="space-y-3">
                    <x-docs.code lang="bash" :code="$templateCode" />
                    <p class="text-xs text-secondary">
                        The CLI walks you through selecting a template, resource name, UI style (Sheet or Page), and target layout panel.
                    </p>
                </div>
            </x-docs.section>

            {{-- Step 5 --}}
            <x-docs.section
                id="step-5-skill"
                title="Step 5 — Publish AI Agent Skill (Optional)"
                description="Publish SKILL.md and all component + LazyMotion references into your AI coding assistant directory."
            >
                <x-docs.code lang="bash" :code="$skillCode" />
            </x-docs.section>

            {{-- Command Reference --}}
            <x-docs.section
                id="command-reference"
                title="CLI Command Reference"
                description="Quick summary of all Artisan commands provided by LazyUI."
            >
                <x-docs.api-table :rows="$commandSummaryRows" />
            </x-docs.section>
        </div>

        <x-docs.toc />
    </div>
@endsection
