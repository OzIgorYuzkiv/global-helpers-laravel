<?php

namespace GlobalHelpers;

use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\App;

class ServiceProvider extends \Illuminate\Support\ServiceProvider {

    public function boot(Router $router)
    {
        $this->publishes([
            __DIR__.'/config' => config_path('global-helpers'),
        ]);

        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->registerRoutes($router);
        $this->registerMiddleware($router);

    }


    /**
     * Регистрация routes
     */
    public function registerRoutes(Router $router)
    {
        $router->group(['namespace' => 'GlobalHelpers\\Http\\Controllers'], function ($router) {
            require __DIR__ . '/routes.php';
        });
    }

    /**
     * Регистрация middleware
     */
    public function registerMiddleware(Router $router)
    {
        $router->aliasMiddleware('global-helpers.token', Http\Middleware\Token::class);
    }
}
