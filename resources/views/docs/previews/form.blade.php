@php
$standardCode = <<<'BLADE'
{{-- Mode 1: Standard HTML Form (full-page submit / redirect + CSRF + @method spoofing) --}}
<x-lazy::form
    :action="route('projects.destroy', $project)"
    method="DELETE"
    confirm-title="Delete project?"
    confirm="Are you sure you want to permanently delete this project?"
    confirm-variant="danger"
>
    <x-lazy::form.actions align="between">
        <span class="text-xs text-secondary">Submits via browser navigation (redirect + session flash).</span>
        <x-lazy::button type="submit" variant="danger">Delete project</x-lazy::button>
    </x-lazy::form.actions>
</x-lazy::form>
BLADE;

$ajaxCode = <<<'BLADE'
{{-- Mode 2: Built-in AJAX Mode (fetch JSON + 422 error-summary + Save & Stay / Save & Exit) --}}
<x-lazy::form
    id="post-editor-form"
    :action="route('docs.demo.form')"
    method="PATCH"
    ajax
    disable-on-submit
    error-summary
>
    <x-lazy::form.grid cols="2">
        <x-lazy::input name="title" label="Article title" value="Launching LazyUI 2.0" required />
        <x-lazy::input name="slug" label="URL slug" value="launching-lazyui-2-0" required />
    </x-lazy::form.grid>

    <x-lazy::textarea name="summary" label="Summary" rows="2">Short overview shown in changelog cards.</x-lazy::textarea>

    <x-lazy::form.actions divided>
        <x-lazy::button type="submit" name="intent" value="stay" variant="outline">
            Save &amp; Stay
        </x-lazy::button>
        <x-lazy::button type="submit" name="intent" value="exit">
            Save &amp; Exit
        </x-lazy::button>
    </x-lazy::form.actions>
</x-lazy::form>

<script>
    const form = LazyForm.get('post-editor-form');
    form?.on((type, detail) => {
        if (type === 'after-submit' && detail.status === 'success') {
            LazyToast.success(detail.response.message);
        }
        if (type === 'after-submit' && detail.status === 'error') {
            LazyToast.error(detail.error);
        }
    });
</script>
BLADE;

$livewireCode = <<<'BLADE'
{{-- Mode 3: Livewire Mode (auto-detected via wire:submit, no page reload) --}}
<x-lazy::form wire:submit="save" error-summary>
    <x-lazy::form.section
        title="Workspace profile"
        description="Public details shown on invoices and invitations."
        aside
        divided
    >
        <x-lazy::input wire:model="workspaceName" name="workspace_name" label="Workspace name" />
        <x-lazy::input wire:model="supportEmail" name="support_email" type="email" label="Support email" />
    </x-lazy::form.section>

    <x-lazy::form.section
        title="Regional defaults"
        description="Applied automatically for new team members."
        aside
    >
        <x-lazy::form.grid cols="2">
            <x-lazy::input wire:model="timezone" name="timezone" label="Timezone" />
            <x-lazy::input wire:model="currency" name="currency" label="Currency" />
        </x-lazy::form.grid>
    </x-lazy::form.section>

    <x-lazy::form.actions divided>
        <x-lazy::button type="submit" wire:loading.attr="disabled">Update settings</x-lazy::button>
    </x-lazy::form.actions>
</x-lazy::form>
BLADE;

$standardBackendCode = <<<'PHP'
// app/Http/Controllers/ProjectController.php
public function destroy(Project $project): RedirectResponse
{
    $project->delete();

    return to_route('projects.index')
        ->with('lazy-toast-success', 'Project deleted successfully.');
}
PHP;

$ajaxBackendCode = <<<'PHP'
// app/Http/Controllers/PostController.php
public function update(Request $request, Post $post): JsonResponse
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'min:3', 'max:120'],
        'slug' => ['required', 'string', 'min:3', 'max:120'],
        'summary' => ['nullable', 'string', 'max:500'],
        'intent' => ['nullable', 'in:stay,exit'],
    ]);

    $post->update($validated);
    $intent = $validated['intent'] ?? 'exit';

    return response()->json([
        'message' => $intent === 'stay'
            ? 'Draft saved! Staying on the editor.'
            : 'Article saved! Ready to redirect.',
        'intent' => $intent,
        'redirect' => $intent === 'exit' ? route('posts.index') : null,
    ]);
}
PHP;

