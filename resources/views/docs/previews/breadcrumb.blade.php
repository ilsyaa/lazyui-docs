@php
    $usageCode = <<<'BLADE'
<x-lazy::breadcrumb>
    <x-lazy::breadcrumb.item href="#" :navigate="true">Dashboard</x-lazy::breadcrumb.item>
    <x-lazy::breadcrumb.item href="#" :navigate="true">Projects</x-lazy::breadcrumb.item>
    <x-lazy::breadcrumb.item :active="true">LazyUI Docs</x-lazy::breadcrumb.item>
</x-lazy::breadcrumb>
BLADE;

    $iconsCode = <<<'BLADE'
<x-lazy::breadcrumb>
    <x-lazy::breadcrumb.item href="#">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            </svg>
        </x-slot:icon>
        Home
    </x-lazy::breadcrumb.item>
    <x-lazy::breadcrumb.item href="#">Settings</x-lazy::breadcrumb.item>
    <x-lazy::breadcrumb.item :active="true">Team Members</x-lazy::breadcrumb.item>
</x-lazy::breadcrumb>
BLADE;

    $separatorsCode = <<<'BLADE'
<div class="space-y-3">
    <x-lazy::breadcrumb separator="slash">
        <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item :active="true">Breadcrumb (Slash)</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>

    <x-lazy::breadcrumb separator="dot">
        <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item :active="true">Breadcrumb (Dot)</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>

    <x-lazy::breadcrumb separator="arrow">
        <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item :active="true">Breadcrumb (Arrow)</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Standard breadcrumb with chevron separators and an active page state."
        :code="$usageCode"
    >
        <x-lazy::breadcrumb>
            <x-lazy::breadcrumb.item href="#" :navigate="true">Dashboard</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item href="#" :navigate="true">Projects</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item :active="true">LazyUI Docs</x-lazy::breadcrumb.item>
        </x-lazy::breadcrumb>
    </x-docs.preview>

    <x-docs.preview
        title="With Icon"
        description="Add an icon slot to a breadcrumb item (such as a Home icon on the first item)."
        :code="$iconsCode"
    >
        <x-lazy::breadcrumb>
            <x-lazy::breadcrumb.item href="#">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                        <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    </svg>
                </x-slot:icon>
                Home
            </x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item href="#">Settings</x-lazy::breadcrumb.item>
            <x-lazy::breadcrumb.item :active="true">Team Members</x-lazy::breadcrumb.item>
        </x-lazy::breadcrumb>
    </x-docs.preview>

    <x-docs.preview
        title="Separators"
        description="Supports chevron (default), slash, dot, and arrow separator styles."
        :code="$separatorsCode"
    >
        <div class="space-y-3">
            <x-lazy::breadcrumb separator="slash">
                <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item :active="true">Breadcrumb (Slash)</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>

            <x-lazy::breadcrumb separator="dot">
                <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item :active="true">Breadcrumb (Dot)</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>

            <x-lazy::breadcrumb separator="arrow">
                <x-lazy::breadcrumb.item href="#">Docs</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item href="#">Display</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item :active="true">Breadcrumb (Arrow)</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>
        </div>
    </x-docs.preview>
</div>
