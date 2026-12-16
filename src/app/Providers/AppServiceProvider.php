<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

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
        // Sistema de temas: si config('inmobiliaria.tema') es distinto
        // de 'base', las vistas se buscan primero en
        // resources/views/themes/{tema} y, si una vista no existe ahí,
        // se usa la base (fallback). Así el panel, el login y las
        // legales conservan el diseño actual hasta que el diseñador
        // las entregue.
        $tema = config('inmobiliaria.tema', 'base');
        if ($tema && $tema !== 'base') {
            $rutaTema = resource_path('views/themes/' . $tema);
            if (is_dir($rutaTema)) {
                View::getFinder()->prependLocation($rutaTema);
            }
        }

        // Cada permiso (ej. 'inmuebles.crear') funciona como Gate: @can,
        // Gate::allows y el middleware 'permiso:' lo resuelven con
        // User::tienePermiso. El administrador pasa siempre.
        Gate::before(function ($user, $ability) {
            return $user->tienePermiso($ability) ? true : null;
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('src/routes/api.php'));

            Route::middleware('web')
                ->group(base_path('src/routes/web.php'));
        });

      /*$this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });*/
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
