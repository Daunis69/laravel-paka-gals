<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/products');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// ne vairāk kā 5 mēģinājumi minūtē
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout']);

// admin panelis — tikai pieteiktiem lietotājiem
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('batches', BatchController::class)->except('show');
});
