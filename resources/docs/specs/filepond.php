<?php

return [
    'file_notes' => [
        'resources/js/lazy/components/filepond.js' => 'FilePond wrapper with Image Preview, Type/Size Validation plugins, Livewire wire:model bridge, direct R2/S3 presigned PUT uploads, and wire:navigate cleanup.',
        'resources/css/lazy/components/filepond.css' => 'LazyUI theme-adaptive dropzone, file item cards, progress indicators, and validation states for FilePond.',
    ],
    'props' => [
        '<x-lazy::filepond>' => [
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Form input name (automatically suffixed with [] when multiple is enabled).',
            ],
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Root element ID used with LazyFileUpload helpers and lazy-fileupload-sync. Auto-generated when omitted.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Field label displayed above the FilePond dropzone.',
            ],
            [
                'name' => 'labelTrailing',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Secondary text or named slot rendered on the right side of the label row.',
            ],
            [
                'name' => 'multiple',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Allows selecting and uploading multiple files.',
            ],
            [
                'name' => 'accept',
                'type' => 'string|null',
                'default' => 'null',
                'description' => "Comma-separated accepted MIME types (e.g., 'image/png,image/jpeg,application/pdf'). Enforced by FilePond File Validate Type.",
            ],
            [
                'name' => 'maxSize',
                'type' => 'string|null',
                'default' => 'null',
                'description' => "Maximum per-file size in FilePond syntax (e.g., '2MB', '500KB'). Enforced by FilePond File Validate Size.",
            ],
            [
                'name' => 'maxFiles',
                'type' => 'int|null',
                'default' => 'null',
                'description' => 'Maximum number of files allowed when multiple is enabled.',
            ],
            [
                'name' => 'reorderable',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Enables drag-and-drop reordering of files when multiple is enabled.',
            ],
            [
                'name' => 'existing',
                'type' => 'string|array',
                'default' => '[]',
                'description' => 'Existing file paths, keys, or URLs (or arrays with key/url) preloaded as local FilePond items in edit mode.',
            ],
            [
                'name' => 'baseUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => "Base URL prepended to relative existing file paths when loading previews (e.g., Storage::disk('r2')->url('') or '/storage').",
            ],
            [
                'name' => 'presignUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Backend POST endpoint returning { url, key, headers? } for direct browser PUT uploads to Cloudflare R2 or Amazon S3.',
            ],
            [
                'name' => 'placeholder',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Custom HTML/text for FilePond labelIdle. Defaults to an adaptive upload prompt displaying accepted types and limits.',
            ],
            [
                'name' => 'hint',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Helper text shown below the uploader when no validation error is present.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Explicit validation error message. Automatically falls back to $errors->first($name).',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Manually marks the dropzone in an error state.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables all FilePond interactions.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Marks the label required (*) and adds the native required attribute when no existing files are loaded.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'labelTrailing',
            'description' => 'Optional named slot for custom right-aligned content next to the field label.',
        ],
    ],
    'events' => [
        [
            'name' => 'lazy-fileupload-change',
            'detail' => '{ files }',
            'description' => 'Emitted on [data-lazy-fileupload] whenever files are added, processed, or removed. Each entry contains { id, serverId, source, file, filename, fileSize }.',
        ],
        [
            'name' => 'lazy-fileupload-reorder',
            'detail' => '{ files }',
            'description' => 'Emitted when files are reordered via drag-and-drop with the ordered list of serverId or filename strings.',
        ],
        [
            'name' => 'lazy-fileupload-uploaded',
            'detail' => '{ key, file }',
            'description' => 'Emitted when a direct R2/S3 presigned PUT upload completes successfully.',
        ],
        [
            'name' => 'lazy-fileupload-revert',
            'detail' => '{ key }',
            'description' => 'Emitted when an uploaded presigned file is reverted or removed.',
        ],
        [
            'name' => 'lazy-fileupload-remove-existing',
            'detail' => '{ source }',
            'description' => 'Emitted when a preloaded existing (local) file is removed in edit mode.',
        ],
        [
            'name' => 'lazy-fileupload-sync (window)',
            'detail' => '{ id, existing }',
            'description' => 'Listened on window (e.g., from Livewire $this->dispatch()) to replace the existing file list after saving without a page reload.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyFileUpload)',
        'description' => 'Resolve the file uploader instance with LazyFileUpload.get(id) to read files, sync existing previews, clear uploads, listen to events via .on(), or access the native FilePond instance via .pond.',
        'methods' => [
            ['name' => 'LazyFileUpload.get', 'signature' => '(id): FileUploadComponent|null', 'description' => 'Returns the FileUploadComponent instance for the given element ID.'],
            ['name' => 'upload.pond / getPond', 'signature' => 'FilePond | () => FilePond', 'description' => 'Accesses the underlying native FilePond instance (e.g., upload.pond.addFile(...)).'],
            ['name' => 'upload.getFiles', 'signature' => '(): File[]', 'description' => 'Returns an array of native browser File objects currently held in the uploader.'],
            ['name' => 'upload.setExisting', 'signature' => '(files = []): void', 'description' => 'Replaces the preloaded existing (local) file list—ideal after AJAX or Livewire saves without a full refresh.'],
            ['name' => 'upload.clear', 'signature' => '(): void', 'description' => 'Removes all files currently loaded in the FilePond instance.'],
            ['name' => 'upload.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to uploaded, revert, change, reorder, or remove-existing events. Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const upload = LazyFileUpload.get('gallery_upload');

if (upload) {
    upload.on('uploaded', ({ key, file }) => {
        console.log('Uploaded:', key, file.name);
    });

    // Read current File objects or sync existing files after save
    console.log(upload.getFiles());
    upload.setExisting(['uploads/a.jpg', 'uploads/b.jpg']);

    // Access the native FilePond instance when needed
    upload.pond?.processFiles();
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Three Upload Modes',
            'body' => 'Supports (1) Standard Laravel Forms via storeAsFile: true (submits multipart files natively with no extra backend route), (2) Livewire wire:model via lw.upload() / lw.removeUpload(), and (3) Direct R2/S3 Presigned PUT when presign-url is set.',
        ],
        [
            'title' => 'Direct R2 / S3 Presigned URL Backend',
            'body' => 'When presign-url is provided, FilePond sends POST JSON { filename, content_type, size } with X-CSRF-TOKEN. Return { url, key, headers? } (e.g. from Storage::disk("r2")->temporaryUploadUrl($key, now()->addMinutes(10))); FilePond uploads directly via PUT and stores key as the submitted value.',
        ],
        [
            'title' => 'Edit Mode & Repeated Livewire Saves',
            'body' => 'After saving in Livewire without a page refresh, call $this->dispatch("lazy-fileupload-sync", id: "gallery_upload", existing: $this->existingPaths) so newly uploaded files become local existing items instead of re-uploading on the next submit.',
        ],
        [
            'title' => 'Plugins, wire:navigate & Vite Chunking',
            'body' => 'Automatically registers image-preview, file-validate-type, and file-validate-size plugins once globally, destroys instances via LazyUI.onNavigate, and splits filepond* packages cleanly into a vendor-filepond Vite chunk.',
        ],
    ],
];
