<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return 'Owner Dashboard';
})->name('dashboard');
