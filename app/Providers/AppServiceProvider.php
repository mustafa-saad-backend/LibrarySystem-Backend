<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void {}



    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {

            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            $count = $user? $user->unreadNotifications()->count() : 0;

            $view->with('unreadNotificationsCount', $count);
        });
    }
}
