<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

it('renders POST form with csrf token and double submit guard by default', function () {
    $html = Blade::render('<x-lazy::form action="/save"><button type="submit">Save</button></x-lazy::form>');

    expect($html)
        ->toContain('method="POST"')
        ->toContain('action="/save"')
        ->toContain('name="_token"')
        ->toContain('data-lazy-form')
        ->toContain('data-prevent-double-submit="true"')
        ->not->toContain('name="_method"');
});

it('spoofs PUT, PATCH, and DELETE methods and omits csrf for GET forms', function () {
    $patchHtml = Blade::render('<x-lazy::form action="/posts/1" method="patch" files disable-on-submit confirm="Save?" confirm-title="Confirm save" confirm-variant="warning"></x-lazy::form>');

    expect($patchHtml)
        ->toContain('method="POST"')
        ->toContain('name="_method" value="PATCH"')
        ->toContain('enctype="multipart/form-data"')
        ->toContain('data-disable-on-submit="true"')
        ->toContain('data-confirm="Save?"')
        ->toContain('data-confirm-title="Confirm save"')
        ->toContain('data-confirm-variant="warning"');

    $getHtml = Blade::render('<x-lazy::form action="/search" method="GET"></x-lazy::form>');

    expect($getHtml)
        ->toContain('method="GET"')
        ->not->toContain('name="_token"')
        ->not->toContain('name="_method"');
});

it('renders validation error summary for default and named error bags', function () {
    $viewErrors = new ViewErrorBag;
    $viewErrors->put('default', new MessageBag(['title' => ['The title field is required.']]));
    $viewErrors->put('billing', new MessageBag(['card' => ['The card number is invalid.']]));

    View::share('errors', $viewErrors);

    try {
        $defaultHtml = Blade::render('<x-lazy::form error-summary></x-lazy::form>');

        expect($defaultHtml)
            ->toContain('data-lazy-form-errors')
            ->toContain('The title field is required.')
            ->not->toContain('The card number is invalid.');

        $namedHtml = Blade::render('<x-lazy::form error-summary error-bag="billing" error-title="Billing issues:"></x-lazy::form>');

        expect($namedHtml)
            ->toContain('Billing issues:')
            ->toContain('The card number is invalid.');
    } finally {
        View::share('errors', new ViewErrorBag);
    }
});

it('renders form layout sub-components cleanly', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::form action="/profile" method="PUT">
            <x-lazy::form.section title="Profile" description="Public info" aside divided>
                <x-lazy::form.grid cols="2">
                    <input name="first_name" />
                    <input name="last_name" />
                </x-lazy::form.grid>
            </x-lazy::form.section>
            <x-lazy::form.actions align="between" divided>
                <button type="submit" name="intent" value="stay">Save &amp; Stay</button>
                <button type="submit" name="intent" value="exit">Save &amp; Exit</button>
            </x-lazy::form.actions>
        </x-lazy::form>
    BLADE);

    expect($html)
        ->toContain('Profile')
        ->toContain('Public info')
        ->toContain('md:grid-cols-12')
        ->toContain('sm:grid-cols-2')
        ->toContain('justify-between')
        ->toContain('value="stay"')
        ->toContain('value="exit"');
});

it('renders ajax mode attributes and error container', function () {
    $html = Blade::render('<x-lazy::form action="/api/posts" method="POST" ajax toast error-summary></x-lazy::form>');

    expect($html)
        ->toContain('data-ajax="true"')
        ->toContain('data-toast="input"')
        ->toContain('data-error-summary="true"')
        ->toContain('data-lazy-form-errors')
        ->toContain('hidden');

    $toastSummaryHtml = Blade::render('<x-lazy::form action="/api/posts" method="POST" ajax toast="summary"></x-lazy::form>');

    expect($toastSummaryHtml)
        ->toContain('data-toast="summary"');

    $toastFirstHtml = Blade::render('<x-lazy::form action="/api/posts" method="POST" ajax toast="first"></x-lazy::form>');

    expect($toastFirstHtml)
        ->toContain('data-toast="first"');

    $toastEachHtml = Blade::render('<x-lazy::form action="/api/posts" method="POST" ajax toast="each"></x-lazy::form>');

    expect($toastEachHtml)
        ->toContain('data-toast="each"');
});

it('serves the form documentation page and handles demo ajax endpoint', function () {
    $this->get('/docs/input/form')
        ->assertOk()
        ->assertSee('Mode 1: Standard HTML Form', false)
        ->assertSee('Mode 2: AJAX Mode', false)
        ->assertSee('Mode 3: Livewire Mode', false);

    $this->patchJson('/docs/demo/form', [
        'title' => 'LazyUI Release',
        'slug' => 'lazyui-release',
        'intent' => 'stay',
    ])
        ->assertOk()
        ->assertJson([
            'intent' => 'stay',
            'data' => [
                'title' => 'LazyUI Release',
                'slug' => 'lazyui-release',
            ],
        ]);

    $this->patchJson('/docs/demo/form', [
        'title' => '',
        'slug' => '',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'slug']);

    $this->from('/docs/input/form')
        ->delete('/docs/demo/form/standard')
        ->assertRedirect('/docs/input/form')
        ->assertSessionHas('docs_form_standard_status');
});
