@extends('docs.layouts.app')

@section('title', 'Motion — LazyUI Docs')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}" navigate>Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>Getting Started</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item active>Motion</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@php
$presetOptions = [
    ['value' => 'fade-up', 'label' => 'fade-up (Entrance)'],
    ['value' => 'fade-down', 'label' => 'fade-down (Entrance)'],
    ['value' => 'fade-in', 'label' => 'fade-in (Entrance)'],
    ['value' => 'slide-left', 'label' => 'slide-left (Entrance)'],
    ['value' => 'slide-right', 'label' => 'slide-right (Entrance)'],
    ['value' => 'zoom-in', 'label' => 'zoom-in (Scale)'],
    ['value' => 'zoom-out', 'label' => 'zoom-out (Scale)'],
    ['value' => 'blur-in', 'label' => 'blur-in (Blur Reveal)'],
    ['value' => 'flip-up', 'label' => 'flip-up (3D Tilt)'],
    ['value' => 'pop', 'label' => 'pop (Spring)'],
    ['value' => 'bounce', 'label' => 'bounce (Attention)'],
    ['value' => 'pulse', 'label' => 'pulse (Attention)'],
    ['value' => 'shake', 'label' => 'shake (Error / Alert)'],
    ['value' => 'wiggle', 'label' => 'wiggle (Playful)'],
    ['value' => 'float', 'label' => 'float (Continuous)'],
    ['value' => 'count', 'label' => 'count (Numeric Roll)'],
    ['value' => 'custom', 'label' => 'custom (JSON Keyframes)'],
];

$quickPresets = ['fade-up', 'blur-in', 'flip-up', 'zoom-in', 'pop', 'bounce', 'shake', 'wiggle', 'float', 'count'];

$sequenceCode = <<<'JS'
await LazyMotion.sequence([
    ['#seq-badge', 'pop'],
    ['#seq-title', 'blur-in', { distance: 12 }],
    ['#seq-value', 'count', { from: 0, to: '$94,200', duration: 0.8 }],
    ['#seq-cta', 'bounce'],
]);
JS;

$registerCode = <<<'JS'
// Register once in resources/js/app.js
LazyMotion.register(
    'hero-drop',
    ({ distance = 24 } = {}) => ({
        keyframes: { opacity: [0, 1], y: [-distance, 0], scale: [0.94, 1] },
        options: { ...LazyMotion.SPRING.snappy },
    }),
);

// Then use anywhere in Blade or JS:
// <div data-lazy-motion="hero-drop" data-motion-distance="32">...</div>
LazyMotion.preset('hero-drop', '#hero-card');
JS;

$scrollCode = <<<'JS'
// Bind a reading progress bar to the docs scroll container
LazyMotion.scroll(
    '#reading-progress',
    { scaleX: [0, 1] },
    { container: document.querySelector('.lazy-main') },
);
JS;

$attributeRows = [
    ['name' => 'data-lazy-motion', 'type' => 'string', 'default' => '—', 'description' => 'Preset name: fade-in, fade-up, fade-down, slide-left, slide-right, zoom-in, zoom-out, blur-in, flip-up, pop, bounce, pulse, shake, wiggle, float, count, custom, or any registered preset.'],
    ['name' => 'data-motion-trigger', 'type' => 'string', 'default' => "'load'", 'description' => 'When the animation runs: load, scroll (IntersectionObserver), hover, or click.'],
    ['name' => 'data-motion-delay', 'type' => 'number', 'default' => '0', 'description' => 'Delay before animation starts, in seconds.'],
    ['name' => 'data-motion-duration', 'type' => 'number', 'default' => 'preset', 'description' => 'Override animation duration in seconds.'],
    ['name' => 'data-motion-distance', 'type' => 'number', 'default' => 'preset', 'description' => 'Override slide/lift distance in pixels for directional presets (fade-up, slide-left, blur-in, shake, float, etc.).'],
    ['name' => 'data-motion-scale', 'type' => 'number', 'default' => 'preset', 'description' => 'Override initial or peak scale for pop, zoom-in, zoom-out, bounce, and pulse.'],
    ['name' => 'data-motion-ease', 'type' => 'string', 'default' => 'preset', 'description' => 'Override easing or spring: outExpo, outQuart, snappy, popover, bouncy, or soft.'],
    ['name' => 'data-motion-repeat', 'type' => 'number|string', 'default' => '—', 'description' => 'Repeat count (e.g. 2) or "infinite". Infinite animations auto-pause when scrolled off-screen.'],
    ['name' => 'data-motion-threshold', 'type' => 'number', 'default' => '0.1', 'description' => 'IntersectionObserver visibility threshold (0 to 1) when trigger="scroll".'],
    ['name' => 'data-motion-once', 'type' => 'boolean', 'default' => "'true'", 'description' => 'Run scroll/hover/click triggers once, or set "false" to replay on every trigger.'],
    ['name' => 'data-motion-keyframes', 'type' => 'json', 'default' => '—', 'description' => 'Custom Motion keyframes JSON object used with data-lazy-motion="custom".'],
    ['name' => 'data-lazy-motion-stagger', 'type' => 'string', 'default' => '—', 'description' => 'Stagger group preset applied sequentially to direct children (or [data-motion-item]).'],
    ['name' => 'data-motion-step', 'type' => 'number', 'default' => '0.06', 'description' => 'Delay step in seconds between items in a stagger group.'],
    ['name' => 'data-motion-from / to / bounce', 'type' => 'mixed', 'default' => '0 / text / true', 'description' => 'Numeric count-up controls when data-lazy-motion="count". Preserves currency, %, decimals, and commas.'],
];

