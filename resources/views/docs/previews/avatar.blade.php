@php
$basicCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-4">
    <x-lazy::avatar name="Alya Putri" variant="accent" />
    <x-lazy::avatar name="Raka Pratama" variant="info" />
    <x-lazy::avatar name="Nadia Kusuma" variant="success" />
    <x-lazy::avatar name="Bima Santoso" variant="warning" />
    <x-lazy::avatar name="Citra Wijaya" variant="danger" />
    <x-lazy::avatar />
</div>
BLADE;

$sizesStatusCode = <<<'BLADE'
<div class="flex flex-wrap items-end gap-4">
    <x-lazy::avatar name="Alya Putri" size="xs" status="online" variant="accent" />
    <x-lazy::avatar name="Raka Pratama" size="sm" status="away" variant="info" />
    <x-lazy::avatar name="Nadia Kusuma" size="md" status="online" variant="success" />
    <x-lazy::avatar name="Bima Santoso" size="lg" status="busy" variant="warning" />
    <x-lazy::avatar name="Citra Wijaya" size="xl" status="offline" shape="square" />
</div>
BLADE;

$groupCode = <<<'BLADE'
<x-lazy::avatar.group size="md" :remainder="4">
    <x-lazy::avatar name="Alya Putri" variant="accent" />
    <x-lazy::avatar name="Raka Pratama" variant="info" />
    <x-lazy::avatar name="Nadia Kusuma" variant="success" />
    <x-lazy::avatar name="Bima Santoso" variant="warning" />
</x-lazy::avatar.group>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Initials, Tones & Fallback"
        description="Automatically derives 1–2 uppercase initials from name, supports semantic color variants, and falls back to a clean user icon when empty."
        :code="$basicCode"
        bare
    >
        <div class="flex flex-wrap items-center gap-4">
            <x-lazy::avatar name="Alya Putri" variant="accent" />
            <x-lazy::avatar name="Raka Pratama" variant="info" />
            <x-lazy::avatar name="Nadia Kusuma" variant="success" />
            <x-lazy::avatar name="Bima Santoso" variant="warning" />
            <x-lazy::avatar name="Citra Wijaya" variant="danger" />
            <x-lazy::avatar />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes, Shapes & Status Indicators"
        description="Five sizes (xs to xl), circle or square shapes, and presence status dots (online, away, busy, offline)."
        :code="$sizesStatusCode"
        bare
    >
        <div class="flex flex-wrap items-end gap-4">
            <x-lazy::avatar name="Alya Putri" size="xs" status="online" variant="accent" />
            <x-lazy::avatar name="Raka Pratama" size="sm" status="away" variant="info" />
            <x-lazy::avatar name="Nadia Kusuma" size="md" status="online" variant="success" />
            <x-lazy::avatar name="Bima Santoso" size="lg" status="busy" variant="warning" />
            <x-lazy::avatar name="Citra Wijaya" size="xl" status="offline" shape="square" />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Avatar Group"
        description="Stack multiple team avatars cleanly with shared sizing, ring separation, and an optional +N remainder counter."
        :code="$groupCode"
        bare
    >
        <x-lazy::avatar.group size="md" :remainder="4">
            <x-lazy::avatar name="Alya Putri" variant="accent" />
            <x-lazy::avatar name="Raka Pratama" variant="info" />
            <x-lazy::avatar name="Nadia Kusuma" variant="success" />
            <x-lazy::avatar name="Bima Santoso" variant="warning" />
        </x-lazy::avatar.group>
    </x-docs.preview>
</div>
