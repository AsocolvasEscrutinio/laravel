<?php

namespace App\Providers;

use App\Models\TableResult;
use App\Policies\TableResultPolicy;
use Illuminate\Support\Facades\Gate;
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
        // =====================================================================
        // REGISTRO DE POLÍTICAS DE SEGURIDAD
        // =====================================================================
        // En Laravel 11 el auto-discovery funciona si el modelo y la policy
        // están en las rutas convencionales. Lo registramos explícitamente
        // para mayor claridad y control.
        Gate::policy(TableResult::class, TableResultPolicy::class);

        // =====================================================================
        // GATE GLOBAL: Puerta de acceso para el Panel de Administración
        // Uso en Blade: @can('acceder-panel-admin')
        // Uso en PHP:   Gate::authorize('acceder-panel-admin');
        // =====================================================================
        Gate::define('acceder-panel-admin', function ($user) {
            return $user->isAdmin() && $user->activo;
        });

        // =====================================================================
        // GATE GLOBAL: Permite el acceso a la pantalla de conteo de votos
        // Uso: Gate::authorize('registrar-votos');
        // =====================================================================
        Gate::define('registrar-votos', function ($user) {
            return $user->isTestigo()
                && $user->activo
                && $user->telefono_verificado;
        });

        // =====================================================================
        // GATES GRANULARES DE PERMISOS
        // Si el usuario tiene permisos=null (admin sin restricciones) se concede
        // siempre. Si tiene un array de permisos, solo se concede si está incluido.
        // =====================================================================
        Gate::define('gestionar-admins', function ($user) {
            return $user->isAdmin() && $user->activo && $user->tienePermiso('puede_crear_admins');
        });

        Gate::define('puede-auditar-descuadres', function ($user) {
            return $user->isAdmin() && $user->activo && $user->tienePermiso('puede_auditar_descuadres');
        });

    }
}
