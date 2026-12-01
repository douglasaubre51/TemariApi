<?php

use Illuminate\support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;


Route::post('/users/login', [UserController::class, 'login']);
Route::post('/users/signup', [UserController::class, 'signup']);


Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{id}', [ServiceController::class, 'show']);
Route::post('/services', [ServiceController::class, 'create']);
Route::patch('/services', [ServiceController::class, 'update']);
Route::delete('/services/{id}', [ServiceController::class, 'destroy']);


Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products', [ProductController::class, 'create']);
Route::patch('/products', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);
