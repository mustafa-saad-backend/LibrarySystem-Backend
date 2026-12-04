<?php

use App\Http\Controllers\Api\Admin\BookController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('Register', [AuthController::class, 'Register']);
Route::post('Login', [AuthController::class, 'Login'])->middleware('throttle:5,1');
Route::post('Logout', [AuthController::class, 'Logout'])->middleware('auth:sanctum');

Route::apiResource('category', AdminCategoryController::class);


Route::apiResource('book', BookController::class);
Route::apiResource('user', UserController::class);



