<?php

use App\Http\Controllers\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/v1/products', [ProductApiController::class, 'index']);
