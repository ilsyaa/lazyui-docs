@php
$demoCode = <<<'BLADE'
<div class="space-y-4">
    <x-lazy::input
        name="title"
        label="Title"
        value="Getting started with LazyUI Tiptap"
        placeholder="Enter article title..."
    />

    <x-lazy::tiptap
        id="docs-tiptap-demo"
        name="content"
        label="Content"
        hint="Try Heading dropdown, Highlight swatches, Link pill, + Add image block, Search, or Fullscreen."
        upload-url="{{ route('docs.demo.tiptap.upload') }}"
        image-mode="both"
        :max-image-size="5"
        container="prose"
        show-count
    >
    </x-lazy::tiptap>
</div>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Rich Editor Form Demo"
        description="Paired with <x-lazy::input> to verify surface/color consistency, with live HTML output below."
        :code="$demoCode"
    >
        <div class="w-full space-y-5">
            <x-lazy::input
                name="title"
                label="Title"
                value="Getting started with LazyUI Tiptap"
                placeholder="Enter article title..."
            />

            <x-lazy::tiptap
                id="docs-tiptap-demo"
                name="content"
                label="Content"
                hint="Try Heading dropdown, Highlight swatches, Link pill, + Add image block, Search, or Fullscreen."
                upload-url="{{ route('docs.demo.tiptap.upload') }}"
                image-mode="both"
                :max-image-size="5"
                container="prose"
                show-count
            >
            </x-lazy::tiptap>

            <div class="space-y-2 border-t border-subtle/80 pt-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-medium text-secondary">Live HTML Output</span>
                    <div class="flex items-center gap-1.5">
                        <x-lazy::button size="xs" variant="secondary" data-tiptap-demo-action="copy">
                            Copy HTML
                        </x-lazy::button>
                        <x-lazy::button size="xs" variant="ghost" data-tiptap-demo-action="clear">
                            Clear
                        </x-lazy::button>
                    </div>
                </div>
                <pre data-tiptap-demo-output class="max-h-48 overflow-auto rounded-xl border border-subtle bg-elevated/50 p-3 font-mono text-xs leading-relaxed text-secondary whitespace-pre-wrap break-all"></pre>
            </div>

            <div class="space-y-2 border-t border-subtle/80 pt-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-secondary">Live Preview</span>
                    <span class="text-[11px] text-muted">Rendered HTML output</span>
                </div>
                <div class="lazy-tiptap-content rounded-xl border border-subtle bg-card p-5">
                    <div data-tiptap-demo-preview class="ProseMirror min-h-0! p-0!"></div>
                </div>
            </div>
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const syncOutput = () => {
            const output = document.querySelector('[data-tiptap-demo-output]');
            const preview = document.querySelector('[data-tiptap-demo-preview]');
            const input = document.getElementById('docs-tiptap-demo-input');
            if (!input) return;

            const html = input.value || '';
            if (output) {
                output.textContent = html || '(empty)';
            }
            if (preview) {
                preview.innerHTML = html || '<p class="text-xs text-muted italic">(empty)</p>';
                window.highlightDocsCode?.();
            }
        };

        document.addEventListener('input', (e) => {
            if (e.target?.id === 'docs-tiptap-demo-input') {
                syncOutput();
            }
        });

        document.addEventListener('click', (e) => {
            const btn = e.target.closest?.('[data-tiptap-demo-action]');
            if (!btn) return;

            const action = btn.getAttribute('data-tiptap-demo-action');
            if (action === 'clear') {
                window.LazyTiptap?.get('docs-tiptap-demo')?.clear();
                syncOutput();
            } else if (action === 'copy') {
                const html = window.LazyTiptap?.get('docs-tiptap-demo')?.getHTML() || '';
                navigator.clipboard?.writeText(html);
                const original = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1400);
            }
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', syncOutput);
        } else {
            syncOutput();
        }
        document.addEventListener('livewire:navigated', syncOutput);
    })();
</script>
