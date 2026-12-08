<?php

use App\Http\Controllers\TemplateDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('templates')->name('templates.')->group(function () {
    Route::redirect('/', '/templates/crud/sheet')->name('index');

    Route::prefix('crud')->name('crud.')->group(function () {
        Route::get('/sheet', [TemplateDemoController::class, 'crudSheet'])->name('sheet');

        Route::get('/page', [TemplateDemoController::class, 'crudPageIndex'])->name('page.index');
        Route::get('/page/create', [TemplateDemoController::class, 'crudPageCreate'])->name('page.create');
        Route::get('/page/{id}', [TemplateDemoController::class, 'crudPageShow'])->name('page.show');
        Route::get('/page/{id}/edit', [TemplateDemoController::class, 'crudPageEdit'])->name('page.edit');

        Route::post('/', [TemplateDemoController::class, 'crudStore'])->name('store');
        Route::put('/{id}', [TemplateDemoController::class, 'crudUpdate'])->name('update');
        Route::delete('/', [TemplateDemoController::class, 'crudDestroy'])->name('destroy');
    });
});
