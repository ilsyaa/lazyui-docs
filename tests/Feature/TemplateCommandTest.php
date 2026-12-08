<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->originalWebRoutes = File::get(base_path('routes/web.php'));
    $this->cleanupPaths = [];
});

afterEach(function () {
    File::put(base_path('routes/web.php'), $this->originalWebRoutes);

    foreach ($this->cleanupPaths as $path) {
        if (File::isDirectory($path)) {
            File::deleteDirectory($path);
        } elseif (File::exists($path)) {
            File::delete($path);
        }
    }
});

it('generates a sheet crud template with datatable, form requests, and idempotent routes', function () {
    $this->cleanupPaths = [
        app_path('Http/Controllers/SampleWidgetController.php'),
        app_path('Http/Requests/StoreSampleWidgetRequest.php'),
        app_path('Http/Requests/UpdateSampleWidgetRequest.php'),
        resource_path('views/sample-widgets'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-widgets',
        '--model' => 'SampleWidget',
        '--ui' => 'sheet',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SampleWidgetController.php')))->toBeTrue()
        ->and(File::exists(app_path('Http/Requests/StoreSampleWidgetRequest.php')))->toBeTrue()
        ->and(File::exists(app_path('Http/Requests/UpdateSampleWidgetRequest.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/index.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/create.blade.php')))->toBeFalse();

    $controller = File::get(app_path('Http/Controllers/SampleWidgetController.php'));
    expect($controller)
        ->toContain('public function index(Request $request): View|JsonResponse')
        ->toContain('if ($request->expectsJson())')
        ->toContain('DataTables::eloquent($query)')
        ->toContain('public function destroy(Request $request): JsonResponse|RedirectResponse')
        ->not->toContain('bulkDestroy')
        ->not->toContain('public function data()')
        ->not->toContain('public function create(): View')
        ->not->toContain('edit_url');

    $view = File::get(resource_path('views/sample-widgets/index.blade.php'));
    expect($view)
        ->toContain('<x-lazy::datatable')
        ->toContain('<x-lazy::sheet')
        ->toContain('LazyDataTable?.get(')
        ->toContain('LazySheet?.get(')
        ->toContain('LazyForm?.get(');

    $routes = File::get(base_path('routes/web.php'));
    expect($routes)
        ->not->toContain("Route::get('sample-widgets/data'")
        ->toContain("Route::delete('sample-widgets'")
        ->toContain("Route::resource('sample-widgets'");

    // Running again should not duplicate routes
    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-widgets',
        '--model' => 'SampleWidget',
        '--ui' => 'sheet',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    $routesAfter = File::get(base_path('routes/web.php'));
    expect(substr_count($routesAfter, "Route::resource('sample-widgets'"))->toBe(1);
});

it('generates a multi-page crud template with create, edit, and _form views', function () {
    $this->cleanupPaths = [
        app_path('Http/Controllers/SamplePanel'),
        app_path('Http/Requests/SamplePanel'),
        resource_path('views/sample-panel'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-orders',
        '--model' => 'SampleOrder',
        '--ui' => 'page',
        '--panel' => 'sample-panel',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SamplePanel/SampleOrderController.php')))->toBeTrue()
        ->and(File::exists(app_path('Http/Requests/SamplePanel/StoreSampleOrderRequest.php')))->toBeTrue()
        ->and(File::exists(app_path('Http/Requests/SamplePanel/UpdateSampleOrderRequest.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/index.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/create.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/show.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/edit.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/_form.blade.php')))->toBeTrue();

    $controller = File::get(app_path('Http/Controllers/SamplePanel/SampleOrderController.php'));
    expect($controller)
        ->toContain('namespace App\Http\Controllers\SamplePanel;')
        ->toContain('public function create(): View')
        ->toContain('public function show(SampleOrder $sampleOrder): View')
        ->toContain('public function edit(SampleOrder $sampleOrder): View')
        ->toContain("->addColumn('show_url', fn (SampleOrder \$sampleOrder): string => route('sample-panel.sample-orders.show', \$sampleOrder))")
        ->toContain("->addColumn('edit_url', fn (SampleOrder \$sampleOrder): string => route('sample-panel.sample-orders.edit', \$sampleOrder))");
});

it('rejects invalid template or ui variant', function () {
    $this->artisan('lazy:template', [
        'template' => 'unknown-template',
        '--no-interaction' => true,
    ])->assertFailed();

    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'items',
        '--ui' => 'invalid-ui',
        '--no-interaction' => true,
    ])->assertFailed();
});
