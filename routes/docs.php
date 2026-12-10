<?php

use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

Route::prefix('docs')->name('docs.')->group(function () {
    Route::get('/', [DocsController::class, 'index'])->name('index');
    Route::get('/installation', [DocsController::class, 'installation'])->name('installation');
    Route::get('/motion', [DocsController::class, 'motion'])->name('motion');
    Route::get('/demo/datatable', [DocsController::class, 'datatableDemo'])->name('demo.datatable');
    Route::get('/demo/command', [DocsController::class, 'commandDemo'])->name('demo.command');
    Route::post('/demo/tiptap/upload', [DocsController::class, 'tiptapUploadDemo'])->name('demo.tiptap.upload');
    Route::post('/demo/tiptap/ai', [DocsController::class, 'tiptapAiDemo'])->name('demo.tiptap.ai');
    Route::match(['post', 'patch'], '/demo/form', [DocsController::class, 'formDemo'])->name('demo.form');
    Route::delete('/demo/form/standard', [DocsController::class, 'formStandardDemo'])->name('demo.form.standard');
    Route::get('/{category}/{slug}', [DocsController::class, 'show'])->name('show');
});
