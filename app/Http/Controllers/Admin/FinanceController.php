<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function index()
    {
        // Financial Overview
        $totalRevenue = Transaction::where('status', 'paid')->sum('amount');
        $thisMonthRevenue = Transaction::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('amount');

        $transactions = Transaction::with('user')
            ->latest()
            ->paginate(15);
            
        $coupons = Coupon::latest()->get();

        return view('admin.finance.index', compact('totalRevenue', 'thisMonthRevenue', 'transactions', 'coupons'));
    }

    /**
     * Generate Coupons logic (from the "Generate Codes" button in HTML).
     */
    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:coupons,code|alpha_dash|uppercase',
            'discount_percentage' => 'required|integer|min:1|max:100',
            'usage_limit' => 'required|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        Coupon::create($validated);

        return back()->with('success', 'Coupon created successfully.');
    }

    /**
     * Auto-generate bulk codes.
     */
    public function bulkGenerate(Request $request)
    {
        $request->validate(['amount' => 'required|integer|min:1|max:50']);

        for ($i = 0; $i < $request->amount; $i++) {
            Coupon::create([
                'code' => 'NEWTON-' . strtoupper(Str::random(6)),
                'discount_percentage' => 20, // Default for bulk
                'usage_limit' => 1,
                'status' => 'active'
            ]);
        }

        return back()->with('success', "{$request->amount} coupons generated.");
    }
}