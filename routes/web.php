<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::view('dashboard', 'dashboard')
        ->name('dashboard');

    Route::view('profile', 'profile')
        ->name('profile');
    Route::get('/products/create', \App\Livewire\CreateProduct::class)->name('products.create');
});

require __DIR__ . '/auth.php';
