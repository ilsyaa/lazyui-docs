<?php

return [
    'file_notes' => [
        'resources/js/lazy/components/tiptap-document.js' => 'Word/Google Docs-style Tiptap v3 workspace with zoom, typography controls, page setup drawer, split preview, lazy-loaded Mammoth DOCX import, docx export, and PDF print.',
        'resources/css/lazy/components/tiptap-document.css' => 'A4/Letter paper canvas, page break rules, document settings drawer, split preview, and print media styles.',
        'LazyUI\\Support\\TiptapDocument' => 'PHP helper defining PAGE_FORMATS (A4, Letter, Legal, A5), FONT_GROUPS, FONT_SIZES, TEXT_COLORS, and TiptapDocument::sanitize().',
    ],
    'props' => [
        '<x-lazy::tiptap-document>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Root element ID used with window.LazyTiptapDocument helpers. Auto-generated when omitted.',
            ],
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Name attribute on the synced hidden <textarea> for form submission and Livewire wire:model.',
            ],
            [
                'name' => 'value',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Initial HTML document content (overridden when non-empty default slot HTML is provided).',
            ],
            [
                'name' => 'filename',
                'type' => 'string',
                'default' => "'document'",
                'description' => 'Default base filename (without .docx extension) used when exporting Word documents.',
            ],
            [
                'name' => 'placeholder',
                'type' => 'string',
                'default' => "'Start writing your document...'",
                'description' => 'Placeholder text shown inside an empty document.',
            ],
            [
                'name' => 'pageFormat',
                'type' => "'A4'|'Letter'|'Legal'|'A5'",
                'default' => "'A4'",
                'description' => 'Paper format from TiptapDocument::PAGE_FORMATS (A4, Letter, Legal, or A5).',
            ],
            [
                'name' => 'orientation',
                'type' => "'portrait'|'landscape'",
                'default' => "'portrait'",
                'description' => 'Page orientation for the paper canvas, DOCX export, and PDF print layout.',
            ],
            [
                'name' => 'margins',
                'type' => 'array',
                'default' => "['top' => 2.54, 'right' => 2.54, 'bottom' => 2.54, 'left' => 2.54]",
                'description' => 'Default page margins in centimeters (top, right, bottom, left).',
            ],
            [
                'name' => 'headerLeft',
                'type' => 'string',
                'default' => "''",
                'description' => 'Left header text rendered on the document sheet and exported to DOCX/PDF.',
            ],
            [
                'name' => 'headerRight',
                'type' => 'string',
                'default' => "''",
                'description' => 'Right header text rendered on the document sheet and exported to DOCX/PDF.',
            ],
            [
                'name' => 'footerLeft',
                'type' => 'string',
                'default' => "''",
                'description' => 'Left footer text rendered on the document sheet and exported to DOCX/PDF.',
            ],
            [
                'name' => 'footerCenter',
                'type' => 'string',
                'default' => "''",
                'description' => 'Center footer text rendered on the document sheet and exported to DOCX/PDF.',
            ],
            [
                'name' => 'footerRight',
                'type' => 'string',
                'default' => "''",
                'description' => 'Right footer text rendered on the document sheet and exported to DOCX/PDF.',
            ],
            [
                'name' => 'uploadUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional backend POST endpoint URL for inline document image uploads (multipart/form-data with X-CSRF-TOKEN, returning JSON { url }).',
            ],
            [
                'name' => 'imageMode',
                'type' => "'both'|'upload'|'url'|null",
                'default' => 'auto',
                'description' => "Inline image block mode. Defaults to 'both' when uploadUrl is set, otherwise 'url'.",
            ],
            [
                'name' => 'maxImageSize',
                'type' => 'int',
                'default' => '5',
                'description' => 'Maximum client-side image upload file size in megabytes (MB).',
            ],
            [
                'name' => 'uploadField',
                'type' => 'string',
                'default' => "'image'",
                'description' => 'Multipart FormData field name sent to uploadUrl.',
            ],
            [
                'name' => 'height',
                'type' => 'string',
                'default' => "'760px'",
                'description' => 'CSS height of the document editor workspace container.',
            ],
            [
                'name' => 'allowImportDocx',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables importing .docx files in the browser via Mammoth.',
            ],
            [
                'name' => 'allowExportDocx',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables exporting .docx files in the browser via the open-source docx library.',
            ],
            [
                'name' => 'allowExportPdf',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Enables print-ready PDF export with configured page size, margins, headers, and footers.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables document editing and disables the synced form input.',
            ],
            [
                'name' => 'readonly',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Renders the document paper without the formatting toolbar or Document Settings drawer.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Initial HTML document content (takes precedence over the value prop when non-empty).',
        ],
    ],
    'events' => [
        [
            'name' => 'input (on #<id>-input)',
            'detail' => 'Event (bubbles: true)',
            'description' => 'Dispatched on the synced hidden <textarea> whenever document HTML changes, powering Livewire wire:model and form listeners.',
        ],
        [
            'name' => 'change (on #<id>-input)',
            'detail' => 'Event (bubbles: true)',
            'description' => 'Dispatched alongside input whenever document HTML changes, with temporary image upload placeholders stripped.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyTiptapDocument)',
        'description' => 'Resolve the document editor instance with LazyTiptapDocument.get(id) to read/update HTML, export DOCX/PDF, control zoom, listen to changes via .on(), or access the native Tiptap Editor via .editor.',
        'methods' => [
            ['name' => 'LazyTiptapDocument.get', 'signature' => '(idOrEl): TiptapDocumentComponent|null', 'description' => 'Returns the TiptapDocumentComponent instance for the given element ID or DOM node.'],
            ['name' => 'doc.editor', 'signature' => 'Editor|null', 'description' => 'Accesses the underlying native Tiptap v3 Editor instance.'],
            ['name' => 'doc.getHTML', 'signature' => '(): string', 'description' => 'Returns the current document HTML string (empty string if empty) with temporary upload placeholders stripped.'],
            ['name' => 'doc.getText', 'signature' => '(): string', 'description' => 'Returns the plain text content of the document.'],
            ['name' => 'doc.setContent', 'signature' => '(html: string): void', 'description' => 'Replaces the document content with the given HTML and emits synced input events.'],
            ['name' => 'doc.exportDocx', 'signature' => '(filename?): Promise<void>', 'description' => 'Lazy-loads the docx package and downloads a styled .docx file with headings, tables, page breaks, margins, headers, and footers.'],
            ['name' => 'doc.printPdf', 'signature' => '(): void', 'description' => 'Opens a print-ready view configured with active @page dimensions, orientation, margins, headers, and footers for PDF saving.'],
            ['name' => 'doc.setZoom', 'signature' => '(pct: number|string): void', 'description' => 'Sets the paper canvas zoom percentage (50–150), accepts relative "+10"/"-10" or "reset", and recalculates layout.'],
            ['name' => 'doc.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ id, html, text }). Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const doc = LazyTiptapDocument.get('docs-nda-editor');

if (doc) {
    doc.on('change', ({ html }) => console.log('Document changed:', html.length));

    // Read or update document HTML
    console.log(doc.getHTML());
    doc.setContent('<h1>Updated Agreement</h1><p>Draft v2</p>');

    // Trigger DOCX export, PDF print, or canvas zoom
    doc.exportDocx('nda-2026');
    doc.printPdf();
    doc.setZoom(90);

    // Access native Tiptap Editor
    doc.editor?.commands.focus('end');
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Server-Side Sanitization (TiptapDocument::sanitize)',
            'body' => 'Always sanitize submitted HTML before saving with LazyUI\\Support\\TiptapDocument::sanitize($request->input("document_html")). It preserves safe typography styles (font-family, font-size, color, background-color, text-align), tables, headings, lists, links, images, and page breaks (<hr data-page-break="true">), while stripping scripts, iframes, on* handlers, and unsafe CSS expressions.',
        ],
        [
            'title' => 'Lazy-Loaded DOCX Import/Export & Vite Chunking',
            'body' => 'Both mammoth (DOCX import) and docx (DOCX export) load on demand via dynamic import() only when the user imports or exports a file. Configure vendor-docx (mammoth, docx, jszip) and vendor-tiptap (@tiptap, prosemirror) chunks in vite.config.js to keep initial page loads lean.',
        ],
        [
            'title' => 'PHP Page Formats, Fonts & Header/Footer Tokens',
            'body' => 'TiptapDocument::PAGE_FORMATS, FONT_GROUPS, FONT_SIZES, and TEXT_COLORS define the paper presets, searchable font menu, and ink swatches. The Document Settings drawer also supports unit switching, header/footer distances, page number tokens (# and ##), split preview, and fullscreen mode.',
        ],
        [
            'title' => 'Image Uploads, Livewire & wire:navigate',
            'body' => 'Inline image uploads use the same POST multipart/form-data + X-CSRF-TOKEN contract returning { url } as <x-lazy::tiptap>. Extra attributes like wire:model pass through to the hidden <textarea>, and active editors clean up automatically via LazyUI.onNavigate.',
        ],
    ],
];
