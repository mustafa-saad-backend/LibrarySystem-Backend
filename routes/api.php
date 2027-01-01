<?php

use App\Http\Controllers\Api\Admin\BookController as AdminBookController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('Register', [AuthController::class, 'Register']);
Route::post('Login', [AuthController::class, 'Login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);


Route::middleware(['auth:sanctum', 'customer'])->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::apiResource('orders', ApiOrderController::class)->only(['index', 'store', 'show']);
    Route::patch('orders{order}received', [ApiOrderController::class, 'markReceived']);
});


Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('api.admin.')->group(function () {
    Route::apiResource('books', AdminBookController::class);
    Route::apiResource('categories', AdminCategoryController::class);

    Route::apiResource('users', AdminUserController::class)->only(['index', 'show', 'destroy']);
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])
        ->name('users.toggle-active');

    Route::apiResource('orders', AdminOrderController::class)->only(['index', 'show']);
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
        ->name('orders.status');
    Route::patch('orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])
        ->name('orders.payment');
});
