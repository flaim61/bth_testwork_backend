<?php

use App\Http\Controllers\Web\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/product/{product}', [CatalogController::class, 'productShow'])->name('product.show');
Route::get('/login', [CatalogController::class, 'login'])->name('login');

Route::prefix('admin')->group(function () {
    Route::get('/products', [CatalogController::class, 'adminProductsIndex'])->name('admin.products.index');
    Route::get('/products/create', [CatalogController::class, 'adminProductsCreate'])->name('admin.products.create');
    Route::get('/products/{product}/edit', [CatalogController::class, 'adminProductsEdit'])->name('admin.products.edit');
});
