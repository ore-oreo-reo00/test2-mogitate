<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;

Route::get('/', [ProductsController::class, 'products']);
Route::get('/registration', [ProductsController::class, 'registration'])->name('registration');