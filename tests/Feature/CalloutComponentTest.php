<?php

use Illuminate\Support\Facades\Blade;

it('renders callout with semantic variant, appearance, and accessibility role', function () {
    $infoHtml = Blade::render('<x-lazy::callout variant="info" title="Heads up">Details here.</x-lazy::callout>');

    expect($infoHtml)
        ->toContain('data-lazy-callout')
        ->toContain('data-variant="info"')
        ->toContain('data-appearance="surface"')
        ->toContain('role="note"')
        ->toContain('Heads up')
        ->toContain('Details here.');

    $dangerHtml = Blade::render('<x-lazy::callout variant="danger" appearance="bar" title="Error" dismissible>Failed.</x-lazy::callout>');

    expect($dangerHtml)
        ->toContain('data-variant="danger"')
        ->toContain('data-appearance="bar"')
        ->toContain('role="alert"')
        ->toContain('aria-label="Dismiss"');
});

it('renders custom actions slot on callout', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::callout variant="warning" title="Expiring">
            Rotate token.
            <x-slot:actions>
                <button type="button">Rotate</button>
            </x-slot:actions>
        </x-lazy::callout>
    BLADE);

    expect($html)
        ->toContain('Expiring')
        ->toContain('Rotate token.')
        ->toContain('<button type="button">Rotate</button>');
});

it('serves the callout documentation page successfully', function () {
    $this->get('/docs/display/callout')
        ->assertOk()
        ->assertSee('Callout')
        ->assertSee('Semantic Variants')
        ->assertSee('Dismissible &amp; Actions Slot', false);
});
