<?php

namespace App\Providers;

use App\Models\NavbarItem;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        View::composer(['layouts.app', 'layouts.home-app'], function ($view) {
            $websiteSetting = Schema::hasTable('website_settings')
                ? WebsiteSetting::first()
                : null;
            $navbarItems = Schema::hasTable('navbar_items')
                ? NavbarItem::orderBy('urutan')->get()
                : collect();

            $view->with(compact('websiteSetting', 'navbarItems'));
        });

         if (request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
