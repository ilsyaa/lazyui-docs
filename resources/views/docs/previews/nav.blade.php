@php
$navCode = <<<'BLADE'
<x-lazy::layout.nav>
    <x-lazy::layout.nav.group label="Main">
        <x-lazy::layout.nav.item href="#" active>
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
            </x-slot:icon>
            Dashboard
        </x-lazy::layout.nav.item>
        <x-lazy::layout.nav.item href="#" badge="12">
            Orders
        </x-lazy::layout.nav.item>
    </x-lazy::layout.nav.group>

    <x-lazy::layout.nav.group label="Channels" collapsible open>
        <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
        <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>
    </x-lazy::layout.nav.group>
</x-lazy::layout.nav>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Sidebar Navigation & Collapsible Groups"
        description="Vertical navigation with labeled groups, active highlight, badges, and zero-JS collapsible submenus powered by native <details>."
        :code="$navCode"
    >
        <div class="w-full max-w-xs rounded-xl border border-subtle bg-sidebar p-3">
            <x-lazy::layout.nav>
                <x-lazy::layout.nav.group label="Main">
                    <x-lazy::layout.nav.item href="#" active>
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
                        </x-slot:icon>
                        Dashboard
                    </x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#" badge="12">
                        Orders
                    </x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>

                <x-lazy::layout.nav.group label="Channels" collapsible open>
                    <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav>
        </div>
    </x-docs.preview>
</div>
