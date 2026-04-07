<?php

namespace App\Providers;

// use Filament\Support\Facades\FilamentAsset;
// use Filament\Support\Assets\Js;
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
        // FilamentAsset::register([
        //     Js::make('cleave-js', 'https://cdn.jsdelivr.net/npm/cleave.js@1/dist/cleave.min.js'),
        // ]);
    }
}
