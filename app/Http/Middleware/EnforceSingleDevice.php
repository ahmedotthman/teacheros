<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class EnforceSingleDevice
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = Session::getId();

            // If the user has a session ID stored in DB, but it doesn't match the current one
            if ($user->current_session_id && $user->current_session_id !== $currentSessionId) {
                
                // Log them out
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Redirect with error message
                return redirect()->route('login')->with('error', 'تم تسجيل الدخول من جهاز آخر. تم إنهاء جلستك الحالية للحفاظ على الأمان.');
            }
        }

        return $next($request);
    }
}