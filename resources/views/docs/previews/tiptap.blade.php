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
        hint="Try Heading dropdown, Highlight swatches, Link pill, + Add image block, AI Assistant, Search, or Fullscreen."
        upload-url="{{ route('docs.demo.tiptap.upload') }}"
        ai-url="{{ route('docs.demo.tiptap.ai') }}"
        image-mode="both"
        :max-image-size="5"
        container="prose"
        show-count
    >
    </x-lazy::tiptap>
</div>
BLADE;

$uploadBackendCode = <<<'PHP'
// routes/web.php
use App\Http\Controllers\EditorImageController;

Route::post('/editor/upload-image', [EditorImageController::class, 'store'])
    ->middleware('auth')
    ->name('editor.upload-image');

// app/Http/Controllers/EditorImageController.php
namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EditorImageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $path = $validated['image']->store('editor-images', 'public');

        return response()->json([
            'url' => '/storage/' . ltrim($path, '/'),
        ]);
    }
}
PHP;

$aiBackendCode = <<<'PHP'
// routes/web.php
use App\Http\Controllers\EditorAiController;

Route::post('/editor/ai', [EditorAiController::class, 'generate'])
    ->middleware('auth')
    ->name('editor.ai');

// app/Http/Controllers/EditorAiController.php (Laravel AI SDK — composer require laravel/ai)
namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LazyUI\Support\Tiptap;
use function Laravel\Ai\agent;

class EditorAiController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'scope' => ['required', 'in:selection,document,insert'],
            'content' => ['nullable', 'string', 'max:20000'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string'],
        ]);

        $tools = $validated['tools'] ?? Tiptap::PRESETS['standard'];

        $response = agent(
            instructions: Tiptap::aiSystemPrompt($tools),
        )->prompt(json_encode([
            'instruction' => $validated['prompt'],
            'scope' => $validated['scope'],
            'content' => $validated['content'] ?? null,
        ], JSON_UNESCAPED_UNICODE));

        return response()->json([
            'html' => Tiptap::sanitize($response->text, tools: $tools),
        ]);
    }
}
PHP;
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
                hint="Try Heading dropdown, Highlight swatches, Link pill, + Add image block, AI Assistant, Search, or Fullscreen."
                upload-url="{{ route('docs.demo.tiptap.upload') }}"
                ai-url="{{ route('docs.demo.tiptap.ai') }}"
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

    <section id="example-image-upload-backend" class="scroll-mt-20 space-y-3">
        <div>
            <h3
                data-docs-toc-heading
                data-toc-id="example-image-upload-backend"
                data-toc-label="Image Upload Backend"
                data-toc-level="3"
                class="text-base font-medium text-primary"
            >Image Upload Backend (Laravel)</h3>
            <p class="mt-0.5 text-sm text-secondary">
                Receives <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">POST multipart/form-data</code> with <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">X-CSRF-TOKEN</code> using <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">upload-field</code> (default <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">image</code>) and returns <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">{ "url": "/storage/..." }</code>. Run <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">php artisan storage:link</code> once so public uploads are served.
            </p>
        </div>

        <x-docs.code lang="php" :code="$uploadBackendCode" />
    </section>

    <section id="example-ai-assistant-backend" class="scroll-mt-20 space-y-3">
        <div>
            <h3
                data-docs-toc-heading
                data-toc-id="example-ai-assistant-backend"
                data-toc-label="AI Assistant Backend"
                data-toc-level="3"
                class="text-base font-medium text-primary"
            >AI Assistant Backend (Laravel AI SDK)</h3>
            <p class="mt-0.5 text-sm text-secondary">
                Backend-agnostic contract: receives <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">POST</code> JSON <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">{ prompt, scope, content, tools }</code> and returns <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">{ "html": "&lt;p&gt;...&lt;/p&gt;" }</code> (or <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">{ "text": "..." }</code> fallback). Use <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">Tiptap::aiSystemPrompt($tools)</code> so the model matches active editor tools, then sanitize with <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">Tiptap::sanitize()</code>.
            </p>
        </div>

        <x-docs.code lang="php" :code="$aiBackendCode" />
    </section>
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
