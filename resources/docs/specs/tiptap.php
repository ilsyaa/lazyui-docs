<?php

return [
    'file_notes' => [
        'resources/js/lazy/components/tiptap.js' => 'Tiptap v3 rich text editor runtime with PHP-driven extension loading, inline image upload/URL block, floating bottom AI dock with inline ProseMirror diff, find & replace, fullscreen mode, and wire:navigate cleanup.',
        'resources/css/lazy/components/tiptap.css' => 'Simple Editor toolbar, floating dropdown menus, bottom AI dock & inline diff decorations, prose typography, table controls, and inline image upload block styles.',
        'LazyUI\\Support\\Tiptap' => 'PHP helper providing ALL_TOOLS, PRESETS (minimal, standard, full), resolveTools(), aiSystemPrompt(), and allowlist-based server-side HTML sanitization.',
    ],
    'props' => [
        '<x-lazy::tiptap>' => [
            [
                'name' => 'id',
                'type' => 'string|null',
                'default' => 'auto',
                'description' => 'Root element ID used with window.LazyTiptap helpers. Auto-generated when omitted.',
            ],
            [
                'name' => 'name',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Name attribute on the synced hidden <textarea> for form submission and automatic Laravel validation error lookup.',
            ],
            [
                'name' => 'label',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Field label displayed above the editor.',
            ],
            [
                'name' => 'labelTrailing',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Right-aligned text or named slot next to the label.',
            ],
            [
                'name' => 'hint',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Helper text displayed below the editor when no validation error is active.',
            ],
            [
                'name' => 'error',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Validation error message. Automatically falls back to $errors->first($name).',
            ],
            [
                'name' => 'value',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Initial HTML content (overridden when non-empty default slot HTML is provided).',
            ],
            [
                'name' => 'placeholder',
                'type' => 'string',
                'default' => "'Start writing...'",
                'description' => 'Placeholder text shown when the editor document is empty.',
            ],
            [
                'name' => 'preset',
                'type' => "'minimal'|'standard'|'full'",
                'default' => "'standard'",
                'description' => 'Built-in PHP tool preset: minimal (9 tools), standard (22 tools, omits table/horizontalRule/clearFormat; ai appears when aiUrl is set), or full (all 25 tools).',
            ],
            [
                'name' => 'tools',
                'type' => 'array|null',
                'default' => 'null',
                'description' => 'Explicit PHP allowlist of tool keys (overrides preset). Controls both toolbar buttons and loaded ProseMirror extensions.',
            ],
            [
                'name' => 'exclude',
                'type' => 'array',
                'default' => '[]',
                'description' => 'Tool keys to remove from the selected preset or allowlist.',
            ],
            [
                'name' => 'codeLanguages',
                'type' => 'array|null',
                'default' => 'null',
                'description' => "Plain list of language slugs (['php', 'go', 'rust']) for the Code Block suggestion pill. Defaults to 15 common languages (users can also type any custom language).",
            ],
            [
                'name' => 'toolbar',
                'type' => 'bool',
                'default' => 'true',
                'description' => 'Shows or hides the formatting toolbar (always hidden when readonly is true).',
            ],
            [
                'name' => 'uploadUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Backend POST endpoint URL for inline image block uploads (multipart/form-data with X-CSRF-TOKEN, returning JSON { url }).',
            ],
            [
                'name' => 'imageMode',
                'type' => "'both'|'upload'|'url'|null",
                'default' => 'auto',
                'description' => "Controls the inline image block UI. Defaults to 'both' when uploadUrl is provided, otherwise 'url'.",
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
                'name' => 'aiUrl',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Backend POST JSON endpoint for the floating bottom AI dock ({ prompt, scope, content, tools } -> { html } or { text }). Enabling aiUrl shows the floating bottom AI prompt bar with inline diff review.',
            ],
            [
                'name' => 'aiActions',
                'type' => 'array|null',
                'default' => 'null',
                'description' => "Custom quick-action items shown above the AI prompt bar on focus. Defaults to ['Proofread', 'Improve writing', 'Make shorter', 'Make longer', 'Summarize'].",
            ],
            [
                'name' => 'container',
                'type' => 'string|null',
                'default' => 'null',
                'description' => "Centers editor content with a max-width: 'prose' (48rem), 'sm', 'md', 'lg', 'xl', '2xl', 'wide', 'full', or any CSS length (e.g. '720px').",
            ],
            [
                'name' => 'minHeight',
                'type' => 'string',
                'default' => "'220px'",
                'description' => 'Minimum CSS height of the editable content area.',
            ],
            [
                'name' => 'maxHeight',
                'type' => 'string|null',
                'default' => 'null',
                'description' => 'Optional maximum CSS height with internal vertical scrolling.',
            ],
            [
                'name' => 'maxlength',
                'type' => 'int|null',
                'default' => 'null',
                'description' => 'Hard character limit enforced by Tiptap CharacterCount.',
            ],
            [
                'name' => 'showCount',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Displays live word and character counts below the editor.',
            ],
            [
                'name' => 'invalid',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Forces invalid error border styling.',
            ],
            [
                'name' => 'disabled',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Disables editing and disables the synced form input.',
            ],
            [
                'name' => 'readonly',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Renders content in read-only mode without the formatting toolbar.',
            ],
            [
                'name' => 'required',
                'type' => 'bool',
                'default' => 'false',
                'description' => 'Marks the field required (*) and adds required to the synced <textarea>.',
            ],
        ],
    ],
    'slots' => [
        [
            'name' => 'default',
            'description' => 'Optional initial HTML content (takes precedence over the value prop when non-empty).',
        ],
        [
            'name' => 'labelTrailing',
            'description' => 'Optional named slot rendered on the right side of the field label row.',
        ],
    ],
    'events' => [
        [
            'name' => 'input (on #<id>-input)',
            'detail' => 'Event (bubbles: true)',
            'description' => 'Dispatched on the synced hidden <textarea> whenever editor HTML changes, powering Livewire wire:model and native form listeners.',
        ],
        [
            'name' => 'change (on #<id>-input)',
            'detail' => 'Event (bubbles: true)',
            'description' => 'Dispatched alongside input whenever editor HTML changes, with temporary image upload placeholders stripped.',
        ],
        [
            'name' => 'lazy-tiptap-ai (on #<id>)',
            'detail' => '{ id, prompt, scope, content, tools, signal, resolve, reject }',
            'description' => "Dispatched when the 'ai' tool is explicitly enabled in :tools without an aiUrl prop, allowing custom JS or Livewire AI integrations.",
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyTiptap)',
        'description' => 'Resolve the editor instance with LazyTiptap.get(id) to read HTML/text, update content, subscribe to change events via .on(), or access the native Tiptap v3 Editor via .editor.',
        'methods' => [
            ['name' => 'LazyTiptap.get', 'signature' => '(idOrEl): TiptapComponent|null', 'description' => 'Returns the TiptapComponent instance for the element ID or DOM node.'],
            ['name' => 'tiptap.editor', 'signature' => 'Editor|null', 'description' => 'Accesses the underlying native Tiptap v3 Editor instance (e.g., tiptap.editor.isActive("bold")).'],
            ['name' => 'tiptap.getHTML', 'signature' => '(): string', 'description' => 'Returns the serialized HTML string (or empty string if empty) with unfinished upload placeholders removed.'],
            ['name' => 'tiptap.getText', 'signature' => '(): string', 'description' => 'Returns the plain text content of the editor.'],
            ['name' => 'tiptap.setContent', 'signature' => '(html: string): void', 'description' => 'Replaces the editor content with the given HTML string and emits update events to the synced input.'],
            ['name' => 'tiptap.clear', 'signature' => '(): void', 'description' => 'Clears all content in the editor and syncs the hidden <textarea>.'],
            ['name' => 'tiptap.focus', 'signature' => '(position?): void', 'description' => 'Moves keyboard focus into the ProseMirror editor.'],
            ['name' => 'tiptap.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change events ({ id, html, text }). Returns an unsubscribe function.'],
            ['name' => 'tiptap.destroy', 'signature' => '(): void', 'description' => 'Destroys the Tiptap Editor instance and clears fullscreen scroll lock if active.'],
        ],
        'example' => <<<'JS'
const tiptap = LazyTiptap.get('article-editor');

if (tiptap) {
    tiptap.on('change', ({ html }) => {
        console.log('Updated HTML:', html);
    });

    console.log(tiptap.getHTML(), tiptap.getText());
    tiptap.setContent('<p>Updated from JavaScript.</p>');
    tiptap.focus('end');

    // Access the native Tiptap v3 Editor instance
    console.log('Bold active:', tiptap.editor?.isActive('bold'));
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Server-Side Sanitization (Tiptap::sanitize)',
            'body' => 'Never store unsanitized browser HTML. Call LazyUI\\Support\\Tiptap::sanitize($request->input("content"), preset: "standard", tools: ..., exclude: ...) with the same tool allowlist used in Blade. It strips <script>, <iframe>, <svg>, on* attributes, and unsafe URLs while keeping only tags permitted by the enabled tools.',
        ],
        [
            'title' => 'AI Assistant Dock, Inline Diff & Tiptap::aiSystemPrompt()',
            'body' => 'Set ai-url="/your-ai-endpoint" to display the floating bottom AI prompt bar with upward quick actions, AbortController stop button, and inline ProseMirror word/block diff review (Reject / Accept). Scope is detected automatically: "selection" when text is highlighted, "document" when editing an existing document without selection, or "insert" when empty. On your Laravel backend (e.g. laravel/ai agent()), pass LazyUI\\Support\\Tiptap::aiSystemPrompt($tools) as instructions and sanitize output with Tiptap::sanitize($response->text, tools: $tools).',
        ],
        [
            'title' => 'Image Upload Backend Contract',
            'body' => 'Clicking + Add inserts an inline Image Upload/URL block. When upload-url is set, files are uploaded via POST multipart/form-data using the uploadField name (default image) and X-CSRF-TOKEN header. Return JSON { "url": "/storage/..." } (src and path keys are also accepted).',
        ],
        [
            'title' => 'Livewire wire:model & wire:navigate Safe',
            'body' => 'Extra Blade attributes such as wire:model or wire:model.live are forwarded directly to the synced <textarea>, while the ProseMirror surface is wrapped in wire:ignore. Active editors are cleanly destroyed on livewire:navigating via LazyUI.onNavigate and re-mounted on livewire:navigated.',
        ],
        [
            'title' => 'Vite Vendor Chunking',
            'body' => 'Place @tiptap/* and prosemirror* packages in a dedicated vendor-tiptap chunk in vite.config.js so rich-text editor dependencies are cached separately from your application code.',
        ],
    ],
];
