<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\KontrolInformasi;

class WebsiteDataServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Menggunakan View Composer untuk berbagi data dengan semua view
        View::composer('*', function ($view) {
            $websiteData = KontrolInformasi::first();
            $view->with('websiteData', $websiteData);
        });
    }
}