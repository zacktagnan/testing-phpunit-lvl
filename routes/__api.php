<?php

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// Route::prefix('product')->as('product.')
//     // ->middleware('role:' . UserRole::ADMIN->value)
//     ->middleware(['auth:sanctum', 'role:' . UserRole::ADMIN->value])
//     ->group(function () {
//         Route::post('', [ProductController::class, 'store'])->name('store');
//     });
