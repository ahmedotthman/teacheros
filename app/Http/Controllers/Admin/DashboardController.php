<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show the main admin dashboard with aggregated stats.
     */
    public function index()
    {
        // 1. KPI Stats
        
        // Live Users: Users active (updated) in the last 30 minutes
        // This relies on the 'updated_at' timestamp being touched during activity
        $liveUsers = User::where('updated_at', '>=', now()->subMinutes(30))->count();
        
        // Fallback for dev/demo if count is low
        if ($liveUsers == 0 && app()->environment('local')) {
            $liveUsers = rand(3, 10); 
        }

        $stats = [
            'live_users' => $liveUsers,
            'total_students' => User::where('role', 'student')->count(),
            // Revenue: Sum of all 'purchase' transactions that are 'paid'
            'total_revenue' => Transaction::where('type', 'purchase')->where('status', 'paid')->sum('amount'),
            // Pending: Exam attempts waiting for grading (if any)
            'pending_assignments' => ExamAttempt::where('status', 'pending')->count(),
        ];

        // 2. Revenue Chart Data (Last 7 Days)
        $chartData = $this->getRevenueChartData();

        // 3. Activity Feed (Synthesized from multiple sources)
        $activities = $this->getRecentActivities();

        return view('admin.dashboard', compact('stats', 'chartData', 'activities'));
    }

    /**
     * Aggregate daily revenue for the chart.
     */
    private function getRevenueChartData()
    {
        $days = collect(range(6, 0))->map(function ($i) {
            return Carbon::today()->subDays($i);
        });

        $data = Transaction::where('type', 'purchase')
            ->where('status', 'paid')
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        return [
            // Returns Arabic day names (e.g., "الأحد", "الإثنين")
            'labels' => $days->map(fn($d) => $d->locale('ar')->dayName)->toArray(),
            'data' => $days->map(fn($d) => $data[$d->format('Y-m-d')] ?? 0)->toArray(),
        ];
    }

    /**
     * Synthesize an activity feed from real Users, Transactions, and Courses.
     */
    private function getRecentActivities()
    {
        // 1. Recent Student Registrations
        $students = User::where('role', 'student')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($user) {
                return [
                    'user' => $user->name,
                    'avatar' => $user->avatar ? asset($user->avatar) : null,
                    'action' => 'انضم إلى المنصة كطالب جديد',
                    'created_at' => $user->created_at,
                    'sort_date' => $user->created_at
                ];
            });

        // 2. Recent Paid Orders
        $orders = Transaction::where('type', 'purchase')
            ->where('status', 'paid')
            ->with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($t) {
                return [
                    'user' => $t->user->name ?? 'مستخدم',
                    'avatar' => $t->user && $t->user->avatar ? asset($t->user->avatar) : null,
                    'action' => 'قام بشراء دورة بقيمة ' . number_format($t->amount) . ' ج.م',
                    'created_at' => $t->created_at,
                    'sort_date' => $t->created_at
                ];
            });

        // 3. Recent Published Courses
        $courses = Course::with('teacher')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($c) {
                return [
                    'user' => $c->teacher->name ?? 'معلم',
                    'avatar' => $c->teacher && $c->teacher->avatar ? asset($c->teacher->avatar) : null,
                    'action' => 'نشر كورس جديد: ' . $c->title,
                    'created_at' => $c->created_at,
                    'sort_date' => $c->created_at
                ];
            });

        // Merge, Sort by Date, and Format Time
        return $students->merge($orders)->merge($courses)
            ->sortByDesc('sort_date')
            ->take(10)
            ->map(function($item) {
                $item['time'] = $item['created_at']->locale('ar')->diffForHumans();
                return $item;
            });
    }
}