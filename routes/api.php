<?php

use App\Http\Controllers\Api\Admin\BookController;
use App\Http\Controllers\Api\Admin\BookController as AdminBookController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('Register', [AuthController::class, 'Register']);
Route::post('Login', [AuthController::class, 'Login'])->middleware('throttle:5,1');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('orders', ApiOrderController::class)->only(['index', 'store', 'show']);

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        Route::apiResource('books', AdminBookController::class);
        Route::apiResource('categories', AdminCategoryController::class);

        Route::apiResource('users', UserController::class)->only(['index', 'show', 'destroy']);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');

        Route::apiResource('orders', OrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');
        Route::patch('orders/{order}/payment', [OrderController::class, 'updatePayment'])
            ->name('orders.payment');
    });
});
