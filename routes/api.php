<?php

use App\Http\Controllers\Api\Admin\BookController;
use App\Http\Controllers\Api\Admin\BookController as AdminBookController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\UserController;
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

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('Register', [AuthController::class, 'Register']);
Route::post('forgotPassword', [AuthController::class, 'forgotPassword']);
Route::post('verify', [AuthController::class, 'verify']);

Route::post('Login', [AuthController::class, 'Login'])->middleware('throttle:5,1');


Route::post('resetPassword', [AuthController::class, 'resetPassword']);



  Route::middleware('auth:sanctum')->group(function () {
    Route::post('Logout', [AuthController::class, 'logout']);
    Route::apiResource('orders', ApiOrderController::class)->only(['index', 'store', 'show']);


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
    }
);
