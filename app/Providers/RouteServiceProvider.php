<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
            // Web routes with session, CSRF and bindings
            if (file_exists(base_path('routes/web.php'))) {
                Route::middleware('web')->group(base_path('routes/web.php'));
            }

            // API routes
            if (file_exists(base_path('routes/api.php'))) {
                Route::prefix('api')->middleware('api')->group(base_path('routes/api.php'));
            }
        });
    }
}
