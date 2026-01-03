<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;

class ClearSessionOnLogout
{
    public function handle(Logout $event)
    {
        if ($event->user) {
            // Clear the active session ID so the account is "free" to be used
            // We KEEP the device_token so this device remains "trusted" or "known" if needed,
            // but effectively setting session_id to null allows a new login from anywhere.
            $event->user->update([
                'current_session_id' => null
            ]);
        }
    }
}