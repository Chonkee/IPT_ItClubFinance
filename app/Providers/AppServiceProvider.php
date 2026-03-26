<?php

namespace App\Providers;

use App\Models\FundCollection;
use App\Observers\FundCollectionObserver;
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
        FundCollection::observe(FundCollectionObserver::class);
    }
}
