@php
$basicCode = <<<'BLADE'
<x-lazy::context-menu id="editor-ctx">
    <x-slot:trigger>
        <div class="flex h-40 w-full items-center justify-center rounded-xl border border-dashed border-strong/70 bg-elevated/35 p-6 text-center">
            <div class="space-y-1">
                <p class="text-sm font-medium text-primary">Right-click anywhere here</p>
                <p class="text-xs text-muted">Or long-press (~480ms) on touch devices, or press Shift + F10</p>
            </div>
        </div>
    </x-slot:trigger>

    <x-lazy::context-menu.label>Canvas Actions</x-lazy::context-menu.label>
    <x-lazy::context-menu.item kbd="⌘Z">Undo</x-lazy::context-menu.item>
    <x-lazy::context-menu.item kbd="⌘⇧Z">Redo</x-lazy::context-menu.item>
    <x-lazy::context-menu.separator />
    <x-lazy::context-menu.item kbd="⌘D">Duplicate</x-lazy::context-menu.item>
    <x-lazy::context-menu.submenu label="Export As">
        <x-lazy::context-menu.item>PNG Image</x-lazy::context-menu.item>
        <x-lazy::context-menu.item>SVG Vector</x-lazy::context-menu.item>
        <x-lazy::context-menu.item>PDF Document</x-lazy::context-menu.item>
    </x-lazy::context-menu.submenu>
    <x-lazy::context-menu.separator />
    <x-lazy::context-menu.item variant="danger" kbd="⌫">Delete Layer</x-lazy::context-menu.item>
</x-lazy::context-menu>
BLADE;

$multiTargetCode = <<<'BLADE'
{{-- 1. Bind multiple rows to one shared context menu --}}
<div class="divide-y divide-subtle/70 rounded-xl border border-subtle bg-card">
    <div data-lazy-context-menu="file-ctx" data-context-payload='{"name":"Q4-Report.pdf"}' class="flex items-center justify-between px-4 py-3">
        <span class="text-sm font-medium text-primary">Q4-Report.pdf</span>
        <span class="text-xs text-muted">Right-click row</span>
    </div>
    <div data-lazy-context-menu="file-ctx" data-context-payload='{"name":"Brand-Assets.zip"}' class="flex items-center justify-between px-4 py-3">
        <span class="text-sm font-medium text-primary">Brand-Assets.zip</span>
        <span class="text-xs text-muted">Right-click row</span>
    </div>
</div>

{{-- 2. Single shared menu instance --}}
<x-lazy::context-menu id="file-ctx">
    <x-lazy::context-menu.item onclick="console.log(LazyContextMenu.getContext('file-ctx').payload)">
        Inspect Payload
    </x-lazy::context-menu.item>
    <x-lazy::context-menu.item>Rename</x-lazy::context-menu.item>
    <x-lazy::context-menu.separator />
    <x-lazy::context-menu.item variant="danger">Move to Trash</x-lazy::context-menu.item>
