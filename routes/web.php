<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatKesehatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ================= DASHBOARD =================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ================= PROFILE (WAJIB UNTUK BREEZE) =================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================= CRUD ALAT KESEHATAN =================
Route::middleware('auth')->group(function () {
    Route::get('/alat', [AlatKesehatanController::class, 'index'])->name('alat.index');
    Route::get('/alat/create', [AlatKesehatanController::class, 'create'])->name('alat.create');
    Route::post('/alat/store', [AlatKesehatanController::class, 'store'])->name('alat.store');
    Route::get('/alat/edit/{id}', [AlatKesehatanController::class, 'edit'])->name('alat.edit');
    Route::post('/alat/update/{id}', [AlatKesehatanController::class, 'update'])->name('alat.update');
    Route::get('/alat/delete/{id}', [AlatKesehatanController::class, 'destroy'])->name('alat.delete');
});

require __DIR__.'/auth.php';
