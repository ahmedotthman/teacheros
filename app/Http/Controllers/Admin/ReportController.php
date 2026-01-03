<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Handle the generation of specific report types.
     */
    public function generate(Request $request)
    {
        $type = $request->query('type'); // sales, completion, security

        if ($type === 'sales') {
            return $this->salesReport();
        }

        if ($type === 'completion') {
            return $this->completionReport();
        }

        if ($type === 'security') {
            return $this->suspiciousActivityReport();
        }

        return back()->with('error', 'Unknown report type');
    }

    private function salesReport()
    {
        // In production, use Laravel Excel to download .csv
        $data = Transaction::where('status', 'paid')
            ->select('id', 'amount', 'created_at', 'payment_method')
            ->get();
            
        // Mocking a download response
        return response()->json(['message' => 'Sales CSV generated', 'rows' => count($data)]);
    }

    private function completionReport()
    {
        // Logic: Find students with < 100% progress but enrolled > 3 months ago
        $stagnant = Enrollment::with(['user', 'course'])
            ->where('progress', '<', 100)
            ->where('created_at', '<', now()->subMonths(3))
            ->get();

        return view('admin.reports.completion', compact('stagnant'));
    }

    private function suspiciousActivityReport()
    {
        // Logic: Find users who logged in from > 3 different IPs in 24 hours
        // Requires an AuthenticationLog model
        $suspiciousUsers = DB::table('authentication_logs')
            ->select('user_id', DB::raw('COUNT(DISTINCT ip_address) as ip_count'))
            ->where('login_at', '>', now()->subDay())
            ->groupBy('user_id')
            ->having('ip_count', '>', 3)
            ->get()
            ->pluck('user_id');

        $users = User::whereIn('id', $suspiciousUsers)->get();

        return view('admin.reports.security', compact('users'));
    }
}