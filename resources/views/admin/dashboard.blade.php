@extends('layouts.admin')
@section('title', 'مركز القيادة')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

<style>
    /* --- THEME --- */
    :root {
        --deep-space: #0f172a;
        --glass-bg: rgba(30, 41, 59, 0.6);
        --glass-border: rgba(255, 255, 255, 0.08);
        --neon-blue: #3b82f6;
        --neon-green: #10b981;
    }

    .dashboard-wrapper {
        min-height: 100vh;
        background-color: var(--deep-space);
        background-image: 
            radial-gradient(circle at 0% 0%, rgba(59, 130, 246, 0.1) 0%, transparent 40%),
            radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.1) 0%, transparent 40%);
        font-family: 'Cairo', sans-serif;
        color: white;
        padding-bottom: 4rem;
    }

    /* --- STAT CARDS --- */
    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .stat-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3);
        border-color: rgba(255,255,255,0.15);
    }

    .stat-icon {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.2);
    }

    /* --- GLASS PANELS --- */
    .glass-panel {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* --- ACTIVITY FEED --- */
    .activity-item {
        padding: 1rem;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-item:hover { background: rgba(255,255,255,0.05); }

    .font-tech { font-family: 'Orbitron', sans-serif; letter-spacing: 1px; }
</style>

<div class="dashboard-wrapper" dir="rtl">
    
    <!-- Hero Section -->
    <div class="pt-8 px-6 lg:px-10 mb-8">
        <h1 class="text-3xl font-black text-white mb-2 leading-tight">
            لوحة التحكم <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">المركزية</span>
        </h1>
        <p class="text-slate-400 font-medium text-sm">نظرة عامة على أداء الأكاديمية</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        
        <!-- 1. KPI STATS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Live Users -->
            <div class="stat-card group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl translate-x-1/3 -translate-y-1/3 group-hover:bg-emerald-500/20 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">المتواجدون الآن</p>
                        <h3 class="text-3xl font-black text-white font-tech">{{ $stats['live_users'] }}</h3>
                    </div>
                    <div class="stat-icon bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-signal"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] text-emerald-400 font-bold">نشط حالياً</span>
                </div>
            </div>

            <!-- Total Students -->
            <div class="stat-card group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl translate-x-1/3 -translate-y-1/3 group-hover:bg-blue-500/20 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">إجمالي الطلاب</p>
                        <h3 class="text-3xl font-black text-white font-tech">{{ number_format($stats['total_students']) }}</h3>
                    </div>
                    <div class="stat-icon bg-blue-500/10 text-blue-400 border border-blue-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="mt-4 w-full bg-slate-700/30 h-1 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500 w-3/4"></div>
                </div>
            </div>

            <!-- Pending Assignments -->
            <div class="stat-card group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full blur-2xl translate-x-1/3 -translate-y-1/3 group-hover:bg-amber-500/20 transition-colors"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">المهام المعلقة</p>
                        <h3 class="text-3xl font-black text-white font-tech">{{ $stats['pending_assignments'] }}</h3>
                    </div>
                    <div class="stat-icon bg-amber-500/10 text-amber-400 border border-amber-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>
                <div class="mt-4 text-[10px] text-amber-400 font-bold">
                    {{ $stats['pending_assignments'] > 0 ? 'تحتاج إلى مراجعة' : 'لا توجد مهام' }}
                </div>
            </div>

            <!-- Revenue -->
            <div class="stat-card group bg-gradient-to-br from-slate-800 to-slate-900 border-slate-700/50">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">الإيرادات الكلية</p>
                        <h3 class="text-3xl font-black text-white font-tech tracking-tight">
                            {{ number_format($stats['total_revenue']) }} <span class="text-sm text-emerald-500">EGP</span>
                        </h3>
                    </div>
                    <div class="stat-icon bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 group-hover:scale-110 transition-transform shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- 2. CHARTS & FEED -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Revenue Chart -->
            <div class="lg:col-span-2 glass-panel p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-white text-lg flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-blue-400"></i> تحليل النمو المالي
                    </h3>
                    <span class="text-xs text-slate-400 font-bold bg-slate-800 px-3 py-1 rounded-full border border-slate-700">آخر 7 أيام</span>
                </div>
                <div class="h-64 w-full relative">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="glass-panel flex flex-col h-full max-h-[400px] lg:max-h-full">
                <div class="p-5 border-b border-white/5 bg-white/5 backdrop-blur-md flex justify-between items-center shrink-0">
                    <h3 class="font-bold text-white text-md">سجل النظام</h3>
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                </div>
                
                <div class="flex-1 overflow-y-auto custom-scrollbar p-2">
                    @forelse($activities as $activity)
                        <div class="activity-item rounded-xl group">
                            <!-- Avatar -->
                            <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center shrink-0 border border-slate-600 group-hover:border-blue-500/50 transition-colors overflow-hidden">
                                @if($activity['avatar'])
                                    <img src="{{ $activity['avatar'] }}" class="w-full h-full object-cover">
                                @else
                                    <span class="font-bold text-slate-300 text-xs">{{ substr($activity['user'], 0, 1) }}</span>
                                @endif
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-slate-200 truncate">
                                    <span class="font-bold text-blue-400 hover:underline cursor-pointer">{{ $activity['user'] }}</span>
                                    <span class="text-slate-400 text-xs">{{ $activity['action'] }}</span>
                                </p>
                                <p class="text-[10px] text-slate-500 mt-0.5 font-mono">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-500 text-sm">
                            لا توجد نشاطات حديثة
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>

<!-- Chart Config -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // Blue start
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');   // Transparent end

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'الإيرادات',
                    data: @json($chartData['data']),
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#1e293b',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                        titleFont: { family: 'Cairo' },
                        bodyFont: { family: 'Cairo' }
                    }
                }, 
                scales: { 
                    y: { 
                        display: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#64748b', font: { family: 'Orbitron', size: 10 } }
                    }, 
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { family: 'Cairo', size: 11 } }
                    } 
                } 
            }
        });
    });
</script>
@endsection