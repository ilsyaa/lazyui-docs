<?php

use Illuminate\Support\Facades\File;

it('renders the docs index page with all categories', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSee('Components')
        ->assertSee('Display')
        ->assertSee('Input')
        ->assertSee('Layout')
        ->assertSee('Overlay')
        ->assertSee('External');
});

it('renders all 31 component docs pages with installation, published files, examples, props, and TOC', function () {
    $categories = config('docs.categories', []);
    $checked = 0;

    foreach ($categories as $category => $items) {
        foreach ($items as $slug => $meta) {
            $checked++;

            $this->get("/docs/{$category}/{$slug}")
                ->assertOk()
                ->assertSee($meta['title'])
                ->assertSee('id="installation"', false)
                ->assertSee('Published Files')
                ->assertSee('id="examples"', false)
                ->assertSee('id="props"', false)
                ->assertSee('data-docs-toc', false)
                ->assertSee('On this page');
        }
    }

    expect($checked)->toBe(40);
});

it('displays preset compatibility badges on layout component docs', function () {
    $this->get('/docs/layout/container')
        ->assertOk()
        ->assertSee('Compatible presets:')
        ->assertSee('sidebar-inset')
        ->assertSee('dual-sidebar')
        ->assertSee('topbar');

    $this->get('/docs/layout/nav')
        ->assertOk()
        ->assertSee('Compatible presets:')
        ->assertSee('sidebar-inset')
        ->assertSee('dual-sidebar');
});

it('displays external npm packages on external component docs', function () {
    $this->get('/docs/external/tiptap-document')
        ->assertOk()
        ->assertSee('External NPM Packages')
        ->assertSee('mammoth')
        ->assertSee('docx');

    $this->get('/docs/external/chart')
        ->assertOk()
        ->assertSee('External NPM Packages')
        ->assertSee('apexcharts');
});

it('publishes the LazyUI agent skill via php artisan lazy:skill', function () {
    $target = 'storage/framework/testing-lazy-skill';
    $fullPath = base_path($target);

    File::deleteDirectory($fullPath);

    try {
        $this->artisan('lazy:skill', [
            '--target' => $target,
            '--force' => true,
        ])->assertSuccessful();

        expect(File::isFile("{$fullPath}/SKILL.md"))->toBeTrue();
        expect(File::isFile("{$fullPath}/references/motion.md"))->toBeTrue();
        expect(File::isFile("{$fullPath}/references/components/input/form.md"))->toBeTrue();
    } finally {
        File::deleteDirectory($fullPath);
    }
});

it('renders the core motion utility docs page', function () {
    $this->get('/docs/motion')
        ->assertOk()
        ->assertSee('Motion Utility')
        ->assertSee('window.LazyMotion')
        ->assertSee('data-lazy-motion')
        ->assertSee('data-docs-toc', false);
});

it('renders the installation and cli docs page', function () {
    $this->get('/docs/installation')
        ->assertOk()
        ->assertSee('Installation & CLI Commands', false)
        ->assertSee('lazy:install')
        ->assertSee('lazy:component')
        ->assertSee('lazy:preset')
        ->assertSee('lazy:skill')
        ->assertSee('data-docs-toc', false);
});

it('returns json groups from the command demo endpoint', function () {
    $this->getJson('/docs/demo/command?q=a')
        ->assertOk()
        ->assertJsonStructure(['groups']);
});
