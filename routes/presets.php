<?php

use Illuminate\Support\Facades\Route;

Route::get('/presets/sidebar-inset', function () {
    return view('presets.sidebar-inset.index');
})->name('presets.sidebar-inset');

Route::get('/presets/topbar', function () {
    return view('presets.topbar.index');
})->name('presets.topbar');

Route::get('/presets/dual-sidebar', function () {
    return view('presets.dual-sidebar.index');
})->name('presets.dual-sidebar');
