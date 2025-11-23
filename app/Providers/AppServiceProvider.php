<?php

namespace App\Providers;

use App\Models\Institucion;
use App\Services\MenuLateralBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view): void {
            $view->with('sidebarId', 'app-sidebar');

            static $institucionCache = null;

            if ($institucionCache === null) {
                $institucionCache = Institucion::primera() ?? new Institucion([
                    'nombre' => 'GABA LTDA',
                    'nombre_comercial' => 'GABA LTDA',
                    'telefono' => '+502 0000 0000',
                    'correo_electronico' => 'contacto@gaba.com',
                ]);
            }

            $view->with('institucionActiva', $institucionCache);
            // Compartir institucionNombre globalmente para Blade
            $institucionNombre = $institucionCache->nombre ?? 'GABA LTDA';
            $view->with('institucionNombre', $institucionNombre);

            $usuario = Auth::user();

            if (! $usuario) {
                $view->with('menuLateral', []);

                return;
            }

            static $menuCache = null;

            if ($menuCache === null) {
                $menuCache = app(MenuLateralBuilder::class)->build($usuario);
            }

            $view->with('menuLateral', $menuCache);
        });
    }
}
