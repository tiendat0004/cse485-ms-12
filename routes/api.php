<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Lab\CategoryLabController;
use App\Http\Controllers\Lab\ProductLabController;



Route::get(
    '/lab/categories',
    [CategoryLabController::class,'index']
);


Route::post(
    '/lab/categories',
    [CategoryLabController::class,'store']
);


Route::get(
    '/lab/categories/{id}',
    [CategoryLabController::class,'show']
);


Route::put(
    '/lab/categories/{id}',
    [CategoryLabController::class,'update']
);


Route::delete(
    '/lab/categories/{id}',
    [CategoryLabController::class,'destroy']
);




Route::get(
    '/lab/products',
    [ProductLabController::class,'index']
);


Route::post(
    '/lab/products',
    [ProductLabController::class,'store']
);


Route::get(
    '/lab/products/{id}',
    [ProductLabController::class,'show']
);


Route::put(
    '/lab/products/{id}',
    [ProductLabController::class,'update']
);


Route::delete(
    '/lab/products/{id}',
    [ProductLabController::class,'destroy']
);