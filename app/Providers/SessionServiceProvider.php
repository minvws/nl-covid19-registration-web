<?php

declare(strict_types=1);

namespace App\Providers;

use App\Extensions\DatabaseSessionHandler;
use App\Listeners\SingleSession;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class SessionServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        App::Bind(SingleSession::class, function ($app) {
            return new SingleSession(config('session.allow_multiple_admin_sessions', false));
        });

        // Manually extend the session handler with our database session handler
        Session::extend('database', function ($app) {
            $table = $app['config']['session.table'];
            $lifetime = $app['config']['session.lifetime'];
            $connection = $app['db']->connection($app['config']['session.connection']);
            return new DatabaseSessionHandler($connection, $table, $lifetime, $app);
        });
    }
}
