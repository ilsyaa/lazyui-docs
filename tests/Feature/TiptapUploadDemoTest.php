<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;

it('uploads a valid image for the tiptap docs demo and returns its public url', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('banner.png', 400, 200);

    $response = $this->postJson(route('docs.demo.tiptap.upload'), [
        'image' => $file,
    ]);

    $response->assertSuccessful()
        ->assertJsonStructure(['url']);

    $url = $response->json('url');
    expect($url)->toStartWith('/storage/tiptap-demo/');

    $relativePath = ltrim(str_replace('/storage/', '', $url), '/');
    Storage::disk('public')->assertExists($relativePath);
});

it('rejects non-image files on the tiptap upload endpoint', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml');

    $this->postJson(route('docs.demo.tiptap.upload'), [
        'image' => $file,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['image']);
});

it('renders the tiptap floating ai dock only when aiUrl is provided or ai is explicitly in tools', function () {
    $defaultHtml = Blade::render('<x-lazy::tiptap name="body" />');
    expect($defaultHtml)
        ->not->toContain('data-tiptap-ai-dock');

    $withUrlHtml = Blade::render('<x-lazy::tiptap name="body" ai-url="/editor/ai" />');
    expect($withUrlHtml)
        ->toContain('data-tiptap-ai-dock')
        ->toContain('data-tiptap-ai-action="Proofread"')
        ->toContain('data-tiptap-ai-accept')
        ->toContain('data-tiptap-ai-reject')
        ->toContain('\/editor\/ai');

    $withExplicitToolHtml = Blade::render('<x-lazy::tiptap name="body" :tools="[\'bold\', \'ai\']" :ai-actions="[\'Translate to English\']" />');
    expect($withExplicitToolHtml)
        ->toContain('data-tiptap-ai-dock')
        ->toContain('data-tiptap-ai-action="Translate to English"')
        ->not->toContain('data-tiptap-ai-action="Proofread"');

    $excludedHtml = Blade::render('<x-lazy::tiptap name="body" ai-url="/editor/ai" :exclude="[\'ai\']" />');
    expect($excludedHtml)
        ->not->toContain('data-tiptap-ai-dock');
});

it('returns sanitized html from the tiptap docs ai demo endpoint', function () {
    $response = $this->postJson(route('docs.demo.tiptap.ai'), [
        'prompt' => 'Ubah Hai jadi Hi',
        'scope' => 'document',
        'content' => '<p>Hai namaku ilsyaa</p>',
        'tools' => ['heading', 'bulletList', 'bold', 'code'],
    ]);

    $response->assertSuccessful()
        ->assertJsonStructure(['html']);

    expect($response->json('html'))
        ->toBe('<p>Hi namaku ilsyaa</p>');
});
