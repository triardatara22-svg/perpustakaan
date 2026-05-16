<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        // SAKTI: Memastikan data user selalu tersedia di semua view, terutama Sidebar
        View::composer('*', function ($view) {
            if (Auth::check()) {
                // Kita kirim data user yang bener-bener fresh ke semua halaman
                $view->with('user', Auth::user());
            }
        });
    }
}