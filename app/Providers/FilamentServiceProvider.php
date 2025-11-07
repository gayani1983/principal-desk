<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register print stylesheet and script only if they exist
        if (file_exists(public_path('css/filament-print.css'))) {
            Filament::registerStyles([
                'filament-print' => asset('css/filament-print.css'),
            ]);
        }

        if (file_exists(public_path('css/filament-theme.css'))) {
            Filament::registerStyles([
                'filament-theme' => asset('css/filament-theme.css'),
            ]);
        }

        if (file_exists(public_path('js/filament-print.js'))) {
            Filament::registerScripts([
                'filament-print' => asset('js/filament-print.js'),
            ]);
        }
    }
}
