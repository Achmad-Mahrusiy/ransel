<?php

namespace App\Providers;

use App\Models\Peminjaman;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // angka di lencana "Antrean" sidebar admin selalu dihitung dari database
        View::composer('partials.sidebar-admin', function ($view) {
            $view->with('jumlahMenunggu', Peminjaman::where('status', Peminjaman::MENUNGGU)->count());
        });
    }
}
