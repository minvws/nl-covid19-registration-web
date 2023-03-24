<?php

declare(strict_types=1);

namespace App\Providers;

use App\Listeners\CreateMigrationsTableAfterSchemaLoadedListener;
use App\Listeners\LogFailedLoginAttempt;
use App\Listeners\LogLogoutEvent;
use App\Listeners\SingleSession;
use App\Listeners\StoreLastLogin;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Database\Events\SchemaLoaded;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        SchemaLoaded::class => [
            CreateMigrationsTableAfterSchemaLoadedListener::class
        ],
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        Failed::class => [
            LogFailedLoginAttempt::class,
        ],
        Logout::class => [
            LogLogoutEvent::class,
        ],
        Login::class => [
            SingleSession::class,
            StoreLastLogin::class,
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
