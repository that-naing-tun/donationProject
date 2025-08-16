<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {

        View::composer('partials.admin.topBar', function ($view) {
            $user = auth()->user();
            $unreadNotifications = $user ? $user->unreadNotifications()->get() : collect();
            $view->with('unreadNotifications', $unreadNotifications);
        });
    }
}
