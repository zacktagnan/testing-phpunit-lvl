<?php

// use App\Enums\UserRole;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\ProductController;

Route::get("/", function () {
    $userName = "PJCM";
    return view("welcome");
});

// - Aplicando solo el middleware de autenticación general...
// Route::middleware('auth')->group(function () {
//     Route::prefix('product')->as('product.')->group(function () {
//         Route::post('', [ProductController::class, 'store'])->name('store');
//     });
// });
// - Aplicando el middleware de autenticación y el de role...
// Route::middleware(['auth', 'role:admin,editor'])->group(function () {
//     Route::prefix('product')->as('product.')->group(function () {
//         Route::post('', [ProductController::class, 'store'])->name('store');
//     });
// });
// - Aplicando el middleware de autenticación a todo el conjunto de rutas,
// pero el de role solo a un determinado grupo y con un valor por defecto...
// Route::middleware('auth')->group(function () {
// ==================================================================================
// Route::group([], function () {
//     Route::prefix('product')->as('product.')->middleware('role:' . UserRole::ADMIN->value)->group(function () {
//         Route::post('', [ProductController::class, 'store'])->name('store');
//     });
// });
