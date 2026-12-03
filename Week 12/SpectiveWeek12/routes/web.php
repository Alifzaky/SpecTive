<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaptopController;

// Halaman katalog utama.
Route::get('/', [LaptopController::class, 'index'])->name('home');

// CRUD laptop melalui halaman web.
Route::prefix('laptops')->name('laptops.')->group(function () {
    Route::get('/manage', [LaptopController::class, 'manage'])->name('manage');
    Route::get('/create', [LaptopController::class, 'create'])->name('create');
    Route::post('/', [LaptopController::class, 'store'])->name('store');
    Route::get('/{laptop}/edit', [LaptopController::class, 'edit'])->name('edit');
    Route::put('/{laptop}', [LaptopController::class, 'update'])->name('update');
    Route::delete('/{laptop}', [LaptopController::class, 'destroy'])->name('destroy');
});
