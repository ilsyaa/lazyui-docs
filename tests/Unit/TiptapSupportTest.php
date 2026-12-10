<?php

use LazyUI\Support\Tiptap;

it('resolves presets, explicit tools, and exclusions', function () {
    expect(Tiptap::resolveTools('minimal'))
        ->toContain('bold', 'italic', 'link')
        ->not->toContain('table', 'image', 'heading', 'fullscreen');

    expect(Tiptap::resolveTools('standard'))
        ->toContain('undo', 'redo', 'heading', 'taskList', 'highlight', 'align', 'image', 'search', 'fullscreen')
        ->not->toContain('table');

    expect(Tiptap::resolveTools('full', exclude: ['image', 'table']))
        ->toContain('highlight', 'taskList', 'codeBlock', 'horizontalRule')
        ->not->toContain('image', 'table');

    expect(Tiptap::resolveTools(tools: ['bold', 'italic', 'nonexistent']))
        ->toBe(['bold', 'italic']);
});

it('strips xss payloads, event handlers, and dangerous urls', function () {
    $dirty = '<p onclick="alert(1)">Hello <strong>world</strong></p>'
        .'<script>alert("xss")</script>'
        .'<a href="javascript:alert(1)" target="_blank">Bad Link</a>'
        .'<a href="https://lazyui.dev" target="_blank">Good Link</a>'
        .'<img src="javascript:alert(1)" onerror="alert(2)">';

    $clean = Tiptap::sanitize($dirty, preset: 'standard');

    expect($clean)
        ->toContain('<p>Hello <strong>world</strong></p>')
        ->toContain('<a href="https://lazyui.dev" target="_blank" rel="noopener noreferrer">Good Link</a>')
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('onerror')
        ->not->toContain('javascript:')
        ->not->toContain('<img');
});

it('only allows html tags and styles matching enabled tools', function () {
    $html = '<h4>Subheading</h4>'
        .'<p style="text-align: justify">Aligned</p>'
        .'<mark style="background-color: rgba(250, 204, 21, 0.34)">Note</mark>'
        .'<img src="https://example.com/a.png" alt="ok" style="text-align: center">'
        .'<table><tr><td>Cell</td></tr></table>';

    $minimal = Tiptap::sanitize($html, preset: 'minimal');
    expect($minimal)
        ->not->toContain('<h4>')
        ->not->toContain('text-align')
        ->not->toContain('<mark')
        ->not->toContain('<img')
        ->not->toContain('<table>')
        ->toContain('Subheading')
        ->toContain('Aligned');

    $full = Tiptap::sanitize($html, preset: 'full');
    expect($full)
        ->toContain('<h4>Subheading</h4>')
        ->toContain('style="text-align: justify"')
        ->toContain('<mark style="background-color: rgba(250, 204, 21, 0.34)">Note</mark>')
        ->toContain('<img src="https://example.com/a.png" alt="ok" style="text-align: center">')
        ->toContain('<table>');
});

it('preserves safe language classes on code blocks during sanitization', function () {
    $html = '<pre><code class="language-php">echo 1;</code></pre>'
        .'<pre><code class="evil-class">echo 2;</code></pre>';

    $clean = Tiptap::sanitize($html, tools: ['codeBlock']);
    expect($clean)
        ->toContain('<code class="language-php">echo 1;</code>')
        ->not->toContain('evil-class');

    $inlineOnly = Tiptap::sanitize($html, tools: ['code']);
    expect($inlineOnly)
        ->not->toContain('language-php')
        ->toContain('<code>echo 1;</code>');
});

it('builds a context-aware ai system prompt from enabled tools', function () {
    expect(Tiptap::ALL_TOOLS)->toContain('ai');
    expect(Tiptap::resolveTools('standard'))->toContain('ai');

    $minimalPrompt = Tiptap::aiSystemPrompt(tools: ['bold', 'italic', 'bulletList']);
    expect($minimalPrompt)
        ->toContain('<p>, <br>')
        ->toContain('<strong>')
        ->toContain('<em>')
        ->toContain('<ul><li><p>...</p></li></ul>')
        ->not->toContain('<h1>')
        ->not->toContain('<table>')
        ->not->toContain('language-slug');

    $fullPrompt = Tiptap::aiSystemPrompt(preset: 'full');
    expect($fullPrompt)
        ->toContain('<h1>, <h2>, <h3>, <h4>')
        ->toContain('data-type="taskList"')
        ->toContain('<pre><code class="language-slug">')
        ->toContain('<table>');
});
