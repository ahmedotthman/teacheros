<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Session;

class UpdateUserSession
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        // When user logs in, save the current Session ID to their record
        $event->user->update([
            'current_session_id' => Session::getId()
        ]);
    }
}