$jsRows = [
    ['name' => 'LazyMotion.fadeIn / fadeUp / fadeDown / slideLeft / slideRight', 'type' => '(target, opts?)', 'default' => '—', 'description' => 'Directional entrance presets returning an interrupt-safe control array with .finished Promise and .stop().'],
    ['name' => 'LazyMotion.zoomIn / zoomOut / blurIn / flipUp / popIn', 'type' => '(target, opts?)', 'default' => '—', 'description' => 'Scale, blur-reveal, 3D tilt, and bouncy spring entrance presets.'],
    ['name' => 'LazyMotion.bounce / pulse / shake / wiggle / float', 'type' => '(target, opts?)', 'default' => '—', 'description' => 'Attention, feedback, and continuous ambient micro-interactions.'],
    ['name' => 'LazyMotion.play', 'type' => '(target, keyframes, opts?)', 'default' => '—', 'description' => 'Run custom Motion keyframes with interrupt-safe cancellation, wire:navigate cleanup, and transform/filter reset on finish.'],
    ['name' => 'LazyMotion.register / presets', 'type' => '(name, def, opts?) / ()', 'default' => '—', 'description' => 'Register custom presets usable in both JS and data-lazy-motion="name", or list all registered preset names.'],
    ['name' => 'LazyMotion.stagger', 'type' => '(targets, presetOrFn, opts?)', 'default' => '—', 'description' => 'Animate multiple elements sequentially with configurable step and delay.'],
    ['name' => 'LazyMotion.sequence', 'type' => '(steps)', 'default' => '—', 'description' => 'Choreograph different elements and presets sequentially with awaitable .finished and .stop().'],
    ['name' => 'LazyMotion.onReveal', 'type' => '(target, cb, opts?)', 'default' => '—', 'description' => 'Viewport-aware IntersectionObserver + requestAnimationFrame reveal helper with automatic cleanup.'],
    ['name' => 'LazyMotion.scroll', 'type' => '(targetOrCb, keyframes?, opts?)', 'default' => '—', 'description' => 'Scroll-linked progress animation powered by Motion scroll(), auto-cleaned on wire:navigate.'],
    ['name' => 'LazyMotion.countTo', 'type' => '(target, from, to, opts?)', 'default' => '—', 'description' => 'Numeric count-up with automatic formatting, repeating tick bounce, and settle bounce.'],
];
@endphp

