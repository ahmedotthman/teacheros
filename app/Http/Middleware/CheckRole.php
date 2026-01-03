<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            $userRole = $request->user()->role;

            // Redirect logic based on current user role
            if ($userRole === 'student') {
                return redirect()->route('student.dashboard');
            }
            
            if ($userRole === 'teacher') {
                return redirect()->route('teacher.dashboard');
            }

            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}