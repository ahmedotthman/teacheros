<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderboardController extends Controller
{
    public function index()
    {
        $currentUser = Auth::user();

        // 1. Get Top 50 Students
        // We order by Trophies DESC, then by ID ASC as a tie-breaker.
        // This ensures the order is always stable and unique.
        $leaders = User::where('role', 'student')
            ->orderByDesc('trophies')
            ->orderBy('id', 'asc') 
            ->take(50)
            ->get();

        // 2. Calculate My Exact Rank
        // We count how many people are strictly BETTER than me.
        // Better means: More trophies OR (Same trophies AND lower ID)
        $higherRankedCount = User::where('role', 'student')
            ->where(function ($query) use ($currentUser) {
                $query->where('trophies', '>', $currentUser->trophies)
                      ->orWhere(function ($q) use ($currentUser) {
                          $q->where('trophies', $currentUser->trophies)
                            ->where('id', '<', $currentUser->id);
                      });
            })
            ->count();

        $myRank = $higherRankedCount + 1;

        return view('student.leaderboard', compact('leaders', 'currentUser', 'myRank'));
    }
}