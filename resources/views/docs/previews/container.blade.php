@php
$containerCode = <<<'BLADE'
<x-lazy::layout.container size="md">
    <div class="rounded-xl border border-subtle bg-card p-6 text-center text-sm text-secondary">
        Centered container (max-w-4xl)
    </div>
</x-lazy::layout.container>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview title="Usage" :code="$containerCode">
        <x-lazy::layout.container size="sm">
            <div class="rounded-xl border border-subtle bg-card p-5 text-center text-sm text-secondary">
                Centered container (<code class="font-mono text-xs text-primary">size="sm"</code>)
            </div>
        </x-lazy::layout.container>
    </x-docs.preview>
</div>
