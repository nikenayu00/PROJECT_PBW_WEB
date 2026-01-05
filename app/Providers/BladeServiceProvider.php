<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Helper untuk safely get route atau fallback
        Blade::if('routeExists', function ($routeName) {
            return app('router')->has($routeName);
        });

        // Helper untuk safe route dengan fallback
        Blade::directive('routeOrFallback', function ($expression) {
            $parts = explode(',', $expression);
            $routeName = trim($parts[0], " '\"");
            $fallback = isset($parts[1]) ? trim($parts[1], " '\"") : "'/dashboard'";
            
            return "<?php echo app('router')->has('{$routeName}') ? route('{$routeName}') : '{$fallback}'; ?>";
        });

        // Blade macro untuk create safe link
        Blade::macro('safeRoute', function ($routeName, $fallback = null) {
            $fallback = $fallback ?? route('home');
            return app('router')->has($routeName) ? route($routeName) : $fallback;
        });
    }
}
