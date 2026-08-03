<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    return view('welcome');
});


// ============================
// Phiếu 10
// ============================

Route::get(
    '/lab/products-with-category',
    [ProductController::class, 'productsWithCategory']
);


Route::get(
    '/lab/categories-with-count',
    [CategoryController::class, 'categoriesWithCount']
);



// ============================
// Phiếu 11 - Admin Dashboard
// ============================

Route::get(
    '/admin',
    [ProductController::class, 'dashboard']
)->name('admin.dashboard');



// ============================
// Categories
// ============================

Route::get(
    '/admin/categories',
    [CategoryController::class, 'index']
)->name('categories.index');


Route::get(
    '/admin/categories/create',
    [CategoryController::class, 'create']
)->name('categories.create');


Route::post(
    '/admin/categories',
    [CategoryController::class, 'store']
)->name('categories.store');



// Category detail (Phiếu 10)

Route::get(
    '/admin/categories/{category}',
    [CategoryController::class, 'show']
)->name('categories.show');




// ============================
// Products
// ============================


Route::get(
    '/admin/products',
    [ProductController::class, 'index']
)->name('products.index');


Route::get(
    '/admin/products/create',
    [ProductController::class, 'create']
)->name('products.create');


Route::post(
    '/admin/products',
    [ProductController::class, 'store']
)->name('products.store');
Route::get(
    '/admin/categories/{category}/edit',
    [CategoryController::class,'edit']
)->name('categories.edit');


Route::put(
    '/admin/categories/{category}',
    [CategoryController::class,'update']
)->name('categories.update');


Route::delete(
    '/admin/categories/{category}',
    [CategoryController::class,'destroy']
)->name('categories.destroy');
// ============================
// Product P12 - Edit Update Delete
// ============================


Route::get(
    '/admin/products/{product}/edit',
    [ProductController::class,'edit']
)->name('products.edit');



Route::put(
    '/admin/products/{product}',
    [ProductController::class,'update']
)->name('products.update');



Route::delete(
    '/admin/products/{product}',
    [ProductController::class,'destroy']
)->name('products.destroy');