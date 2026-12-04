<?php

namespace App\Providers;

use App\Models\City;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $cityId = Request::input('city');
            $city = null;

            if ($cityId) {
                $city = City::find($cityId);
            }

            if (!$city) {
                $city = City::with('region.citySetting')->first();
            }

            if (!$city) {
                abort(404, 'City not found');
            }

            $view->with('city', $city);
        });
    }
}
