<?php

namespace rocker\NgLaravel;

use rocker\NgLaravel\Http\Controllers\NgController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class NgBuildServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // add config
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'angular');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // publish config
        $this->publishes([
            __DIR__.'/../config/config.php' => config_path('angular.php'),
        ], 'config');

        // add route
        $this->setUpRoute();

        // add view
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'angular');

        // publish view
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/angular'),
        ], 'views');
    }

    /**
     * Set up the route.
     *
     * It is a fallback, so every other route takes precedence.
     */
    protected function setUpRoute()
    {
        $exceptedRoutes = [];

        // missing build files should be a 404 instead of the index page
        $output = trim(config('angular.output'), '/');
        if ($output !== '' && $this->prefix() === '') {
            array_push($exceptedRoutes, '(?!'.preg_quote($output).'/)');
        }

        foreach (config('angular.except_routes') as $route) {
            array_push($exceptedRoutes, "(?!$route)");
        }
        $exceptedRoutes = join($exceptedRoutes);
        
        Route::group($this->routeConfiguration(), function () use ($exceptedRoutes) {
            $route = Route::get('/{any?}', [NgController::class, 'index'])
                ->where('any', "^$exceptedRoutes.*$")
                ->fallback();

            if (config('angular.route_name')) {
                $route->name(config('angular.route_name'));
            }
        });
    }
    
    protected function routeConfiguration()
    {
        return array_filter([
            'middleware' => config('angular.middleware'),
            'prefix' => $this->prefix(),
            'domain' => config('angular.domain'),
        ]);
    }

    protected function prefix(): string
    {
        return trim((string) config('angular.prefix'), '/');
    }
}
