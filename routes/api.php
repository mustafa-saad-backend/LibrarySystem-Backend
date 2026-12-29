<?php

use App\Http\Controllers\Api\Admin\BookController as AdminBookController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController as ApiBookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\LanguageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('Register', [AuthController::class, 'Register']);
Route::post('forgotPassword', [AuthController::class, 'forgotPassword']);
Route::post('verify', [AuthController::class, 'verify']);

Route::post('Login', [AuthController::class, 'Login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);


Route::middleware(['auth:sanctum', 'customer'])->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

Route::post('resetPassword', [AuthController::class, 'resetPassword']);



  Route::middleware('auth:sanctum')->group(function () {
    Route::post('Logout', [AuthController::class, 'logout']);
    Route::apiResource('orders', ApiOrderController::class)->only(['index', 'store', 'show']);
    Route::patch('orders{order}received', [ApiOrderController::class, 'markReceived']);
});


    Route::apiResource('favorites', FavoriteController::class);


     Route::get('notifications/{user}/all', [NotificationController::class, 'index']);
     Route::post('notifications/{user}/{id}/read', [NotificationController::class, 'markAsRead']);
     Route::post('notifications/{user}/readAll', [NotificationController::class, 'markAllAsRead']);


        Route::apiResource('books', ApiBookController::class);
        Route::post('profile/{user}/update',[ ProfileController::class,'update']);
        Route::get('profile/{user}',[ ProfileController::class,'show']);
        Route::get('UserOrderCount',[ ProfileController::class,'index']);


        Route::post('save-fcm-token', [AuthController::class, 'saveFcmToken']);

        Route::post('language', [LanguageController::class, 'updateApiLocale']);

        Route::get('report', [ReportController::class, 'activityReport']);


    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('api.admin.')->group(function () {
    Route::apiResource('books', AdminBookController::class);
    Route::apiResource('categories', AdminCategoryController::class);

    Route::apiResource('users', AdminUserController::class)->only(['index', 'show', 'destroy']);
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])
        ->name('users.toggle-active');

        Route::apiResource('orders', OrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');
        Route::patch('orders/{order}/payment', [OrderController::class, 'updatePayment'])
            ->name('orders.payment');
    });
    }
);
