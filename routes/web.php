<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

if (file_exists(base_path('routes/docs.php'))) {
    require base_path('routes/docs.php');
}

if (file_exists(base_path('routes/presets.php'))) {
    require base_path('routes/presets.php');
}

if (file_exists(base_path('routes/templates.php'))) {
    require base_path('routes/templates.php');
}
