@php
$usageCode = <<<'BLADE'
<x-lazy::button>Primary</x-lazy::button>
<x-lazy::button variant="secondary">Secondary</x-lazy::button>
<x-lazy::button variant="outline">Outline</x-lazy::button>
<x-lazy::button variant="ghost">Ghost</x-lazy::button>
<x-lazy::button variant="danger">Danger</x-lazy::button>
<x-lazy::button variant="success">Success</x-lazy::button>
<x-lazy::button variant="warning">Warning</x-lazy::button>
BLADE;

$sizesCode = <<<'BLADE'
<x-lazy::button size="xs" variant="secondary">Extra Small</x-lazy::button>
<x-lazy::button size="sm" variant="secondary">Small</x-lazy::button>
<x-lazy::button size="md" variant="secondary">Medium</x-lazy::button>
<x-lazy::button size="lg" variant="secondary">Large</x-lazy::button>
<x-lazy::button shape="pill">Rounded Pill</x-lazy::button>
BLADE;

$iconsCode = <<<'BLADE'
<x-lazy::button>
    <x-slot:icon>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="M12 5v14M5 12h14" />
        </svg>
    </x-slot:icon>
    New Item
</x-lazy::button>

<x-lazy::button variant="secondary" square aria-label="Add">
    <x-slot:icon>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="M12 5v14M5 12h14" />
        </svg>
    </x-slot:icon>
</x-lazy::button>

<x-lazy::button :loading="true">Saving...</x-lazy::button>
<x-lazy::button :disabled="true" variant="secondary">Disabled</x-lazy::button>
<x-lazy::button href="/docs" variant="outline" wire:navigate>Open Docs</x-lazy::button>
BLADE;

$groupCode = <<<'BLADE'
<x-lazy::button.group>
    <x-lazy::button variant="secondary" size="sm">Day</x-lazy::button>
    <x-lazy::button variant="secondary" size="sm">Week</x-lazy::button>
    <x-lazy::button variant="secondary" size="sm">Month</x-lazy::button>
</x-lazy::button.group>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview title="Usage" :code="$usageCode">
        <x-lazy::button>Primary</x-lazy::button>
        <x-lazy::button variant="secondary">Secondary</x-lazy::button>
        <x-lazy::button variant="outline">Outline</x-lazy::button>
        <x-lazy::button variant="ghost">Ghost</x-lazy::button>
        <x-lazy::button variant="danger">Danger</x-lazy::button>
        <x-lazy::button variant="success">Success</x-lazy::button>
        <x-lazy::button variant="warning">Warning</x-lazy::button>
    </x-docs.preview>

    <x-docs.preview title="Sizes & Shapes" :code="$sizesCode">
        <x-lazy::button size="xs" variant="secondary">Extra Small</x-lazy::button>
        <x-lazy::button size="sm" variant="secondary">Small</x-lazy::button>
        <x-lazy::button size="md" variant="secondary">Medium</x-lazy::button>
        <x-lazy::button size="lg" variant="secondary">Large</x-lazy::button>
        <x-lazy::button shape="pill">Rounded Pill</x-lazy::button>
    </x-docs.preview>

    <x-docs.preview title="Icons, Loading & Link" :code="$iconsCode">
        <x-lazy::button>
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
            </x-slot:icon>
            New Item
        </x-lazy::button>

        <x-lazy::button variant="secondary" square aria-label="Add">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
            </x-slot:icon>
        </x-lazy::button>

        <x-lazy::button :loading="true">Saving...</x-lazy::button>
        <x-lazy::button :disabled="true" variant="secondary">Disabled</x-lazy::button>
        <x-lazy::button href="/docs" variant="outline" wire:navigate>Open Docs</x-lazy::button>
    </x-docs.preview>

    <x-docs.preview title="Button Group" :code="$groupCode">
        <x-lazy::button.group>
            <x-lazy::button variant="secondary" size="sm">Day</x-lazy::button>
            <x-lazy::button variant="secondary" size="sm">Week</x-lazy::button>
            <x-lazy::button variant="secondary" size="sm">Month</x-lazy::button>
        </x-lazy::button.group>
    </x-docs.preview>
</div>
