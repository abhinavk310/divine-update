<?php

namespace App\Providers;

use App\Models\Package;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
          View::composer(['web.include.header'], function ($view) {
            $header_data = null;
            $packages = Package::orderBy('id', 'asc')->get();
            $header_data = ['packages' => $packages,];
            $view->with('header_data', $header_data);
           
        });
    }
}
