<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentStatsController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'student');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
        }

        // Order by trophies by default for "Leaderboard" feel
        $students = $query->orderByDesc('trophies')->paginate(20);

        return view('admin.students.stats', compact('students'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'trophies' => 'required|integer|min:0',
            'streak' => 'required|integer|min:0',
            'wallet_balance' => 'required|numeric|min:0',
        ]);

        $student->update([
            'trophies' => $validated['trophies'],
            'streak' => $validated['streak'],
            'wallet_balance' => $validated['wallet_balance'],
        ]);

        return back()->with('success', "Stats updated for {$student->name}");
    }
}