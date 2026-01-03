@extends('layouts.admin')
@section('title', 'Exam Results | النتائج')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

<style>
    :root { --deep-space: #0f172a; }
    .page-wrapper {
        height: 100%; background: var(--deep-space); color: white; padding: 2rem; overflow-y: auto;
    }
    .stat-box {
        background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 1rem; padding: 1.5rem; text-align: center;
    }
    .font-mono-tech { font-family: 'Orbitron', monospace; }
    [lang="ar"] { font-family: 'Cairo', sans-serif; }
    [lang="en"] { font-family: 'Fredoka', sans-serif; }
</style>

<div class="page-wrapper custom-scrollbar" x-data="{
    get locale() { return localStorage.getItem('app_locale') || 'ar'; },
    get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
    t(key) {
        const dict = {
            results: { ar: 'نتائج', en: 'Results' },
            perf_analysis: { ar: 'تحليل أداء الطلاب', en: 'Students Performance Analysis' },
            back: { ar: 'العودة', en: 'Back' },
            attempts: { ar: 'المحاولات', en: 'Attempts' },
            pass_rate: { ar: 'نسبة النجاح', en: 'Pass Rate' },
            avg_score: { ar: 'متوسط الدرجات', en: 'Average Score' },
            highest_score: { ar: 'أعلى درجة', en: 'Highest Score' },
            student: { ar: 'الطالب', en: 'Student' },
            date: { ar: 'التاريخ', en: 'Date' },
            score: { ar: 'الدرجة', en: 'Score' },
            ratio: { ar: 'النسبة', en: 'Ratio' },
            status: { ar: 'الحالة', en: 'Status' },
            solving: { ar: 'جاري الحل...', en: 'Solving...' },
            passed: { ar: 'ناجح', en: 'Passed' },
            failed: { ar: 'راسب', en: 'Failed' },
            details: { ar: 'التفاصيل', en: 'Details' },
            redo: { ar: 'السماح بالإعادة', en: 'Allow Retake' },
            redo_confirm: { ar: 'هل أنت متأكد؟ سيتمكن الطالب من دخول الامتحان مجدداً مع الاحتفاظ بهذه النتيجة.', en: 'Are you sure? The student will be allowed to retake, while keeping this result.' },
            no_attempts: { ar: 'لا توجد محاولات بعد', en: 'No attempts yet' },
            retake_enabled: { ar: 'مسموح بالإعادة', en: 'Retake Enabled' },
        };
        return dict[key][this.locale] || dict[key]['ar'];
    }
}" :dir="dir" :lang="locale">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white mb-1"><span x-text="t('results')"></span>: {{ $exam->title }}</h1>
            <p class="text-slate-400 text-xs font-bold" x-text="t('perf_analysis')"></p>
        </div>
        <a href="{{ route('teacher.exams.edit', $exam) }}" class="bg-slate-800 text-slate-300 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-700 hover:text-white transition" x-text="t('back')"></a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider" x-text="t('attempts')"></p>
            <h3 class="text-3xl font-black text-white font-mono-tech mt-1">{{ $stats['total_attempts'] }}</h3>
        </div>
        <div class="stat-box relative overflow-hidden">
            <div class="absolute inset-0 bg-emerald-500/10"></div>
            <p class="text-[10px] text-emerald-400 uppercase font-bold tracking-wider relative z-10" x-text="t('pass_rate')"></p>
            <h3 class="text-3xl font-black text-white font-mono-tech mt-1 relative z-10">
                {{ $stats['total_attempts'] > 0 ? round(($stats['passed'] / $stats['total_attempts']) * 100) : 0 }}%
            </h3>
        </div>
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider" x-text="t('avg_score')"></p>
            <h3 class="text-3xl font-black text-indigo-400 font-mono-tech mt-1">{{ round($stats['avg_score'], 1) }}</h3>
        </div>
        <div class="stat-box">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider" x-text="t('highest_score')"></p>
            <h3 class="text-3xl font-black text-amber-400 font-mono-tech mt-1">{{ $stats['highest_score'] ?? 0 }}</h3>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-slate-800/50 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
        <table class="w-full text-sm" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
            <thead class="bg-slate-900 text-slate-400 font-bold text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4" x-text="t('student')"></th>
                    <th class="p-4" x-text="t('date')"></th>
                    <th class="p-4" x-text="t('score')"></th>
                    <th class="p-4" x-text="t('ratio')"></th>
                    <th class="p-4" x-text="t('status')"></th>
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
                            <span class="text-amber-500 animate-pulse" x-text="t('solving')"></span>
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
                            <span class="text-[10px] bg-emerald-500/10 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/20 font-bold" x-text="t('passed')"></span>
                        @else
                            <span class="text-[10px] bg-red-500/10 text-red-400 px-2 py-0.5 rounded border border-red-500/20 font-bold" x-text="t('failed')"></span>
                        @endif
                    </td>
                    <td class="p-4" :class="dir === 'rtl' ? 'text-left' : 'text-right'">
                        <div class="flex items-center justify-end gap-2">
                            {{-- Details Button --}}
                            <a href="{{ route('teacher.exams.attempt', ['exam' => $exam->id, 'attempt' => $attempt->id]) }}" 
                               class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded text-[10px] font-bold transition flex items-center gap-1">
                                <i class="fa-solid fa-eye"></i> <span x-text="t('details')"></span>
                            </a>

                            {{-- Redo/Retake Button (Now uses POST and preserves history) --}}
                            @if(!$attempt->allow_retake)
                                <form action="{{ route('teacher.exams.retake', ['exam' => $exam->id, 'attempt' => $attempt->id]) }}" method="POST" @submit="if(!confirm(t('redo_confirm'))) event.preventDefault()">
                                    @csrf
                                    <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-3 py-1.5 rounded text-[10px] font-bold transition flex items-center gap-1" title="Allow Retake">
                                        <i class="fa-solid fa-rotate-right"></i> <span x-text="t('redo')"></span>
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-check-double"></i> <span x-text="t('retake_enabled')"></span>
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500" x-text="t('no_attempts')"></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection