<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use App\Listeners\CheckDeviceOnLogin;
use App\Listeners\ClearSessionOnLogout;

class SingleDeviceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register Login Check
        Event::listen(
            Login::class,
            [CheckDeviceOnLogin::class, 'handle']
        );

        // Register Logout Cleanup
        Event::listen(
            Logout::class,
            [ClearSessionOnLogout::class, 'handle']
        );
    }
}