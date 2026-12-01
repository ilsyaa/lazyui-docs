@php
$variantsCode = <<<'BLADE'
<div class="space-y-3">
    <div class="flex flex-wrap items-center gap-2">
        <x-lazy::badge>Default</x-lazy::badge>
        <x-lazy::badge variant="accent">Accent</x-lazy::badge>
        <x-lazy::badge variant="success">Deployed</x-lazy::badge>
        <x-lazy::badge variant="warning">Pending</x-lazy::badge>
        <x-lazy::badge variant="danger">Failed</x-lazy::badge>
        <x-lazy::badge variant="info">Preview</x-lazy::badge>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <x-lazy::badge appearance="solid">Default</x-lazy::badge>
        <x-lazy::badge variant="accent" appearance="solid">Accent</x-lazy::badge>
        <x-lazy::badge variant="success" appearance="solid">Deployed</x-lazy::badge>
        <x-lazy::badge variant="warning" appearance="solid">Pending</x-lazy::badge>
        <x-lazy::badge variant="danger" appearance="solid">Failed</x-lazy::badge>
        <x-lazy::badge variant="info" appearance="solid">Preview</x-lazy::badge>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <x-lazy::badge appearance="outline">Default</x-lazy::badge>
        <x-lazy::badge variant="accent" appearance="outline">Accent</x-lazy::badge>
        <x-lazy::badge variant="success" appearance="outline">Deployed</x-lazy::badge>
        <x-lazy::badge variant="warning" appearance="outline">Pending</x-lazy::badge>
        <x-lazy::badge variant="danger" appearance="outline">Failed</x-lazy::badge>
        <x-lazy::badge variant="info" appearance="outline">Preview</x-lazy::badge>
    </div>
</div>
BLADE;

$dotsIconsCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-lazy::badge variant="success" dot pulse>Live</x-lazy::badge>
    <x-lazy::badge variant="warning" dot>Building</x-lazy::badge>
    <x-lazy::badge variant="danger" dot>Offline</x-lazy::badge>
    <x-lazy::badge variant="info" shape="rounded">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                <path d="m2 17 10 5 10-5" />
                <path d="m2 12 10 5 10-5" />
            </svg>
        </x-slot:icon>
        v2.4.1
    </x-lazy::badge>
</div>
BLADE;

$sizesRemovableCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-lazy::badge size="xs">Extra Small</x-lazy::badge>
    <x-lazy::badge size="sm">Small</x-lazy::badge>
    <x-lazy::badge size="md">Medium</x-lazy::badge>
    <x-lazy::badge size="lg">Large</x-lazy::badge>
    <x-lazy::badge variant="accent" shape="rounded" removable>Laravel 13</x-lazy::badge>
    <x-lazy::badge variant="info" shape="rounded" removable>Tailwind v4</x-lazy::badge>
    <x-lazy::badge avatar="https://api.dicebear.com/9.x/initials/svg?seed=NP" removable>Nadia Putri</x-lazy::badge>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Variants & Appearances"
        description="Mendukung varian semantik dalam tampilan soft (default), solid, dan outline."
        :code="$variantsCode"
    >
        <div class="w-full space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <x-lazy::badge>Default</x-lazy::badge>
                <x-lazy::badge variant="accent">Accent</x-lazy::badge>
                <x-lazy::badge variant="success">Deployed</x-lazy::badge>
                <x-lazy::badge variant="warning">Pending</x-lazy::badge>
                <x-lazy::badge variant="danger">Failed</x-lazy::badge>
                <x-lazy::badge variant="info">Preview</x-lazy::badge>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-lazy::badge appearance="solid">Default</x-lazy::badge>
                <x-lazy::badge variant="accent" appearance="solid">Accent</x-lazy::badge>
                <x-lazy::badge variant="success" appearance="solid">Deployed</x-lazy::badge>
                <x-lazy::badge variant="warning" appearance="solid">Pending</x-lazy::badge>
                <x-lazy::badge variant="danger" appearance="solid">Failed</x-lazy::badge>
                <x-lazy::badge variant="info" appearance="solid">Preview</x-lazy::badge>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-lazy::badge appearance="outline">Default</x-lazy::badge>
                <x-lazy::badge variant="accent" appearance="outline">Accent</x-lazy::badge>
                <x-lazy::badge variant="success" appearance="outline">Deployed</x-lazy::badge>
                <x-lazy::badge variant="warning" appearance="outline">Pending</x-lazy::badge>
                <x-lazy::badge variant="danger" appearance="outline">Failed</x-lazy::badge>
                <x-lazy::badge variant="info" appearance="outline">Preview</x-lazy::badge>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Status Dots & Icons"
        description="Gunakan dot (dan pulse untuk status live) atau slot icon untuk konteks tambahan."
        :code="$dotsIconsCode"
    >
        <div class="flex flex-wrap items-center gap-2">
            <x-lazy::badge variant="success" dot pulse>Live</x-lazy::badge>
            <x-lazy::badge variant="warning" dot>Building</x-lazy::badge>
            <x-lazy::badge variant="danger" dot>Offline</x-lazy::badge>
            <x-lazy::badge variant="info" shape="rounded">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                        <path d="m2 17 10 5 10-5" />
                        <path d="m2 12 10 5 10-5" />
                    </svg>
                </x-slot:icon>
                v2.4.1
            </x-lazy::badge>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes, Shapes & Removable"
        description="Ukuran xs hingga lg, bentuk pill/rounded, serta tag yang bisa dihapus."
        :code="$sizesRemovableCode"
    >
        <div class="flex flex-wrap items-center gap-2">
            <x-lazy::badge size="xs">Extra Small</x-lazy::badge>
            <x-lazy::badge size="sm">Small</x-lazy::badge>
            <x-lazy::badge size="md">Medium</x-lazy::badge>
            <x-lazy::badge size="lg">Large</x-lazy::badge>
            <x-lazy::badge variant="accent" shape="rounded" removable>Laravel 13</x-lazy::badge>
            <x-lazy::badge variant="info" shape="rounded" removable>Tailwind v4</x-lazy::badge>
            <x-lazy::badge avatar="https://api.dicebear.com/9.x/initials/svg?seed=NP" removable>Nadia Putri</x-lazy::badge>
        </div>
    </x-docs.preview>
</div>
