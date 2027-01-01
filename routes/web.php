<?php

use App\Http\Controllers\Admin\AIChatController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WelcomeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch');

Route::get('/', fn() => redirect()->route('admin.dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {

    // ===== LIBRARY AI =====

    Route::prefix('ai')
        ->name('ai.')
        ->controller(AIChatController::class)
        ->group(function () {

            // AI workspace.
            Route::get('/', 'index')
                ->name('index');

            // Create a new conversation.
            Route::post('/conversations', 'store')
                ->middleware('throttle:10,1')
                ->name('conversations.store');

            // Display an existing conversation.
            Route::get('/conversations/{conversation}', 'show')
                ->whereNumber('conversation')
                ->name('show');

            // Send a message.
            Route::post(
                '/conversations/{conversation}/messages',
                'storeMessage'
            )
                ->whereNumber('conversation')
                ->middleware('throttle:10,1')
                ->name('messages.store');

            // Delete a conversation.
            Route::delete(
                '/conversations/{conversation}',
                'destroy'
            )
                ->whereNumber('conversation')
                ->name('conversations.destroy');

            Route::post(
                '/conversations/{conversation}/retry',
                'retry'
            )
                ->whereNumber('conversation')
                ->middleware('throttle:5,1')
                ->name('retry');
        });

    Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


    Route::middleware('staff.permission:categories')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
    });

    Route::middleware('staff.permission:books')->group(function () {
        Route::resource('books', BookController::class)->except('show');
    });

    Route::middleware('staff.permission:orders')->group(function () {
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('orders/{order}/payment', [OrderController::class, 'updatePayment'])->name('orders.payment');
    });


    Route::middleware('admin')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show', 'destroy']);
        Route::patch('employees/{employee}/toggle-active', [EmployeeController::class, 'toggleActive'])
            ->name('employees.toggle-active');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });


    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});
