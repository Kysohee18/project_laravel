<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route untuk Halaman Depan
Route::get('/', [PageController::class, 'home'])->name('home');

// Route untuk Halaman About
Route::get('/about', [PageController::class, 'about'])->name('about');
