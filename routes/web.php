<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
Route::post('/customers/{customer}/assign', [CustomerController::class, 'assignEmployee'])->name('customers.assign');
