<?php

declare(strict_types=1);

namespace Squareetlabs\VeriFactu\Providers;

use Illuminate\Support\ServiceProvider;

class VeriFactuServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Registrar bindings, singletons, etc.
        $this->mergeConfigFrom(__DIR__.'/../../config/verifactu.php', 'verifactu');

        // Register services as singletons
        $this->app->singleton(\Squareetlabs\VeriFactu\Services\QrCodeService::class);
        $this->app->singleton(\Squareetlabs\VeriFactu\Services\PdfService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publicar archivos de configuración
        $this->publishes([
            __DIR__.'/../../config/verifactu.php' => config_path('verifactu.php'),
        ], 'verifactu-config');

        // Publicar migraciones
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        // Publicar vistas
        $this->publishes([
            __DIR__.'/../../resources/views' => resource_path('views/vendor/verifactu'),
        ], 'verifactu-views');

        // Cargar vistas desde el paquete
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'verifactu');
    }
} 