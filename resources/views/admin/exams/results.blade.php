@extends('layouts.admin')
@section('title', 'النتائج')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
<style>
    :root { --deep-space: #0f172a; }
    .page-wrapper {
        height: 100%; background: var(--deep-space); color: white; padding: 2rem; overflow-y: auto; font-family: 'Cairo', sans-serif;
    }
    .stat-box {
        background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 1rem; padding: 1.5rem; text-align: center;
    }
    .font-mono-tech { font-family: 'Orbitron', monospace; }
</style>

<div class="page-wrapper custom-scrollbar">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white mb-1">نتائج: {{ $exam->title }}</h1>
            <p class="text-slate-400 text-xs font-bold">تحليل أداء الطلاب</p>
        </div>
        <a href="{{ route('admin.exams.edit', $exam) }}" class="bg-slate-800 text-slate-300 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-700 hover:text-white transition">العودة</a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">المحاولات</p>
            <h3 class="text-3xl font-black text-white font-mono-tech mt-1">{{ $stats['total_attempts'] }}</h3>
        </div>
        <div class="stat-box relative overflow-hidden">
            <div class="absolute inset-0 bg-emerald-500/10"></div>
            <p class="text-[10px] text-emerald-400 uppercase font-bold tracking-wider relative z-10">نسبة النجاح</p>
            <h3 class="text-3xl font-black text-white font-mono-tech mt-1 relative z-10">
                {{ $stats['total_attempts'] > 0 ? round(($stats['passed'] / $stats['total_attempts']) * 100) : 0 }}%
            </h3>
        </div>
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">متوسط الدرجات</p>
            <h3 class="text-3xl font-black text-indigo-400 font-mono-tech mt-1">{{ round($stats['avg_score'], 1) }}</h3>
        </div>
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">أعلى درجة</p>
            <h3 class="text-3xl font-black text-amber-400 font-mono-tech mt-1">{{ $stats['highest_score'] ?? 0 }}</h3>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-slate-800/50 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
        <table class="w-full text-right text-sm">
            <thead class="bg-slate-900 text-slate-400 font-bold text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4">الطالب</th>
                    <th class="p-4">التاريخ</th>
                    <th class="p-4">الدرجة</th>
                    <th class="p-4">النسبة</th>
                    <th class="p-4">الحالة</th>
                    <th class="p-4"></th> {{-- Actions Column --}}
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-slate-300">
                @forelse($attempts as $attempt)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="p-4">
                        <div class="font-bold text-white">{{ $attempt->user->name }}</div>
                        <div class="text-[10px] text-slate-500">{{ $attempt->user->email }}</div>
                    </td>
                    <td class="p-4 text-xs font-mono text-slate-500">
                        @if($attempt->submitted_at)
                            {{ $attempt->submitted_at->format('Y-m-d H:i') }}
                        @else
                            <span class="text-amber-500 animate-pulse">جاري الحل...</span>
                        @endif
                    </td>
                    <td class="p-4 font-bold font-mono">{{ $attempt->score }}</td>
                    <td class="p-4">
                        @php 
                            $total = $exam->questions->sum('pivot.mark');
                            $percent = $total > 0 ? ($attempt->score / $total) * 100 : 0;
                        @endphp
                        <div class="w-24 bg-slate-700 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $attempt->status == 'passed' ? 'bg-emerald-500' : 'bg-red-500' }}" style="width: {{ $percent }}%"></div>
                        </div>
                    </td>
                    <td class="p-4">
                        @if($attempt->status == 'passed')
                            <span class="text-[10px] bg-emerald-500/10 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/20 font-bold">ناجح</span>
                        @else
                            <span class="text-[10px] bg-red-500/10 text-red-400 px-2 py-0.5 rounded border border-red-500/20 font-bold">راسب</span>
                        @endif
                    </td>
                    <td class="p-4 text-left">
                        <a href="{{ route('admin.exams.attempt', ['exam' => $exam->id, 'attempt' => $attempt->id]) }}" 
                           class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded text-[10px] font-bold transition">
                            <i class="fa-solid fa-eye"></i> التفاصيل
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">لا توجد محاولات بعد</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection