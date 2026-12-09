<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        // Reject hidden campaign URLs before CSRF, validation and submission throttling.
        $this->app->make(\Illuminate\Contracts\Http\Kernel::class)->addToMiddlewarePriorityBefore(
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\RequireTigoSource::class
        );

        $this->configureRateLimiting();

        $this->routes(function () {
            Route::get('/robots.txt', [\App\Http\Controllers\SeoController::class, 'robots']);
            Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap']);

            Route::get('/health', static function () {
                \Illuminate\Support\Facades\DB::connection()->getPdo();

                if (config('session.driver') === 'database') {
                    \Illuminate\Support\Facades\DB::connection(config('session.connection'))
                        ->table(config('session.table'))
                        ->exists();
                }

                return response()->json([
                    'status' => 'ok',
                ]);
            });

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            require base_path('routes/monitor.php');
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('tigo-leads', fn (Request $request) => Limit::perMinute(5)->by('tigo:'.$request->ip()));

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
