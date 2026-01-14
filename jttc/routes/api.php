<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API CRUD Orders
Route::post('/orders', [OrderController::class, 'store']);       // Create
Route::get('/orders', [OrderController::class, 'index']);        // Read (API version if needed)
Route::put('/orders/{id}', [OrderController::class, 'update']);  // Update
Route::delete('/orders/{id}', [OrderController::class, 'destroy']); // Delete