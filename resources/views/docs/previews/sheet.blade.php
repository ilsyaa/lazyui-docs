@php
$sheetCode = <<<'BLADE'
<x-lazy::button data-lazy-sheet-open="demo-sheet">
    Open Sheet
</x-lazy::button>

<x-lazy::sheet id="demo-sheet" title="Edit Profile" description="Update your account information." side="right" size="md">
    <p class="text-sm text-secondary">Konten form atau informasi di sini.</p>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" data-lazy-sheet-close>Cancel</x-lazy::button>
            <x-lazy::button data-lazy-sheet-close>Save</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::sheet>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Klik tombol di bawah untuk mencoba animasi spring & 4 arah sisi sheet."
        :code="$sheetCode"
    >
        <x-lazy::button data-lazy-sheet-open="docs-sheet-right">Right</x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-sheet-open="docs-sheet-left">Left</x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-sheet-open="docs-sheet-top">Top</x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-sheet-open="docs-sheet-bottom">Bottom</x-lazy::button>
    </x-docs.preview>

    <x-lazy::sheet id="docs-sheet-right" title="Right Sheet" description="Floating sheet from the right edge." side="right" size="md">
        <p class="text-sm text-secondary">Konten preview sheet kanan. Coba buka sheet kedua di atasnya untuk menguji stack levelling &amp; tombol Esc.</p>
        <div class="mt-4">
            <x-lazy::button variant="secondary" data-lazy-sheet-open="docs-sheet-nested">
                Open Stacked Sheet (Level 2)
            </x-lazy::button>
        </div>
    </x-lazy::sheet>
    <x-lazy::sheet id="docs-sheet-nested" title="Stacked Sheet (Level 2)" description="Tekan Esc untuk menutup sheet ini saja tanpa menutup sheet di bawahnya." side="right" size="sm">
        <p class="text-sm text-secondary">Sheet ini berada di level 2. Cek <code>LazySheet.active()</code> di console browser.</p>
        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" size="sm" onclick="window.LazySheet?.closeAll()">Close All</x-lazy::button>
                <x-lazy::button size="sm" data-lazy-sheet-close>Close Top</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::sheet>
    <x-lazy::sheet id="docs-sheet-left" title="Left Sheet" description="Floating sheet from the left edge." side="left" size="sm">
        <p class="text-sm text-secondary">Konten preview sheet kiri.</p>
    </x-lazy::sheet>
    <x-lazy::sheet id="docs-sheet-top" title="Top Sheet" description="Floating sheet from the top edge." side="top" size="sm">
        <p class="text-sm text-secondary">Konten preview sheet atas.</p>
    </x-lazy::sheet>
    <x-lazy::sheet id="docs-sheet-bottom" title="Bottom Sheet" description="Floating sheet from the bottom edge." side="bottom" size="sm">
        <p class="text-sm text-secondary">Konten preview sheet bawah.</p>
    </x-lazy::sheet>
</div>
