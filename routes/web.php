<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

if (file_exists(base_path('routes/admin.php'))) {
    require base_path('routes/admin.php');
}

if (file_exists(base_path('routes/admin.php'))) {
    require base_path('routes/admin.php');
}