$livewireBackendCode = <<<'PHP'
// app/Livewire/WorkspaceSettings.php
class WorkspaceSettings extends Component
{
    public string $workspaceName = 'LazyUI Studio';
    public string $supportEmail = 'hello@lazyui.dev';
    public string $timezone = 'Asia/Jakarta';
    public string $currency = 'IDR';

    public function save(): void
    {
        $this->validate([
            'workspaceName' => ['required', 'string', 'max:100'],
            'supportEmail' => ['required', 'email'],
            'timezone' => ['required', 'string'],
            'currency' => ['required', 'string', 'size:3'],
        ]);

        // Persist settings...

        $this->dispatch('lazy-toast', [
            'variant' => 'success',
            'title' => 'Workspace settings updated.',
        ]);
    }
}
PHP;
@endphp

<div class="space-y-8">
    {{-- Mode 1: Standard HTML Form --}}
    <x-docs.preview
        title="Mode 1: Standard HTML Form (Native Submit + Confirm)"
        description="Default browser submit with automatic @csrf, @method spoofing (PUT/PATCH/DELETE), and LazyAlert confirmation. Submits & refreshes the page via standard Laravel redirect."
        :code="$standardCode"
    >
        <div class="w-full max-w-2xl space-y-3">
            <x-lazy::form
                id="docs-demo-standard-form"
                :action="route('docs.demo.form.standard')"
                method="DELETE"
                confirm-title="Delete project?"
                confirm="Are you sure you want to permanently delete this project?"
                confirm-variant="danger"
            >
                <x-lazy::form.actions align="between">
                    <span class="text-xs text-secondary">Submits via real browser POST + @method('DELETE') and refreshes the page.</span>
                    <x-lazy::button type="submit" variant="danger">Delete project</x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>

            @if (session('docs_form_standard_status'))
                <div class="rounded-lg border border-success/30 bg-success/10 px-3 py-2 text-xs text-success">
                    {{ session('docs_form_standard_status') }}
                </div>
            @endif
        </div>
    </x-docs.preview>
    <x-docs.code lang="php" :code="$standardBackendCode" />

    {{-- Mode 2: Built-in AJAX Mode --}}
    <x-docs.preview
        title="Mode 2: AJAX Mode (ajax + disable-on-submit + Save & Stay / Save & Exit)"
        description="Hits Laravel PATCH /docs/demo/form via fetch() without page reload. Try clearing the Title field to test real 422 validation errors, and check the Console for all LazyForm.get(id).on() params."
        :code="$ajaxCode"
    >
        <div class="w-full max-w-2xl space-y-3">
            <x-lazy::form
                id="docs-demo-ajax-form"
                :action="route('docs.demo.form')"
                method="PATCH"
                ajax
                disable-on-submit
                error-summary
                novalidate
            >
                <x-lazy::form.grid cols="2">
                    <x-lazy::input name="title" label="Article title" value="Launching LazyUI 2.0" required />
                    <x-lazy::input name="slug" label="URL slug" value="launching-lazyui-2-0" required />
                </x-lazy::form.grid>

                <x-lazy::textarea name="summary" label="Summary" rows="2">Short overview shown in changelog cards.</x-lazy::textarea>

                <x-lazy::form.actions divided>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="outline">
                        Save &amp; Stay
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Save &amp; Exit
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>

            <div id="docs-demo-ajax-output" class="rounded-lg border border-subtle bg-elevated/50 px-3 py-2 font-mono text-xs text-secondary">
                Ready — click <strong class="text-primary">Save &amp; Stay</strong> or <strong class="text-primary">Save &amp; Exit</strong> to send a real AJAX request to Laravel.
            </div>
        </div>
    </x-docs.preview>
    <x-docs.code lang="php" :code="$ajaxBackendCode" />

    {{-- Mode 3: Livewire Mode + Sectioned Layout --}}
    <x-docs.preview
        title="Mode 3: Livewire Mode (wire:submit) & Sectioned Layout"
        description="Add wire:submit=&quot;save&quot; and LazyUI automatically hands submission to Livewire while keeping sectioned layout, grid, and optional disable-on-submit."
        :code="$livewireCode"
    >
        <div class="w-full max-w-3xl">
            <x-lazy::form id="docs-demo-livewire-preview" action="#livewire-preview" method="PUT">
                <x-lazy::form.section
                    title="Workspace profile"
                    description="Public details shown on invoices and invitations."
                    aside
                    divided
                >
                    <x-lazy::input name="workspace_name" label="Workspace name" value="LazyUI Studio" />
                    <x-lazy::input name="support_email" type="email" label="Support email" value="hello@lazyui.dev" />
                </x-lazy::form.section>

                <x-lazy::form.section
                    title="Regional defaults"
                    description="Applied automatically for new team members."
                    aside
                >
                    <x-lazy::form.grid cols="2">
                        <x-lazy::input name="timezone" label="Timezone" value="Asia/Jakarta" />
                        <x-lazy::input name="currency" label="Currency" value="IDR" />
                    </x-lazy::form.grid>
                </x-lazy::form.section>

                <x-lazy::form.actions divided>
                    <x-lazy::button type="reset" variant="ghost">Reset</x-lazy::button>
                    <x-lazy::button type="submit">Update settings</x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </div>
    </x-docs.preview>
    <x-docs.code lang="php" :code="$livewireBackendCode" />
