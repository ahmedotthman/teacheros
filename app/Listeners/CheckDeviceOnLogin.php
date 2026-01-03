<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class CheckDeviceOnLogin
{
    public function handle(Login $event)
    {
        $user = $event->user;
        $incomingDeviceToken = request()->cookie('device_token');
        
        // 1. Check if the user account is currently active (has a session ID in DB)
        if ($user->current_session_id) {
            
            // 2. Check if the device matches the active session's device
            // We allow re-login ONLY if the device token cookie matches the database
            if ($user->device_token && $incomingDeviceToken !== $user->device_token) {
                
                // --- BLOCK LOGIN ---
                
                // Immediately log them out to prevent access
                Auth::guard('web')->logout();
                Session::invalidate();
                
                // Throw an error to the frontend
                throw ValidationException::withMessages([
                    'email' => [
                        'هذا الحساب مرتبط بجهاز آخر. يجب تسجيل الخروج من الجهاز القديم أولاً.'
                        // 'This account is linked to another active device. Please logout from the old device first.'
                    ],
                ]);
            }
        }

        // --- ALLOW LOGIN ---

        // Generate a new device token if one doesn't exist (First time or Fresh login)
        $newDeviceToken = $incomingDeviceToken ?: (string) Str::uuid();

        // Update User Record with new Session ID and Device Token
        $user->update([
            'current_session_id' => Session::getId(),
            'device_token' => $newDeviceToken
        ]);

        // Queue the device token as a long-lived cookie (1 year)
        // This ensures "Seamless" login next time on this specific browser
        Cookie::queue(Cookie::forever('device_token', $newDeviceToken));
    }
}