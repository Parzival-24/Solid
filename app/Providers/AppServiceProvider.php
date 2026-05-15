<?php

namespace App\Providers;

use App\Services\ReporteService;
use App\Services\Reportes\GeneradorReporteProgresoPeso;
use App\Services\Reportes\GeneradorReporteCondicionCorporal;
use App\Services\Reportes\GeneradorReporteInventario;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->tag([
            GeneradorReporteProgresoPeso::class,
            GeneradorReporteCondicionCorporal::class,
            GeneradorReporteInventario::class,
        ], 'reporte_generadores');

        $this->app->singleton(ReporteService::class, function ($app) {
            return new ReporteService($app->tagged('reporte_generadores'));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
