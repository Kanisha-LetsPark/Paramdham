<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    
        view()->composer('*', function ($view) {
            $view->with('side_bar_logo', Setting::latest()->first());
        });

    }
}
