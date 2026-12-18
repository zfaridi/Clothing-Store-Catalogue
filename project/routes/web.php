<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WishlistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home page
Route::get('/', [ProductController::class, 'index']);

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::get('/products/{id}-{slug}', [ProductController::class, 'show'])->name('products.show');

// Brands
Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/create', [BrandController::class, 'create'])->name('brands.create');
Route::get('/brands/{id}-{slug}', [BrandController::class, 'show'])->name('brands.show');

// Categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::get('/categories/{id}-{slug}', [CategoryController::class, 'show'])->name('categories.show');


// Store new products
Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

// Store new brands
Route::post('/brands', [BrandController::class, 'store'])
    ->name('brands.store');

// Store new categories
Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');


// Edit and update products
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// Edit and update brands
Route::get('/brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
Route::put('/brands/{id}', [BrandController::class, 'update'])->name('brands.update');

// Edit and update categories
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');


// Delete products
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

// Delete brands
Route::delete('/brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');

// Delete categories
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{id}', [WishlistController::class, 'store'])->name('wishlist.store');
Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');