</div>

<script>
    (function () {
        function bindDemoForms() {
            if (!window.LazyForm) return;

            // Mode 1 demo: real standard HTML submit (full page reload), only notify if user cancels LazyAlert
            const standardEl = document.getElementById('docs-demo-standard-form');
            if (standardEl && standardEl.dataset.demoBound !== 'true') {
                standardEl.dataset.demoBound = 'true';
                LazyForm.get(standardEl)?.on('cancelled', () => {
                    window.LazyToast?.info('Deletion cancelled.');
                });
            }

            // Mode 2 demo: REAL AJAX POST/PATCH to /docs/demo/form
            const ajaxEl = document.getElementById('docs-demo-ajax-form');
            if (ajaxEl && ajaxEl.dataset.demoBound !== 'true') {
                ajaxEl.dataset.demoBound = 'true';
                let ajaxToast = null;

                LazyForm.get(ajaxEl)?.on((type, detail, customEvent) => {
                    console.log('[LazyForm]', {
                        type,
                        detail,
                        payload: detail.formData ? Object.fromEntries(detail.formData.entries()) : null,
                        customEvent,
                    });

                    const output = document.getElementById('docs-demo-ajax-output');

                    if (type === 'submitting') {
                        if (output) {
                            output.textContent = `[submitting] intent="${detail.intent ?? ''}" → sending PATCH to ${detail.action}...`;
                        }
                        ajaxToast = window.LazyToast?.loading(
                            detail.intent === 'stay' ? 'Saving & staying...' : 'Saving & exiting...',
                        );
                    }

                    if (type === 'after-submit') {
                        if (detail.status === 'success') {
                            ajaxToast?.success(detail.response?.message || 'Saved!');
                            if (output) {
                                output.textContent = `[after-submit] HTTP ${detail.httpStatus} | response=${JSON.stringify(detail.response)}`;
                            }
                        } else {
                            ajaxToast?.error(detail.error || 'Validation failed.');
                            if (output) {
                                output.textContent = `[after-submit] HTTP ${detail.httpStatus} ERROR | response=${JSON.stringify(detail.response)}`;
                            }
                        }
                        ajaxToast = null;
                    }
                });
            }

            // Mode 3 visual preview: prevent navigation in static docs page
            const lwPreview = document.getElementById('docs-demo-livewire-preview');
            if (lwPreview && lwPreview.dataset.demoBound !== 'true') {
                lwPreview.dataset.demoBound = 'true';
                LazyForm.get(lwPreview)?.on((type, detail) => {
                    if (type === 'submitting') {
                        detail.event.preventDefault();
                        setTimeout(() => {
                            detail.finish({ status: 'success' });
                            window.LazyToast?.success('Settings updated (Livewire preview).');
                        }, 600);
                    }
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindDemoForms);
        } else {
            bindDemoForms();
        }
        document.addEventListener('livewire:navigated', bindDemoForms);
    })();
</script>