</x-lazy::context-menu>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Context Menu & Submenus"
        description="Right-click (or long-press on mobile) inside the dashed area to open the floating menu with shortcuts and nested submenus."
        :code="$basicCode"
        bare
    >
        <div class="w-full space-y-3">
            <x-lazy::context-menu id="docs-ctx-basic" width="w-56">
                <x-slot:trigger>
                    <div class="flex h-40 w-full cursor-context-menu items-center justify-center rounded-xl border border-dashed border-strong/70 bg-elevated/35 p-6 text-center transition-colors hover:bg-elevated/55">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-primary">Right-click anywhere here</p>
                            <p class="text-xs text-muted">Or long-press (~480ms) on mobile, or focus &amp; press Shift + F10</p>
                        </div>
                    </div>
                </x-slot:trigger>

                <x-lazy::context-menu.label>Canvas Actions</x-lazy::context-menu.label>
                <x-lazy::context-menu.item kbd="⌘Z">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6" /><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13" /></svg>
                    </x-slot:icon>
                    Undo
                </x-lazy::context-menu.item>
                <x-lazy::context-menu.item kbd="⌘⇧Z">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7v6h-6" /><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7" /></svg>
                    </x-slot:icon>
                    Redo
                </x-lazy::context-menu.item>
                <x-lazy::context-menu.separator />
                <x-lazy::context-menu.item kbd="⌘D">Duplicate</x-lazy::context-menu.item>
                <x-lazy::context-menu.item :checked="true" keep-open>Show Grid</x-lazy::context-menu.item>
                <x-lazy::context-menu.submenu label="Export As">
                    <x-lazy::context-menu.item>PNG Image</x-lazy::context-menu.item>
                    <x-lazy::context-menu.item>SVG Vector</x-lazy::context-menu.item>
                    <x-lazy::context-menu.item>PDF Document</x-lazy::context-menu.item>
                </x-lazy::context-menu.submenu>
                <x-lazy::context-menu.separator />
                <x-lazy::context-menu.item variant="danger" kbd="⌫">Delete Layer</x-lazy::context-menu.item>
            </x-lazy::context-menu>

            <p id="docs-ctx-log" class="text-xs text-muted">Select any item to inspect the emitted event.</p>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Multi-Target Row Binding"
        description="Attach one shared <x-lazy::context-menu> to multiple rows or cards using data-lazy-context-menu and data-context-payload."
        :code="$multiTargetCode"
        bare
    >
        <div class="w-full space-y-3">
            <div class="lazy-surface divide-y divide-subtle/70 overflow-hidden rounded-2xl bg-card">
                @foreach ([
                    ['name' => 'Q4-Financial-Report.pdf', 'meta' => '2.4 MB · Updated 2h ago'],
                    ['name' => 'LazyUI-Design-Tokens.json', 'meta' => '48 KB · Updated yesterday'],
                    ['name' => 'Release-Checklist.md', 'meta' => '12 KB · Updated 3d ago'],
                ] as $file)
                    <div
                        data-lazy-context-menu="docs-ctx-files"
                        data-context-payload='@json($file)'
                        style="-webkit-touch-callout: none;"
                        class="flex cursor-context-menu items-center justify-between gap-4 px-4 py-3 transition-colors select-none hover:bg-elevated/50"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-primary">{{ $file['name'] }}</p>
                            <p class="truncate text-xs text-muted">{{ $file['meta'] }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-[11px] text-muted">Right-click</span>
                    </div>
                @endforeach
            </div>

            <x-lazy::context-menu id="docs-ctx-files" width="w-48">
                <x-lazy::context-menu.item data-ctx-file-action="preview">Preview File</x-lazy::context-menu.item>
                <x-lazy::context-menu.item data-ctx-file-action="rename">Rename</x-lazy::context-menu.item>
                <x-lazy::context-menu.item data-ctx-file-action="download">Download</x-lazy::context-menu.item>
                <x-lazy::context-menu.separator />
                <x-lazy::context-menu.item variant="danger" data-ctx-file-action="delete">Move to Trash</x-lazy::context-menu.item>
            </x-lazy::context-menu>
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const bindLogs = () => {
            const log = document.getElementById('docs-ctx-log');
            const basic = document.getElementById('docs-ctx-basic');
            const files = document.getElementById('docs-ctx-files');

            if (basic && basic.dataset.docsBound !== 'true') {
                basic.dataset.docsBound = 'true';
                basic.addEventListener('lazy-context-menu-select', (e) => {
                    if (log) log.textContent = `Selected: "${e.detail?.label}"`;
                });
            }

            if (files && files.dataset.docsBound !== 'true') {
                files.dataset.docsBound = 'true';
                files.addEventListener('lazy-context-menu-select', (e) => {
                    const file = e.detail?.payload?.name || 'file';
                    const action = e.detail?.item?.dataset?.ctxFileAction || e.detail?.label;
                    window.LazyToast?.info(`${action}: ${file}`);
                });
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindLogs, { once: true });
        } else {
            bindLogs();
        }
        document.addEventListener('livewire:navigated', bindLogs);
    })();
</script>
