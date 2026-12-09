<?php

use App\Http\Controllers\Templates\CrudController;
use Illuminate\Support\Facades\Route;

Route::prefix('templates')->name('templates.')->group(function () {
    Route::redirect('/', '/templates/crud')->name('index');

    Route::delete('crud', [CrudController::class, 'destroy'])->name('crud.destroy');
    Route::resource('crud', CrudController::class)
        ->parameters(['crud' => 'user'])
        ->only(['index', 'create', 'store', 'show', 'edit', 'update']);
});