@section('content')
    <div class="mx-auto flex w-full max-w-6xl items-start gap-10">
        <div data-docs-article class="min-w-0 flex-1 space-y-12 pb-16">
            {{-- 1. Header --}}
            <header class="space-y-3 border-b border-subtle/80 pb-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-medium text-muted">Getting Started</p>
                        <h1 class="mt-1 text-2xl font-medium tracking-tight text-primary">Motion Utility</h1>
                        <p class="mt-1.5 text-sm leading-relaxed text-secondary">
                            Extensible core animation utility powered by Motion. Installed automatically via <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">php artisan lazy:install</code> — featuring 15+ ready-to-use presets, attribute modifiers, custom preset registry, sequences, scroll-linked motion, and numeric count-up.
                        </p>
                    </div>
                    <code class="shrink-0 self-start rounded-md bg-elevated px-2.5 py-1 font-mono text-xs text-primary">
                        window.LazyMotion
                    </code>
                </div>
            </header>

            {{-- 2. Included Automatically --}}
            <x-docs.section
                id="installation"
                title="Included in Core"
                description="No separate component publish is needed. Core motion scripts are installed automatically with lazy:install."
            >
                <x-docs.code lang="bash" code="php artisan lazy:install" />
                <p class="text-xs text-secondary">
                    Source: <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">resources/js/lazy/core/motion.js</code>. Interrupt-safe per element, cleans up inline <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">transform</code>/<code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">filter</code> on finish, auto-pauses infinite animations off-screen, respects <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">prefers-reduced-motion</code>, and cleans up on <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">wire:navigate</code>.
                </p>
            </x-docs.section>

            {{-- 3. Interactive Motion Playground --}}
            <section id="playground" class="scroll-mt-20 space-y-4">
                <div>
                    <h2
                        data-docs-toc-heading
                        data-toc-id="playground"
                        data-toc-label="Interactive Playground"
                        data-toc-level="2"
                        class="text-lg font-medium tracking-tight text-primary"
                    >Interactive Motion Playground</h2>
                    <p class="mt-1 text-sm text-secondary">
                        Pick any built-in preset (or write custom JSON keyframes), tune duration, distance, scale, easing, and stagger, then copy the generated HTML or JS snippet.
                    </p>
                </div>

                {{-- Quick Preset Chips --}}
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach ($quickPresets as $qp)
                        <button
                            type="button"
                            data-mp-chip="{{ $qp }}"
                            class="cursor-pointer rounded-lg border border-subtle bg-card px-2.5 py-1 font-mono text-xs text-secondary transition-colors hover:border-strong hover:text-primary data-[active=true]:border-accent data-[active=true]:bg-accent/10 data-[active=true]:text-primary"
                        >{{ $qp }}</button>
                    @endforeach
                </div>

                {{-- Controls Panel --}}
                <div class="lazy-surface space-y-4 rounded-2xl bg-card p-4">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-1">
                            <label for="mp-preset" class="text-[11px] font-medium text-muted">Preset</label>
                            <x-lazy::select id="mp-preset" size="sm" value="fade-up" native :options="$presetOptions" />
                        </div>

                        <div class="space-y-1">
                            <label for="mp-trigger" class="text-[11px] font-medium text-muted">Trigger (HTML)</label>
                            <x-lazy::select
                                id="mp-trigger"
                                size="sm"
                                value="load"
                                native
                                :options="[
                                    ['value' => 'load', 'label' => 'load (Immediate)'],
                                    ['value' => 'scroll', 'label' => 'scroll (On Reveal)'],
                                    ['value' => 'hover', 'label' => 'hover (Mouse Enter)'],
                                    ['value' => 'click', 'label' => 'click (On Click)'],
                                ]"
                            />
                        </div>

                        <div data-mp-field="ease" class="space-y-1 transition-opacity">
                            <label for="mp-ease" class="text-[11px] font-medium text-muted">Ease / Spring</label>
                            <x-lazy::select
                                id="mp-ease"
                                size="sm"
                                value=""
                                native
                                :options="[
                                    ['value' => '', 'label' => 'Preset Default'],
                                    ['value' => 'outExpo', 'label' => 'outExpo'],
                                    ['value' => 'outQuart', 'label' => 'outQuart'],
                                    ['value' => 'snappy', 'label' => 'Spring: snappy'],
                                    ['value' => 'popover', 'label' => 'Spring: popover'],
                                    ['value' => 'bouncy', 'label' => 'Spring: bouncy'],
                                    ['value' => 'soft', 'label' => 'Spring: soft'],
                                ]"
                            />
                        </div>

                        <div data-mp-field="repeat" class="space-y-1 transition-opacity">
                            <label for="mp-repeat" class="text-[11px] font-medium text-muted">Repeat</label>
                            <x-lazy::select
                                id="mp-repeat"
                                size="sm"
                                value=""
                                native
                                :options="[
                                    ['value' => '', 'label' => 'None (Once)'],
                                    ['value' => '2', 'label' => '2 times'],
                                    ['value' => 'infinite', 'label' => 'Infinite (auto-pause)'],
                                ]"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                        <div class="space-y-1">
                            <label for="mp-duration" class="text-[11px] font-medium text-muted">Duration (s)</label>
                            <x-lazy::input id="mp-duration" type="number" size="sm" step="0.05" min="0.05" max="5" placeholder="auto" class="font-mono" />
                        </div>
                        <div class="space-y-1">
                            <label for="mp-delay" class="text-[11px] font-medium text-muted">Delay (s)</label>
                            <x-lazy::input id="mp-delay" type="number" size="sm" step="0.05" min="0" max="3" value="0" class="font-mono" />
                        </div>
                        <div data-mp-field="distance" class="space-y-1 transition-opacity">
                            <label for="mp-distance" class="text-[11px] font-medium text-muted">Distance (px)</label>
                            <x-lazy::input id="mp-distance" type="number" size="sm" step="2" min="0" max="80" placeholder="auto" class="font-mono" />
                        </div>
                        <div data-mp-field="scale" class="space-y-1 transition-opacity">
                            <label for="mp-scale" class="text-[11px] font-medium text-muted">Scale</label>
                            <x-lazy::input id="mp-scale" type="number" size="sm" step="0.02" min="0.5" max="1.5" placeholder="auto" class="font-mono" />
                        </div>
                        <div data-mp-field="step" class="space-y-1 transition-opacity">
                            <label for="mp-step" class="text-[11px] font-medium text-muted">Stagger Step (s)</label>
                            <x-lazy::input id="mp-step" type="number" size="sm" step="0.01" min="0.01" max="0.3" value="0.06" class="font-mono" />
                        </div>
                    </div>

                    <div id="mp-custom-wrap" hidden class="space-y-1">
                        <label for="mp-keyframes" class="text-[11px] font-medium text-muted">Custom Keyframes (JSON)</label>
                        <x-lazy::input
                            id="mp-keyframes"
                            type="text"
                            size="sm"
                            :value='json_encode(["opacity" => [0, 1], "y" => [16, 0], "rotate" => [-4, 0]])'
                            class="font-mono"
                        />
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-subtle/60 pt-3">
                        <div class="flex flex-wrap items-center gap-4">
                            <div data-mp-field="stagger" class="transition-opacity">
                                <x-lazy::switch id="mp-stagger" label="Stagger Grid (4 cards)" size="sm" />
                            </div>
                            <div id="mp-count-bounce-wrap" hidden>
                                <x-lazy::switch id="mp-count-bounce" label="Tick Bounce" size="sm" checked />
                            </div>
                            <span id="mp-caps-hint" class="font-mono text-[11px] text-muted"></span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-lazy::button id="mp-play" size="sm">Play Animation</x-lazy::button>
                            <x-lazy::button id="mp-stop" size="sm" variant="secondary">Stop / Reset</x-lazy::button>
                        </div>
                    </div>
                </div>

                {{-- Live Stage --}}
                <div class="flex min-h-56 items-center justify-center overflow-hidden rounded-xl border border-subtle bg-canvas p-8" style="perspective: 800px;">
                    {{-- Single Stage --}}
                    <div id="mp-stage-single" class="w-full max-w-sm">
                        <div id="mp-target" class="lazy-surface rounded-2xl bg-card p-6 text-center">
                            <span class="mx-auto inline-flex size-10 items-center justify-center rounded-xl bg-accent/12 text-accent">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
                                </svg>
                            </span>
                            <p id="mp-target-title" class="mt-3 text-base font-semibold text-primary">LazyMotion Target</p>
                            <p id="mp-target-number" hidden class="mt-2 text-3xl font-semibold tracking-tight text-primary tabular-nums">$48,290</p>
                            <p class="mt-1 text-xs text-muted">Click "Play Animation" or pick any preset above</p>
                        </div>
                    </div>

                    {{-- Stagger Grid Stage --}}
                    <div id="mp-stage-grid" hidden class="grid w-full grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach (['Design', 'Motion', 'Speed', 'Polish'] as $idx => $label)
                            <div data-mp-grid-item class="lazy-surface rounded-xl bg-card p-4 text-center">
                                <span class="font-mono text-[11px] text-muted">0{{ $idx + 1 }}</span>
                                <p class="mt-1 text-sm font-medium text-primary">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Live Code Output --}}
                <div class="overflow-hidden rounded-xl border border-subtle/70 bg-card">
                    <div class="flex items-center justify-between border-b border-subtle/60 bg-elevated/40 px-4 py-2">
                        <div class="flex items-center gap-1">
                            <button type="button" data-mp-code-tab="html" data-active="true" class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-[11px] text-secondary transition-colors data-[active=true]:bg-card data-[active=true]:text-primary">HTML</button>
                            <button type="button" data-mp-code-tab="js" class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-[11px] text-secondary transition-colors data-[active=true]:bg-card data-[active=true]:text-primary">JavaScript</button>
                        </div>
                        <button
                            type="button"
                            id="mp-copy"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-md px-2 py-1 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
                        >
                            <span id="mp-copy-label">Copy</span>
                        </button>
                    </div>
                    <pre class="overflow-x-auto p-4 font-mono text-xs leading-relaxed text-primary"><code id="mp-code-out"></code></pre>
                </div>
            </section>

            {{-- 4. Advanced Patterns --}}
            <x-docs.section id="examples" title="Advanced Patterns" description="Choreographed sequences, custom preset registration, and scroll-linked progress.">
                <div class="space-y-8">
                    <x-docs.preview
                        title="Sequence Choreography (LazyMotion.sequence)"
                        description="Chain different elements and presets sequentially with awaitable .finished Promise."
                        :code="$sequenceCode"
                        lang="js"
                        bare
                    >
                        <div class="w-full space-y-4">
                            <div class="lazy-surface flex flex-col items-start gap-2 rounded-2xl bg-card p-6 sm:flex-row sm:items-center sm:justify-between">
                                <div class="space-y-1.5">
                                    <span id="seq-badge" class="inline-block">
                                        <x-lazy::badge variant="success" size="xs" dot>Live Telemetry</x-lazy::badge>
                                    </span>
                                    <p id="seq-title" class="text-sm font-medium text-secondary">Monthly Recurring Revenue</p>
                                    <p id="seq-value" class="text-2xl font-semibold tracking-tight text-primary tabular-nums">$94,200</p>
                                </div>
                                <div id="seq-cta">
                                    <x-lazy::button size="sm" variant="secondary" onclick="window.__motionDemoSequence?.()">
                                        Replay Sequence
                                    </x-lazy::button>
                                </div>
                            </div>
                        </div>
                    </x-docs.preview>

                    <x-docs.preview
                        title="Custom Preset Registry (LazyMotion.register)"
                        description="Register reusable project-specific presets once, then use them anywhere in Blade or JavaScript."
                        :code="$registerCode"
                        lang="js"
                        bare
                    >
                        <div class="w-full space-y-3">
                            <div id="reg-demo-box" class="lazy-surface rounded-xl bg-card p-5 text-sm font-medium text-primary">
                                Custom Registered Preset (<code class="font-mono text-xs text-muted">hero-drop</code>)
                            </div>
                            <x-lazy::button size="xs" variant="secondary" onclick="window.__motionDemoRegister?.()">
                                Test Custom Preset
                            </x-lazy::button>
                        </div>
                    </x-docs.preview>

                    <x-docs.preview
                        title="Scroll-Linked Motion (LazyMotion.scroll)"
                        description="Bind animations directly to scroll progress using Motion's scroll() engine."
                        :code="$scrollCode"
                        lang="js"
                        bare
                    >
                        <div class="w-full space-y-2">
                            <p class="text-xs text-secondary">Scroll this page to see the live progress bar below fill smoothly:</p>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-elevated">
                                <div id="docs-motion-scroll-bar" class="h-full w-full origin-left rounded-full bg-accent" style="transform: scaleX(0);"></div>
                            </div>
                        </div>
                    </x-docs.preview>
                </div>
            </x-docs.section>

            {{-- 5. API Reference --}}
            <x-docs.section id="api-reference" title="API Reference" description="Declarative HTML attributes and global window.LazyMotion methods.">
                <div class="space-y-8">
                    <div class="space-y-3">
                        <h3 class="text-sm font-medium text-primary">HTML Attributes (data-lazy-motion)</h3>
                        <x-docs.api-table :rows="$attributeRows" />
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-sm font-medium text-primary">JavaScript API (window.LazyMotion)</h3>
                        <x-docs.api-table :rows="$jsRows" />
                    </div>
                </div>
            </x-docs.section>
        </div>

        <x-docs.toc />
    </div>

    <script>
        (() => {
            const initPlayground = () => {
                const presetEl = document.getElementById('mp-preset');
                if (!presetEl || presetEl.dataset.mpBound === 'true') return;
                presetEl.dataset.mpBound = 'true';

                const triggerEl = document.getElementById('mp-trigger');
                const easeEl = document.getElementById('mp-ease');
                const repeatEl = document.getElementById('mp-repeat');
                const durationEl = document.getElementById('mp-duration');
                const delayEl = document.getElementById('mp-delay');
                const distanceEl = document.getElementById('mp-distance');
                const scaleEl = document.getElementById('mp-scale');
                const stepEl = document.getElementById('mp-step');
                const staggerEl = document.getElementById('mp-stagger');
                const countBounceEl = document.getElementById('mp-count-bounce');
                const countBounceWrap = document.getElementById('mp-count-bounce-wrap');
                const capsHint = document.getElementById('mp-caps-hint');
                const customWrap = document.getElementById('mp-custom-wrap');
                const keyframesEl = document.getElementById('mp-keyframes');
                const stageSingle = document.getElementById('mp-stage-single');
                const stageGrid = document.getElementById('mp-stage-grid');
                const targetBox = document.getElementById('mp-target');
                const targetTitle = document.getElementById('mp-target-title');
                const targetNumber = document.getElementById('mp-target-number');
                const codeOut = document.getElementById('mp-code-out');
                const copyBtn = document.getElementById('mp-copy');
                const copyLabel = document.getElementById('mp-copy-label');
                const playBtn = document.getElementById('mp-play');
                const stopBtn = document.getElementById('mp-stop');
                const chips = Array.from(document.querySelectorAll('[data-mp-chip]'));
                const codeTabs = Array.from(document.querySelectorAll('[data-mp-code-tab]'));

                const DISTANCE_PRESETS = new Set(['fade-up', 'fade-down', 'slide-left', 'slide-right', 'blur-in', 'flip-up', 'shake', 'float']);
                const SCALE_PRESETS = new Set(['zoom-in', 'zoom-out', 'pop', 'bounce', 'pulse']);

                const getCaps = (preset, staggerChecked) => {
                    const isCount = preset === 'count';
                    const isCustom = preset === 'custom';
                    const stagger = !isCount && !isCustom;
                    return {
                        ease: !isCount,
                        repeat: !isCount,
                        distance: DISTANCE_PRESETS.has(preset),
                        scale: SCALE_PRESETS.has(preset),
                        stagger,
                        step: stagger && staggerChecked,
                        countBounce: isCount,
                        custom: isCustom,
                    };
                };

                const setFieldEnabled = (name, enabled) => {
                    const wrap = document.querySelector(`[data-mp-field="${name}"]`);
                    if (!wrap) return;
                    wrap.classList.toggle('opacity-40', !enabled);
                    wrap.classList.toggle('pointer-events-none', !enabled);
                    wrap.querySelectorAll('input, select, button').forEach((ctrl) => {
                        ctrl.disabled = !enabled;
                    });
                };

                let activeCodeTab = 'html';
                let activeControl = null;

                const readConfig = () => {
                    const num = (el) => {
                        const v = el?.value?.trim();
                        if (!v) return undefined;
                        const n = Number.parseFloat(v);
                        return Number.isFinite(n) ? n : undefined;
                    };
                    const preset = presetEl.value || 'fade-up';
                    const staggerChecked = Boolean(staggerEl?.checked);
                    const caps = getCaps(preset, staggerChecked);

                    return {
                        preset,
                        caps,
                        trigger: triggerEl.value || 'load',
                        ease: caps.ease ? (easeEl.value || undefined) : undefined,
                        repeat: caps.repeat ? (repeatEl.value || undefined) : undefined,
                        duration: num(durationEl),
                        delay: num(delayEl) || 0,
                        distance: caps.distance ? num(distanceEl) : undefined,
                        scale: caps.scale ? num(scaleEl) : undefined,
                        step: caps.step ? (num(stepEl) ?? 0.06) : 0.06,
                        stagger: caps.stagger && staggerChecked,
                        countBounce: countBounceEl ? Boolean(countBounceEl.checked) : true,
                        keyframesRaw: keyframesEl?.value?.trim() || '{"opacity":[0,1],"y":[16,0]}',
                    };
                };

                const buildOptionsObj = (cfg) => {
                    const opts = {};
                    if (cfg.delay) opts.delay = cfg.delay;
                    if (cfg.duration !== undefined) opts.duration = cfg.duration;
                    if (cfg.distance !== undefined) opts.distance = cfg.distance;
                    if (cfg.scale !== undefined) opts.scale = cfg.scale;
                    if (cfg.ease) opts.ease = cfg.ease;
                    if (cfg.repeat) opts.repeat = cfg.repeat === 'infinite' ? 'infinite' : Number(cfg.repeat);
                    if (cfg.preset === 'count' && !cfg.countBounce) opts.bounce = false;
                    return opts;
                };

                const renderCode = (cfg) => {
                    const opts = buildOptionsObj(cfg);
                    if (activeCodeTab === 'html') {
                        const attrs = [];
                        if (cfg.stagger) {
                            attrs.push(`data-lazy-motion-stagger="${cfg.preset}"`);
                            if (cfg.step !== 0.06) attrs.push(`data-motion-step="${cfg.step}"`);
                        } else {
                            attrs.push(`data-lazy-motion="${cfg.preset}"`);
                            if (cfg.preset === 'custom') attrs.push(`data-motion-keyframes='${cfg.keyframesRaw}'`);
                        }
                        if (cfg.trigger !== 'load') attrs.push(`data-motion-trigger="${cfg.trigger}"`);
                        if (cfg.delay) attrs.push(`data-motion-delay="${cfg.delay}"`);
                        if (cfg.duration !== undefined) attrs.push(`data-motion-duration="${cfg.duration}"`);
                        if (cfg.distance !== undefined) attrs.push(`data-motion-distance="${cfg.distance}"`);
                        if (cfg.scale !== undefined) attrs.push(`data-motion-scale="${cfg.scale}"`);
                        if (cfg.ease) attrs.push(`data-motion-ease="${cfg.ease}"`);
                        if (cfg.repeat) attrs.push(`data-motion-repeat="${cfg.repeat}"`);
                        if (cfg.preset === 'count' && !cfg.countBounce) attrs.push('data-motion-bounce="false"');

                        if (cfg.preset === 'count') {
                            codeOut.textContent = `<span ${attrs.join(' ')}>$48,290</span>`;
                        } else if (cfg.stagger) {
                            codeOut.textContent = `<div ${attrs.join('\n     ')}>\n    <div>Card 1</div>\n    <div>Card 2</div>\n    <div>Card 3</div>\n    <div>Card 4</div>\n</div>`;
                        } else {
                            codeOut.textContent = `<div ${attrs.join(' ')}>\n    Animated Content\n</div>`;
                        }
                        return;
                    }

                    const optsStr = Object.keys(opts).length > 0 ? `, ${JSON.stringify(opts, null, 2)}` : '';
                    if (cfg.preset === 'count') {
                        codeOut.textContent = `LazyMotion.countTo('#metric-value', 0, '$48,290'${optsStr});`;
                    } else if (cfg.preset === 'custom') {
                        codeOut.textContent = `LazyMotion.play('#target', ${cfg.keyframesRaw}${optsStr});`;
                    } else if (cfg.stagger) {
                        const staggerOpts = { step: cfg.step, ...opts };
                        codeOut.textContent = `LazyMotion.stagger('.card', '${cfg.preset}', ${JSON.stringify(staggerOpts, null, 2)});`;
                    } else {
                        codeOut.textContent = `LazyMotion.preset('${cfg.preset}', '#target'${optsStr});`;
                    }
                };

                const syncUi = () => {
                    const cfg = readConfig();
                    const { caps } = cfg;

                    setFieldEnabled('ease', caps.ease);
                    setFieldEnabled('repeat', caps.repeat);
                    setFieldEnabled('distance', caps.distance);
                    setFieldEnabled('scale', caps.scale);
                    setFieldEnabled('stagger', caps.stagger);
                    setFieldEnabled('step', caps.step);

                    customWrap.hidden = !caps.custom;
                    countBounceWrap.hidden = !caps.countBounce;

                    const activeList = ['duration', 'delay'];
                    if (caps.distance) activeList.push('distance');
                    if (caps.scale) activeList.push('scale');
                    if (caps.ease) activeList.push('ease');
                    if (caps.repeat) activeList.push('repeat');
                    if (caps.countBounce) activeList.push('bounce');
                    if (caps.custom) activeList.push('keyframes');
                    if (caps.stagger) activeList.push('stagger');
                    if (capsHint) {
                        capsHint.textContent = `Supported: ${activeList.join(', ')}`;
                    }

                    const isCount = cfg.preset === 'count';
                    stageSingle.hidden = cfg.stagger;
                    stageGrid.hidden = !cfg.stagger;
                    targetTitle.hidden = isCount;
                    targetNumber.hidden = !isCount;
                    chips.forEach((chip) => {
                        chip.dataset.active = String(chip.dataset.mpChip === cfg.preset);
                    });
                    renderCode(cfg);
                };

                const stopCurrent = () => {
                    activeControl?.stop?.();
                    activeControl = null;
                    [targetBox, targetNumber, ...document.querySelectorAll('[data-mp-grid-item]')].forEach((el) => {
                        if (!el) return;
                        el.style.transform = '';
                        el.style.opacity = '';
                        el.style.filter = '';
                    });
                };

                const playCurrent = () => {
                    if (!window.LazyMotion) return;
                    stopCurrent();
                    const cfg = readConfig();
                    const opts = buildOptionsObj(cfg);

                    if (cfg.preset === 'count') {
                        const next = 40000 + Math.floor(Math.random() * 28000);
                        activeControl = window.LazyMotion.countTo(targetNumber, 0, `$${next.toLocaleString('en-US')}`, {
                            delay: cfg.delay,
                            ...(cfg.duration !== undefined ? { duration: cfg.duration } : {}),
                            bounce: cfg.countBounce,
                        });
                        return;
                    }

                    if (cfg.preset === 'custom') {
                        try {
                            const kf = JSON.parse(cfg.keyframesRaw);
                            activeControl = window.LazyMotion.play(targetBox, kf, opts);
                        } catch {
                            window.LazyMotion.shake(keyframesEl);
                        }
                        return;
                    }

                    if (cfg.stagger) {
                        activeControl = window.LazyMotion.stagger('[data-mp-grid-item]', cfg.preset, {
                            ...opts,
                            step: cfg.step,
                        });
                        return;
                    }

                    activeControl = window.LazyMotion.preset(cfg.preset, targetBox, opts);
                };

                [presetEl, triggerEl, easeEl, repeatEl, durationEl, delayEl, distanceEl, scaleEl, stepEl, staggerEl, countBounceEl, keyframesEl].forEach((el) => {
                    el?.addEventListener('input', syncUi);
                    el?.addEventListener('change', () => {
                        syncUi();
                        playCurrent();
                    });
                });

                chips.forEach((chip) => {
                    chip.addEventListener('click', () => {
                        presetEl.value = chip.dataset.mpChip;
                        syncUi();
                        playCurrent();
                    });
                });

                codeTabs.forEach((tab) => {
                    tab.addEventListener('click', () => {
                        activeCodeTab = tab.dataset.mpCodeTab;
                        codeTabs.forEach((t) => {
                            t.dataset.active = String(t === tab);
                        });
                        renderCode(readConfig());
                    });
                });

                playBtn?.addEventListener('click', playCurrent);
                stopBtn?.addEventListener('click', stopCurrent);

                copyBtn?.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(codeOut.textContent || '');
                        copyLabel.textContent = 'Copied!';
                        setTimeout(() => {
                            copyLabel.textContent = 'Copy';
                        }, 1400);
                    } catch {
                        // Clipboard unavailable
                    }
                });

                // Scroll-linked demo bar
                const scrollBar = document.getElementById('docs-motion-scroll-bar');
                const scrollContainer = document.querySelector('.lazy-main');
                if (scrollBar && scrollContainer && window.LazyMotion) {
                    window.LazyMotion.scroll(scrollBar, { scaleX: [0, 1] }, { container: scrollContainer });
                }

                syncUi();
            };

            window.__motionDemoSequence = () => {
                window.LazyMotion?.sequence([
                    ['#seq-badge', 'pop'],
                    ['#seq-title', 'blur-in', { distance: 10 }],
                    ['#seq-value', 'count', { from: 0, to: '$94,200', duration: 0.8 }],
                    ['#seq-cta', 'bounce'],
                ]);
            };

            window.__motionDemoRegister = () => {
                if (!window.LazyMotion) return;
                window.LazyMotion.register('hero-drop', ({ distance = 24 } = {}) => ({
                    keyframes: { opacity: [0, 1], y: [-distance, 0], scale: [0.94, 1] },
                    options: { ...window.LazyMotion.SPRING.snappy },
                }));
                window.LazyMotion.preset('hero-drop', '#reg-demo-box', { distance: 26 });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initPlayground, { once: true });
            } else {
                initPlayground();
            }
            document.addEventListener('livewire:navigated', initPlayground);
        })();
    </script>
@endsection
