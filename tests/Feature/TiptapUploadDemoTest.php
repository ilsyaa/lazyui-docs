<?php

use Illuminate\Http\UploadedFile;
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
