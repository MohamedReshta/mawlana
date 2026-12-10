<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Ensure PHP and Carbon use the application timezone and locale
        if ($tz = config('app.timezone')) {
            date_default_timezone_set($tz);
        }

        if ($locale = config('app.locale')) {
            Carbon::setLocale($locale);
        }
    }
}
