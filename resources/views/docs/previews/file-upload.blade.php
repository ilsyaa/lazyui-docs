@php
    $usageCode = <<<'BLADE'
<div class="grid gap-6 md:grid-cols-2">
    <x-lazy::file-upload
        name="cover_image"
        label="Cover Image (Single)"
        accept="image/png,image/jpeg,image/webp"
        max-size="2MB"
        hint="Mendukung PNG, JPG, atau WebP maksimal 2MB."
    />

    <x-lazy::file-upload
        name="attachments"
        label="Lampiran Multi-File"
        :multiple="true"
        :max-files="4"
        max-size="5MB"
        hint="Pilih hingga 4 file sekaligus."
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
    <x-lazy::input name="title" label="Judul Produk" value="Mechanical Keyboard 75%" />

    <x-lazy::file-upload
        id="demo-pond-gallery"
        name="gallery"
        label="Galeri Produk (Reorderable + Existing)"
        :multiple="true"
        :reorderable="true"
        accept="image/png,image/jpeg,image/webp,image/svg+xml"
        max-size="5MB"
        :existing="$demoExisting"
        hint="Tambah file, geser untuk mengurutkan ulang, lalu klik Submit untuk melihat payload request()->all()."
    />

    <x-lazy::button type="submit" size="sm" variant="primary">Submit &amp; Lihat request()->all()</x-lazy::button>
</form>
BLADE;

    $statesCode = <<<'BLADE'
<div class="grid gap-6 md:grid-cols-2">
    <x-lazy::file-upload
        name="required_doc"
        label="Dokumen Wajib"
        :required="true"
        error="Dokumen pendukung wajib diunggah."
    />

    <x-lazy::file-upload
        name="locked_doc"
        label="Upload Dinonaktifkan"
        :disabled="true"
        placeholder="Upload sedang dikunci"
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
        title="Single & Multiple (FilePond)"
        description="Dropzone FilePond dengan image preview, validasi tipe MIME, dan batas ukuran file."
        :code="$usageCode"
    >
        <div class="grid gap-6 md:grid-cols-2">
            <x-lazy::file-upload
                name="cover_image"
                label="Cover Image (Single)"
                accept="image/png,image/jpeg,image/webp"
                max-size="2MB"
                hint="Mendukung PNG, JPG, atau WebP maksimal 2MB."
            />

            <x-lazy::file-upload
                name="attachments"
                label="Lampiran Multi-File"
                :multiple="true"
                :max-files="4"
                max-size="5MB"
                hint="Pilih hingga 4 file sekaligus."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Existing Files, Reorder & Live request()->all() Inspector"
        description="Contoh mode Edit dengan existing files, drag-to-reorder bawaan FilePond, dan simulasi payload form submit."
        :code="$editSubmitCode"
    >
        <div class="space-y-4">
            <form
                id="demo-filepond-form"
                enctype="multipart/form-data"
                onsubmit="event.preventDefault(); window.__inspectPondForm(this)"
                class="space-y-4"
            >
                <x-lazy::input name="title" label="Judul Produk" value="Mechanical Keyboard 75%" />

                <x-lazy::file-upload
                    id="demo-pond-gallery"
                    name="gallery"
                    label="Galeri Produk (Reorderable + Existing)"
                    :multiple="true"
                    :reorderable="true"
                    accept="image/png,image/jpeg,image/webp,image/svg+xml"
                    max-size="5MB"
                    :existing="$demoExisting"
                    hint="Tambah file, geser untuk mengurutkan ulang, lalu klik Submit untuk melihat payload request()->all()."
                />

                <x-lazy::button type="submit" size="sm" variant="primary">Submit &amp; Lihat request()-&gt;all()</x-lazy::button>
            </form>

            <div id="demo-pond-output-wrap" class="hidden min-w-0 max-w-full overflow-hidden rounded-xl border border-subtle bg-sidebar">
                <div class="flex items-center justify-between border-b border-subtle/60 px-3 py-1.5 text-[11px] font-medium text-muted">
                    <span>Simulasi Payload <code>request()->all()</code></span>
                    <button
                        type="button"
                        onclick="document.getElementById('demo-pond-output-wrap').classList.add('hidden')"
                        class="cursor-pointer text-muted hover:text-primary"
                    >
                        Tutup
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
        description="Mendukung pesan error validasi Laravel serta mode disabled."
        :code="$statesCode"
    >
        <div class="grid gap-6 md:grid-cols-2">
            <x-lazy::file-upload
                name="required_doc"
                label="Dokumen Wajib"
                :required="true"
                error="Dokumen pendukung wajib diunggah."
            />

            <x-lazy::file-upload
                name="locked_doc"
                label="Upload Dinonaktifkan"
                :disabled="true"
                placeholder="Upload sedang dikunci"
            />
        </div>
    </x-docs.preview>
</div>
