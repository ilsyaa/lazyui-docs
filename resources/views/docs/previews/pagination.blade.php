@php
$basicCode = <<<'BLADE'
{{-- Pass a Laravel LengthAwarePaginator directly --}}
<x-lazy::pagination :paginator="$users" />

{{-- Or pass manual counts without a Paginator --}}
<x-lazy::pagination :total="180" :per-page="15" :current-page="5" />
BLADE;

$variantsCode = <<<'BLADE'
{{-- Outside card (default outline) --}}
<x-lazy::pagination :total="120" :per-page="10" :current-page="4" variant="outline" />

{{-- Inside card / subtle surface (filled + optional pill shape) --}}
<x-lazy::pagination :total="120" :per-page="10" :current-page="4" variant="filled" shape="pill" />
BLADE;

$simpleCode = <<<'BLADE'
{{-- Compact Simple Mode --}}
<x-lazy::pagination :total="90" :per-page="10" :current-page="3" simple />

{{-- Livewire WithPagination Mode (renders wire:click="gotoPage(...)") --}}
<x-lazy::pagination :paginator="$this->users" livewire />

{{-- SPA wire:navigate Mode --}}
<x-lazy::pagination :paginator="$users" navigate />
BLADE;

$tableFooterCode = <<<'BLADE'
<x-lazy::table>
    <x-lazy::table.head>
        <x-lazy::table.row>
            <x-lazy::table.heading>Member</x-lazy::table.heading>
            <x-lazy::table.heading>Role</x-lazy::table.heading>
        </x-lazy::table.row>
    </x-lazy::table.head>
    <x-lazy::table.body>
        @foreach ($users as $user)
            <x-lazy::table.row>
                <x-lazy::table.cell>{{ $user->name }}</x-lazy::table.cell>
                <x-lazy::table.cell muted>{{ $user->role }}</x-lazy::table.cell>
            </x-lazy::table.row>
        @endforeach
    </x-lazy::table.body>
    <x-slot:footer>
        <x-lazy::pagination :paginator="$users" />
    </x-slot:footer>
</x-lazy::table>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Pass any Laravel Paginator/LengthAwarePaginator or manual total/per-page/current-page props with automatic ellipsis and summary."
        :code="$basicCode"
        bare
    >
        <div class="w-full space-y-5">
            <x-lazy::pagination :total="180" :per-page="15" :current-page="(int) request('page', 5)" />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Variants, Pill Shape & Sizes"
        description="Two variants matching <x-lazy::input>: outline (outside cards) and filled (inside cards), plus pill shape and xs/sm/md/lg sizes."
        :code="$variantsCode"
    >
        <div class="w-full space-y-5">
            <x-lazy::pagination :total="120" :per-page="10" :current-page="4" variant="outline" />
            <x-lazy::pagination :total="120" :per-page="10" :current-page="4" variant="filled" shape="pill" />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Simple, Livewire & wire:navigate Modes"
        description="Use simple for compact Previous/Next controls, livewire for WithPagination components, or navigate for wire:navigate links."
        :code="$simpleCode"
    >
        <div class="w-full">
            <x-lazy::pagination :total="90" :per-page="10" :current-page="3" simple />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Inside Table Footer"
        description="Pair <x-lazy::pagination> directly inside <x-lazy::table>'s footer slot."
        :code="$tableFooterCode"
        bare
    >
        <x-lazy::table compact>
            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading>Member</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Role</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-medium">Alya Putri</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" muted>Lead Designer</x-lazy::table.cell>
                </x-lazy::table.row>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-medium">Raka Pratama</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" muted>Staff Engineer</x-lazy::table.cell>
                </x-lazy::table.row>
            </x-lazy::table.body>
            <x-slot:footer>
                <x-lazy::pagination :total="48" :per-page="10" :current-page="2" variant="filled" size="xs" />
            </x-slot:footer>
        </x-lazy::table>
    </x-docs.preview>
</div>
