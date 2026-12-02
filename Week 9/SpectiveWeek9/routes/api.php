<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaptopApiController;


// LOGIN
// Tidak membutuhkan JWT
Route::post('/login', [AuthController::class, 'login']);


// PROTECTED API
Route::middleware('jwt')->group(function () {

    // Endpoint utama aplikasi
    foreach (['laptops', 'programs'] as $resource) {

        Route::get("/{$resource}", [
            LaptopApiController::class,
            'index'
        ]);

        Route::post("/{$resource}", [
            LaptopApiController::class,
            'store'
        ]);

        Route::put("/{$resource}/{id}", [
            LaptopApiController::class,
            'update'
        ]);

        Route::delete("/{$resource}/{id}", [
            LaptopApiController::class,
            'destroy'
        ]);

    }

});
