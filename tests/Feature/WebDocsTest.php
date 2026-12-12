<?php

use App\Models\User;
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

    expect($checked)->toBe(43);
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

it('renders the full-page crud template demos and supports user crud lifecycle', function () {
    $this->get('/templates/crud')
        ->assertOk()
        ->assertSee('Users')
        ->assertSee('users-table');

    $this->get('/templates/crud/create')
        ->assertOk()
        ->assertSee('Create user')
        ->assertSee('data-ajax="true"', false)
        ->assertSee('data-toast="each"', false)
        ->assertSee('novalidate', false);

    $createdId = $this->postJson('/templates/crud', [
        'name' => 'LazyUI Demo User',
        'email' => 'demo-crud-test-1@example.com',
        'role' => 'Engineer',
        'status' => 'active',
        'salary' => 75000,
    ])->assertCreated()
        ->assertJsonPath('data.name', 'LazyUI Demo User')
        ->json('data.id');

    $this->get("/templates/crud/{$createdId}")
        ->assertOk()
        ->assertSee('demo-crud-test-1@example.com');

    $this->get("/templates/crud/{$createdId}/edit")
        ->assertOk()
        ->assertSee('demo-crud-test-1@example.com');

    $this->getJson('/templates/crud?draw=1')
        ->assertOk()
        ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

    $this->putJson("/templates/crud/{$createdId}", [
        'name' => 'LazyUI Demo User Updated',
        'email' => 'demo-crud-test-1@example.com',
        'role' => 'Manager',
        'status' => 'pending',
        'salary' => 90000,
    ])->assertOk()
        ->assertJsonPath('data.name', 'LazyUI Demo User Updated')
        ->assertJsonPath('data.role', 'Manager');

    $this->deleteJson('/templates/crud', [
        'ids' => [$createdId],
    ])->assertOk();

    $bulkOne = $this->postJson('/templates/crud', [
        'name' => 'Bulk Temp A',
        'email' => 'demo-bulk-a@example.com',
        'role' => 'Member',
        'status' => 'active',
        'salary' => 50000,
    ])->assertCreated()->json('data.id');

    $bulkTwo = $this->postJson('/templates/crud', [
        'name' => 'Bulk Temp B',
        'email' => 'demo-bulk-b@example.com',
        'role' => 'Member',
        'status' => 'active',
        'salary' => 52000,
    ])->assertCreated()->json('data.id');

    $this->deleteJson('/templates/crud', ['ids' => [$bulkOne, $bulkTwo]])
        ->assertOk()
        ->assertJsonPath('deleted', 2);

    $redirectResponse = $this->post('/templates/crud', [
        'name' => 'Toast Redirect User',
        'email' => 'demo-crud-toast@example.com',
        'role' => 'Engineer',
        'status' => 'active',
        'salary' => 80000,
        'intent' => 'exit',
    ]);

    $redirectResponse
        ->assertRedirect('/templates/crud')
        ->assertSessionHas('lazy-toast-success', 'User created successfully.');

    $toastUser = User::where('email', 'demo-crud-toast@example.com')->firstOrFail();

    $this->followingRedirects()
        ->put("/templates/crud/{$toastUser->id}", [
            'name' => 'Toast Redirect User Updated',
            'email' => 'demo-crud-toast@example.com',
            'role' => 'Engineer',
            'status' => 'active',
            'salary' => 85000,
            'intent' => 'stay',
        ])
        ->assertOk()
        ->assertSee('data-lazy-toast-flash', false)
        ->assertSee('User updated successfully.');

    $this->deleteJson('/templates/crud', ['ids' => [$toastUser->id]])
        ->assertOk();
});
