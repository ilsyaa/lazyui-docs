@php
    $usageCode = <<<'BLADE'
<div class="w-full max-w-lg space-y-6">
    <x-lazy::file-upload
        name="cover_image"
        label="Cover Image"
        accept="image/png,image/jpeg,image/webp"
        max-size="2MB"
        hint="Supports PNG, JPG, or WebP up to 2MB."
    />

    <x-lazy::file-upload
        name="resume"
        label="Resume / CV (PDF Only)"
        accept="application/pdf"
        max-size="5MB"
        placeholder="Drop your PDF resume here or <span class='filepond--label-action'>Browse</span>"
        hint="Only PDF documents up to 5MB are accepted."
    />
</div>
BLADE;

    $editSubmitCode = <<<'BLADE'
<form
    id="demo-filepond-form"
    enctype="multipart/form-data"
    onsubmit="event.preventDefault(); window.__inspectPondForm(this)"
    class="space-y-4"
>
    <x-lazy::input name="title" label="Product Title" value="Mechanical Keyboard 75%" />

    <x-lazy::file-upload
        id="demo-pond-gallery"
        name="gallery"
        label="Product Gallery (Reorderable + Existing)"
        :multiple="true"
        :reorderable="true"
        accept="image/png,image/jpeg,image/webp,image/svg+xml"
        max-size="5MB"
        :existing="$demoExisting"
        hint="Add files, drag to reorder, then click Submit to inspect the request()->all() payload."
    />

    <x-lazy::button type="submit" size="sm" variant="primary">Submit &amp; View request()->all()</x-lazy::button>
</form>
BLADE;

    $statesCode = <<<'BLADE'
<div class="w-full max-w-lg space-y-6">
    <x-lazy::file-upload
        name="required_doc"
        label="Required Document"
        :required="true"
        error="Supporting document is required."
    />

    <x-lazy::file-upload
        name="locked_doc"
        label="Disabled Upload"
        :disabled="true"
        placeholder="Upload is locked"
    />
</div>
BLADE;

    $demoExisting = [
        'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 120 80"><rect width="120" height="80" fill="#18181b"/><rect x="20" y="20" width="80" height="40" rx="8" fill="#3b82f6"/></svg>'),
        'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 120 80"><rect width="120" height="80" fill="#18181b"/><circle cx="60" cy="40" r="22" fill="#10b981"/></svg>'),
    ];
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Image & Document Uploads"
        description="Single image upload with preview alongside a PDF-only uploader with a custom dropzone placeholder."
        :code="$usageCode"
    >
        <div class="w-full max-w-lg space-y-6">
            <x-lazy::file-upload
                name="cover_image"
                label="Cover Image"
                accept="image/png,image/jpeg,image/webp"
                max-size="2MB"
                hint="Supports PNG, JPG, or WebP up to 2MB."
            />

            <x-lazy::file-upload
                name="resume"
                label="Resume / CV (PDF Only)"
                accept="application/pdf"
                max-size="5MB"
                placeholder="Drop your PDF resume here or <span class='filepond--label-action'>Browse</span>"
                hint="Only PDF documents up to 5MB are accepted."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Existing Files, Reorder & Live request()->all() Inspector"
        description="Edit mode example with existing files, built-in FilePond drag-to-reorder, and simulated form submission payload."
        :code="$editSubmitCode"
    >
        <div class="w-full max-w-lg space-y-4">
            <form
                id="demo-filepond-form"
                enctype="multipart/form-data"
                onsubmit="event.preventDefault(); window.__inspectPondForm(this)"
                class="space-y-4"
            >
                <x-lazy::input name="title" label="Product Title" value="Mechanical Keyboard 75%" />

                <x-lazy::file-upload
                    id="demo-pond-gallery"
                    name="gallery"
                    label="Product Gallery (Reorderable + Existing)"
                    :multiple="true"
                    :reorderable="true"
                    accept="image/png,image/jpeg,image/webp,image/svg+xml"
                    max-size="5MB"
                    :existing="$demoExisting"
                    hint="Add files, drag to reorder, then click Submit to inspect the request()->all() payload."
                />

                <x-lazy::button type="submit" size="sm" variant="primary">Submit &amp; View request()-&gt;all()</x-lazy::button>
            </form>

            <div id="demo-pond-output-wrap" class="hidden min-w-0 max-w-full overflow-hidden rounded-xl border border-subtle bg-sidebar">
                <div class="flex items-center justify-between border-b border-subtle/60 px-3 py-1.5 text-[11px] font-medium text-muted">
                    <span>Simulated <code>request()->all()</code> Payload</span>
                    <button
                        type="button"
                        onclick="document.getElementById('demo-pond-output-wrap').classList.add('hidden')"
                        class="cursor-pointer text-muted hover:text-primary"
                    >
                        Close
                    </button>
                </div>
                <pre id="demo-pond-output" class="max-w-full overflow-x-auto whitespace-pre-wrap break-all p-3 font-mono text-xs leading-relaxed text-primary"></pre>
            </div>
        </div>

        <script>
            window.__inspectPondForm = function (form) {
                const fd = new FormData(form);
                const payload = {};
                for (const [key, val] of fd.entries()) {
                    const formatted = val instanceof File
                        ? (val.name ? { __UploadedFile__: val.name, size: val.size, type: val.type || 'application/octet-stream' } : null)
                        : val;
                    if (formatted === null) continue;
                    if (key.endsWith('[]')) {
                        const base = key.slice(0, -2);
                        if (!Array.isArray(payload[base])) payload[base] = [];
                        payload[base].push(formatted);
                    } else {
                        payload[key] = formatted;
                    }
                }
                const wrap = document.getElementById('demo-pond-output-wrap');
                const pre = document.getElementById('demo-pond-output');
                if (wrap && pre) {
                    pre.textContent = JSON.stringify(payload, null, 2);
                    wrap.classList.remove('hidden');
                }
            };
        </script>
    </x-docs.preview>

    <x-docs.preview
        title="Validation & Disabled States"
        description="Supports Laravel validation error messages and disabled state."
        :code="$statesCode"
    >
        <div class="w-full max-w-lg space-y-6">
            <x-lazy::file-upload
                name="required_doc"
                label="Required Document"
                :required="true"
                error="Supporting document is required."
            />

            <x-lazy::file-upload
                name="locked_doc"
                label="Disabled Upload"
                :disabled="true"
                placeholder="Upload is locked"
            />
        </div>
    </x-docs.preview>
</div>
