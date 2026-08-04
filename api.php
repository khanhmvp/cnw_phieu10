<?php
use App\Http\Controllers\Lab\ProductLabController;
use App\Http\Controllers\Lab\CategoryLabController;
use Illuminate\Support\Facades\Route;
Route::prefix('lab')->group(function () {
    Route::get('/products-with-category', [ProductLabController::class, 'index']);
    Route::get('/categories-with-count',[CategoryLabController::class, 'categoryWithCount']);
    Route::get('/categories', [CategoryLabController::class, 'index']);
    Route::post('/categories', [CategoryLabController::class, 'store']);
    Route::get('/categories/{id}', [CategoryLabController::class, 'show']);
    Route::put('/categories/{id}', [CategoryLabController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryLabController::class, 'destroy']);
    Route::get('/products', [ProductLabController::class, 'index']);
    Route::post('/products', [ProductLabController::class, 'store']);
    Route::get('/products/{id}', [ProductLabController::class, 'show']);
    Route::put('/products/{id}', [ProductLabController::class, 'update']);
    Route::delete('/products/{id}', [ProductLabController::class, 'destroy']);
});