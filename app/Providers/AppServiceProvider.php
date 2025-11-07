<?php

namespace App\Providers;

use App\Reports\Renderers\DompdfRenderer;
use App\Reports\Renderers\ReportRendererResolver;
use App\Reports\Renderers\SnappyPdfRenderer;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ReportRendererResolver::class, function ($app) {
            return new ReportRendererResolver([
                $app->make(SnappyPdfRenderer::class),
                $app->make(DompdfRenderer::class),
            ]);
        });
    }

    public function boot(): void
    {
        //
    }
}
