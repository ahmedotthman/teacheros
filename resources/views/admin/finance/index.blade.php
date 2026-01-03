@extends('layouts.admin')
@section('title', 'الخزينة المركزية')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

<style>
    :root {
        --deep-space: #0f172a;
        --glass-bg: rgba(30, 41, 59, 0.6);
        --glass-border: rgba(255, 255, 255, 0.08);
    }

    .finance-wrapper {
        min-height: 100vh;
        background-color: var(--deep-space);
        background-image: 
            radial-gradient(circle at 100% 0%, rgba(234, 179, 8, 0.05) 0%, transparent 40%),
            radial-gradient(circle at 0% 100%, rgba(16, 185, 129, 0.05) 0%, transparent 40%);
        font-family: 'Cairo', sans-serif;
        color: white;
        padding-bottom: 4rem;
    }

    /* --- VAULT CARD --- */
    .vault-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: inset 0 0 50px rgba(0,0,0,0.5);
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .vault-lock {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, #fbbf24, #d97706);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #451a03;
        box-shadow: 0 0 20px rgba(251, 191, 36, 0.4);
        position: absolute; top: 1.5rem; left: 1.5rem;
    }

    /* --- GLASS FORM --- */
    .glass-form {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 1.5rem;
    }

    .input-dark {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        width: 100%;
        transition: all 0.2s;
    }
    .input-dark:focus {
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .btn-action {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        font-weight: bold;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }
</style>

<div class="finance-wrapper" dir="rtl">
    
    <!-- Header -->
    <div class="pt-8 px-6 lg:px-10 mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-white mb-2 leading-tight">
                الإدارة المالية
            </h1>
            <p class="text-slate-400 font-medium text-sm">إدارة الأكواد والرصيد</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- LEFT: Total Vault (Summary) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Vault Card -->
            <div class="vault-card">
                <div class="vault-lock"><i class="fa-solid fa-vault"></i></div>
                
                <div class="mt-12 text-center">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">إجمالي الإيرادات</p>
                    <h2 class="text-4xl font-black text-white font-mono tracking-tight">
                        {{ number_format($totalRevenue ?? 0) }} <span class="text-lg text-emerald-500">EGP</span>
                    </h2>
                </div>

                <div class="mt-8 border-t border-white/5 pt-4 grid grid-cols-2 gap-4 text-center">
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase">هذا الشهر</p>
                        <p class="text-lg font-bold text-emerald-400">+{{ number_format($monthlyRevenue ?? 0) }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase">عدد العمليات</p>
                        <p class="text-lg font-bold text-blue-400">{{ $transactionCount ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Panel -->
            <div class="glass-form">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-ticket text-amber-400"></i> إنشاء كوبون خصم
                </h3>
                
                <form action="{{ route('admin.finance.coupon.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-xs font-bold text-slate-400 mb-1 block">كود الكوبون</label>
                        <input type="text" name="code" class="input-dark font-mono uppercase" placeholder="EXAMPLE2024" required>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-400 mb-1 block">نسبة الخصم %</label>
                            <input type="number" name="discount" class="input-dark text-center" placeholder="100" min="1" max="100" required>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-400 mb-1 block">عدد الاستخدامات</label>
                            <input type="number" name="limit" class="input-dark text-center" placeholder="1" min="1" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-action w-full flex justify-center items-center gap-2">
                        <span>إنشاء الكوبون</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </form>
            </div>

        </div>

        <!-- RIGHT: Transactions Table -->
        <div class="lg:col-span-2">
            <div class="glass-form h-full flex flex-col p-0 overflow-hidden">
                <div class="p-6 border-b border-white/5 bg-white/5 flex justify-between items-center">
                    <h3 class="font-bold text-white">سجل العمليات المالية</h3>
                    <div class="flex gap-2">
                        <button class="bg-slate-800 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-700">تصدير CSV</button>
                    </div>
                </div>

                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-right">
                        <thead class="text-xs font-bold text-slate-500 bg-black/20 uppercase border-b border-white/5">
                            <tr>
                                <th class="px-6 py-4">الطالب</th>
                                <th class="px-6 py-4">النوع</th>
                                <th class="px-6 py-4">المبلغ</th>
                                <th class="px-6 py-4">الحالة</th>
                                <th class="px-6 py-4">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-slate-300">
                            @forelse($transactions ?? [] as $txn)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="px-6 py-4 font-bold text-white">{{ $txn->user->name ?? 'Unknown' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5">
                                            @if($txn->type == 'deposit')
                                                <i class="fa-solid fa-arrow-down text-emerald-500"></i> إيداع
                                            @else
                                                <i class="fa-solid fa-cart-shopping text-blue-500"></i> شراء
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-mono font-bold {{ $txn->type == 'deposit' ? 'text-emerald-400' : 'text-slate-400' }}">
                                        {{ $txn->type == 'deposit' ? '+' : '-' }}{{ number_format($txn->amount) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($txn->status == 'paid')
                                            <span class="bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded text-[10px] font-bold border border-emerald-500/20">مكتمل</span>
                                        @else
                                            <span class="bg-amber-500/10 text-amber-400 px-2 py-1 rounded text-[10px] font-bold border border-amber-500/20">معلق</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs font-mono text-slate-500">{{ $txn->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                        <i class="fa-solid fa-receipt text-3xl mb-2 opacity-50"></i>
                                        <p>لا توجد عمليات مسجلة</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if(isset($transactions) && method_exists($transactions, 'links'))
                    <div class="p-4 border-t border-white/5">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection