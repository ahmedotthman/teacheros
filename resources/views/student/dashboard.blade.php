@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

<style>
    :root {
        --deep-space: #0f172a;
        --card-bg: rgba(30, 41, 59, 0.5);
    }

    .dashboard-wrapper {
        min-height: 100vh;
        background-color: var(--deep-space);
        padding-bottom: 4rem;
        color: white; 
    }
    
    /* --- STATS WIDGETS --- */
    .stat-widget {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 24px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, background-color 0.2s;
    }
    .stat-widget:hover { 
        transform: translateY(-2px); 
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(255,255,255,0.1);
    }

    /* --- COURSE CARD --- */
    .course-card {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        overflow: hidden;
        transition: background-color 0.2s, border-color 0.2s;
        display: flex;
        gap: 1.5rem;
        padding: 1rem;
        align-items: center;
        cursor: pointer;
    }
    .course-card:hover {
        background: rgba(30, 41, 59, 0.8);
        border-color: #6366f1;
    }

    .progress-track {
        background: rgba(255,255,255,0.1);
        height: 6px;
        border-radius: 99px;
        overflow: hidden;
    }
</style>

<div class="dashboard-wrapper" x-data="{
    t(key) {
        const dict = {
            welcome: { ar: 'أهلاً بك،', en: 'Welcome,' },
            ready_msg: { ar: 'جاهز للانطلاق في مهمة اليوم؟ 🚀', en: 'Ready for today\'s mission? 🚀' },
            streak: { ar: 'الاستمرارية', en: 'Streak' },
            day: { ar: 'يوم', en: 'Days' },
            trophies: { ar: 'الكؤوس', en: 'Trophies' },
            leaderboard: { ar: 'عرض لوحة الشرف', en: 'View Leaderboard' },
            balance: { ar: 'الرصيد', en: 'Balance' },
            charge: { ar: 'شحن الرصيد', en: 'Add Funds' },
            active_missions: { ar: 'مهامك النشطة', en: 'Active Missions' },
            ongoing: { ar: 'مستمر', en: 'Ongoing' },
            no_missions: { ar: 'لا توجد مهام نشطة', en: 'No Active Missions' },
            start_journey: { ar: 'ابدأ رحلتك التعليمية الآن واكتشف العوالم المتاحة', en: 'Start your learning journey now and explore available worlds' },
            explore_courses: { ar: 'استكشاف الكورسات', en: 'Explore Courses' }
        };
        const locale = localStorage.getItem('app_locale') || 'ar';
        return dict[key][locale] || dict[key]['ar'];
    }
}">
    
    <!-- Hero Section -->
    <div class="pt-10 px-6 lg:px-10 mb-10">
        <div class="flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-white mb-2 leading-tight">
                    <span x-text="t('welcome')"></span> <span class="text-emerald-400">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-slate-400 font-medium" x-text="t('ready_msg')"></p>
            </div>
            
            <!-- Date Badge -->
            <div class="hidden md:block bg-slate-800/50 border border-slate-700 px-4 py-2 rounded-xl text-center">
                <div class="text-xs text-slate-400 font-bold uppercase">{{ now()->format('M') }}</div>
                <div class="text-2xl font-black text-white font-mono leading-none">{{ now()->format('d') }}</div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        
        <!-- 1. STATS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            
            <!-- Streak -->
            <div class="stat-widget group">
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-orange-200 uppercase tracking-wider mb-1" x-text="t('streak')"></p>
                        <h3 class="text-4xl font-black text-white font-mono">{{ Auth::user()->streak }} <span class="text-lg text-slate-400 font-sans" x-text="t('day')"></span></h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center text-2xl">🔥</div>
                </div>
                <div class="mt-4 w-full bg-slate-800/50 h-1.5 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-orange-500 to-red-500 w-2/3"></div>
                </div>
            </div>

            <!-- Trophies -->
            <div class="stat-widget group cursor-pointer" onclick="window.location='{{ route('student.leaderboard') }}'">
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-yellow-200 uppercase tracking-wider mb-1" x-text="t('trophies')"></p>
                        <h3 class="text-4xl font-black text-white font-mono">{{ Auth::user()->trophies }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500/20 rounded-xl flex items-center justify-center text-2xl">🏆</div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-slate-400 group-hover:text-yellow-400 transition-colors">
                    <span x-text="t('leaderboard')"></span>
                    <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                </div>
            </div>

            <!-- Wallet -->
            <div class="stat-widget group cursor-pointer" onclick="window.location='{{ route('student.wallet') }}'">
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-emerald-200 uppercase tracking-wider mb-1" x-text="t('balance')"></p>
                        <h3 class="text-4xl font-black text-white font-mono">{{ number_format(Auth::user()->wallet_balance) }} <span class="text-lg text-slate-400 font-sans">EGP</span></h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500/20 rounded-xl flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-wallet text-emerald-400"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-slate-400 group-hover:text-emerald-400 transition-colors">
                    <span x-text="t('charge')"></span>
                    <i class="fa-solid fa-plus"></i>
                </div>
            </div>

        </div>

        <!-- 2. ACTIVE COURSES -->
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-6 bg-indigo-500 rounded-full"></span>
                <span x-text="t('active_missions')"></span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($enrolledCourses as $index => $course)
                <a href="{{ route('student.teachers.show', $course->teacher_id) }}" class="course-card group">
                    
                    <!-- Thumbnail -->
                    <div class="w-28 h-28 rounded-2xl overflow-hidden shrink-0 relative border border-white/10 group-hover:border-indigo-500/50 transition-colors">
                        @if($course->thumbnail)
                            <img src="{{ (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail)) }}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center" style="display: none;">
                                <i class="fa-solid fa-image text-3xl text-slate-600"></i>
                            </div>
                        @else
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                                <i class="fa-solid fa-planet-ringed text-4xl text-slate-600 group-hover:text-indigo-500 transition-colors"></i>
                            </div>
                        @endif
                        
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-[2px]">
                            <div class="w-10 h-10 rounded-full bg-white text-indigo-600 flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-play ml-1"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-lg text-white truncate pr-2 group-hover:text-indigo-400 transition-colors">{{ $course->title }}</h3>
                            <span class="bg-indigo-500/20 text-indigo-300 text-[10px] font-bold px-2 py-0.5 rounded border border-indigo-500/30" x-text="t('ongoing')"></span>
                        </div>
                        
                        <p class="text-xs text-slate-400 mb-4">{{ $course->teacher->name ?? 'SchoolButCool' }}</p>

                        <!-- Progress -->
                        <div class="flex items-center gap-3">
                            <div class="flex-1 progress-track">
                                <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full" style="width: {{ rand(15, 85) }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-white font-mono">{{ rand(15, 85) }}%</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-2 py-16 text-center border border-dashed border-slate-700 rounded-3xl">
                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">🚀</div>
                    <h3 class="text-xl font-bold text-white mb-2" x-text="t('no_missions')"></h3>
                    <p class="text-slate-400 text-sm mb-6" x-text="t('start_journey')"></p>
                    <a href="{{ route('student.browse') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-500/20" x-text="t('explore_courses')"></a>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection