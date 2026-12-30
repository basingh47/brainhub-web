<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        // Local and tests: an error for slow queries (N+1) and for fields that do not exist or are not saved. Never on live
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
