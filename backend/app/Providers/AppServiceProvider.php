<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ProductionPlan;
use App\Observers\ProductionPlanObserver;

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
        ProductionPlan::observe(ProductionPlanObserver::class);
    }
}
