<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiturController;

// Root route langsung ke controller
Route::get('/', [FiturController::class, 'index'])->name('home');

// Route untuk menampilkan data
Route::get('/data-fitur', [FiturController::class, 'index'])->name('fitur.index');
