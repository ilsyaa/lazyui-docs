<?php

use Illuminate\Support\Facades\Route;

Route::get('/presets/sidebar-inset', function () {
    return view('presets.sidebar-inset.index');
})->name('presets.sidebar-inset');
