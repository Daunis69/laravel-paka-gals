<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

// visiem šiem maršrutiem automātiski priekšā ir /api
Route::get('/products', [ApiController::class, 'products']);
Route::get('/batches', [ApiController::class, 'batches']);
