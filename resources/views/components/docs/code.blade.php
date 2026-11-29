@props([
    'code' => '',
    'lang' => 'blade',
])

<div data-docs-code-wrap class="group relative overflow-hidden rounded-xl border border-subtle bg-sidebar">
    <pre class="overflow-x-auto px-4 py-3.5 pr-12 font-mono text-[13px] leading-relaxed text-primary"><code data-docs-lang="{{ $lang }}">{{ trim($code) }}</code></pre>

    <button
        type="button"
        data-docs-copy
        aria-label="Copy code"
        class="absolute top-2.5 right-2.5 inline-flex size-7 items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary"
    >
        <svg data-copy-icon class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="9" y="9" width="13" height="13" rx="2" />
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
        </svg>
        <svg data-check-icon class="hidden size-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6 9 17l-5-5" />
        </svg>
    </button>
</div>
