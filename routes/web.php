<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Redirect root to products listing
Route::redirect('/', '/products');

// Resource Routes for Product Management CRUD
Route::resource('products', ProductController::class);
