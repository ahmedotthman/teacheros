<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function handleCallback(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string',
            'uid' => 'required|string'
        ]);

        // Find or Create User
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(Str::random(24)), // Random password
                'role' => 'student', // Default role
                'is_active' => true,
                'email_verified_at' => now(),
                // You can add 'avatar' column to user table if needed
                // 'avatar' => $request->avatar 
            ]);
        }

        // Log the user in
        Auth::login($user, true); // Remember me

        return response()->json(['status' => 'success']);
    }
}