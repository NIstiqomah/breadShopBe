<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\productController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/get-products', [productController::class, 'getProducts'])->middleware('auth:sanctum');
Route::get('/get-best-products', [productController::class, 'getBestSeller']);

Route::get('/users', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Nurul'],
        ['id' => 2, 'name' => 'Budi'],
    ]);
});