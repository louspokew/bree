<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [RequestController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests/store', [RequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/edit/{id}', [RequestController::class, 'edit'])->name('requests.edit');
    Route::put('/requests/update/{id}', [RequestController::class, 'update'])->name('requests.update');
    Route::delete('/requests/delete/{id}', [RequestController::class, 'destroy'])->name('requests.destroy');
    Route::post('/requests/review/{id}', [RequestController::class, 'review'])->name('requests.review');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/status/{id}', [AdminController::class, 'updateStatus'])->name('admin.status');
});

require __DIR__.'/auth.php';
