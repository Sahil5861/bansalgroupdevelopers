<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        view()->composer('admin.includes.sidebar', function ($view) {
            $settings = Setting::first();

            $view->with([
                'settings' => $settings
            ]);
        });

        View::composer('admin.includes.header', function ($view) {

            $notifications = AdminNotification::latest()
                ->take(3)
                ->get();

            $unreadCount = AdminNotification::whereNull('read_at')
                ->count();

            $view->with([
                'headerNotifications' => $notifications,
                'headerUnreadCount' => $unreadCount,
            ]);
        });
    }
}