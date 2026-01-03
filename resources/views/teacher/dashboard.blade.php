@extends('layouts.admin') 
{{-- Assuming you share the admin layout, or create a layouts.teacher --}}

@section('title', 'Teacher Dashboard | لوحة تحكم المعلم')

@section('content')
<div class="p-8 font-sans" x-data="teacherDashboard" :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <!-- Welcome Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white"><span x-text="t('welcome')"></span> {{ Auth::user()->name }} 👋</h1>
            <p class="text-slate-400 text-sm mt-1" x-text="t('dashboard_desc')"></p>
        </div>
        <div class="bg-slate-800 border border-slate-700 px-4 py-2 rounded-xl flex items-center gap-3">
            <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                <div class="text-[10px] text-slate-500 font-bold uppercase" x-text="t('wallet_balance')"></div>
                <div class="text-emerald-400 font-mono font-bold text-lg">{{ number_format(Auth::user()->wallet_balance, 2) }} $</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-slate-800/50 border border-slate-700 p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute -top-6 w-24 h-24 bg-indigo-500/10 rounded-full group-hover:bg-indigo-500/20 transition-colors" :class="dir === 'rtl' ? '-left-6' : '-right-6'"></div>
            <div class="relative z-10">
                <div class="text-slate-400 text-xs font-bold mb-1" x-text="t('total_courses')"></div>
                <div class="text-3xl font-black text-white">{{ $stats['total_courses'] }}</div>
            </div>
            <a href="{{ route('teacher.courses') }}" class="absolute bottom-4 text-[10px] text-indigo-400 hover:text-indigo-300 flex items-center gap-1" :class="dir === 'rtl' ? 'left-4' : 'right-4'">
                <span x-text="t('manage_courses')"></span> <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
            </a>
        </div>

        <!-- Card 2 -->
        <div class="bg-slate-800/50 border border-slate-700 p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute -top-6 w-24 h-24 bg-emerald-500/10 rounded-full group-hover:bg-emerald-500/20 transition-colors" :class="dir === 'rtl' ? '-left-6' : '-right-6'"></div>
            <div class="relative z-10">
                <div class="text-slate-400 text-xs font-bold mb-1" x-text="t('total_students')"></div>
                <div class="text-3xl font-black text-white">{{ $stats['total_students'] }}</div>
            </div>
            <a href="{{ route('teacher.students') }}" class="absolute bottom-4 text-[10px] text-emerald-400 hover:text-emerald-300 flex items-center gap-1" :class="dir === 'rtl' ? 'left-4' : 'right-4'">
                <span x-text="t('view_students')"></span> <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
            </a>
        </div>

        <!-- Card 3 -->
        <div class="bg-slate-800/50 border border-slate-700 p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute -top-6 w-24 h-24 bg-amber-500/10 rounded-full group-hover:bg-amber-500/20 transition-colors" :class="dir === 'rtl' ? '-left-6' : '-right-6'"></div>
            <div class="relative z-10">
                <div class="text-slate-400 text-xs font-bold mb-1" x-text="t('followers')"></div>
                <div class="text-3xl font-black text-white">{{ $stats['followers'] }}</div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-slate-800/50 border border-slate-700 p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute -top-6 w-24 h-24 bg-rose-500/10 rounded-full group-hover:bg-rose-500/20 transition-colors" :class="dir === 'rtl' ? '-left-6' : '-right-6'"></div>
            <div class="relative z-10">
                <div class="text-slate-400 text-xs font-bold mb-1" x-text="t('total_earnings')"></div>
                <div class="text-3xl font-black text-white font-mono">{{ number_format($stats['total_earnings'], 0) }} $</div>
            </div>
        </div>
    </div>

    <!-- Recent Enrollments Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-700 flex justify-between items-center">
            <h3 class="font-bold text-white" x-text="t('recent_enrollments')"></h3>
        </div>
        <table class="w-full text-sm" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
            <thead class="bg-slate-900/50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4" x-text="t('student')"></th>
                    <th class="px-6 py-4" x-text="t('course')"></th>
                    <th class="px-6 py-4" x-text="t('join_date')"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @forelse($recentEnrollments as $enrollment)
                <tr class="hover:bg-slate-700/20 transition-colors text-slate-300">
                    <td class="px-6 py-4 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-700 overflow-hidden">
                             @if($enrollment->avatar)
                                <img src="{{ asset($enrollment->avatar) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">{{ substr($enrollment->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <span class="font-bold text-white">{{ $enrollment->name }}</span>
                    </td>
                    <td class="px-6 py-4">{{ $enrollment->course_title }}</td>
                    <td class="px-6 py-4 text-xs text-slate-500">{{ \Carbon\Carbon::parse($enrollment->created_at)->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-slate-500" x-text="t('no_enrollments')"></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('teacherDashboard', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    welcome: { ar: 'أهلاً بك، أستاذ', en: 'Welcome, Teacher' },
                    dashboard_desc: { ar: 'إليك ملخص أداء دوراتك وطلابك اليوم.', en: 'Here is a summary of your courses and students today.' },
                    wallet_balance: { ar: 'رصيد المحفظة', en: 'Wallet Balance' },
                    total_courses: { ar: 'عدد الدورات', en: 'Total Courses' },
                    manage_courses: { ar: 'إدارة الدورات', en: 'Manage Courses' },
                    total_students: { ar: 'إجمالي الطلاب', en: 'Total Students' },
                    view_students: { ar: 'عرض الطلاب', en: 'View Students' },
                    followers: { ar: 'المتابعين', en: 'Followers' },
                    total_earnings: { ar: 'إجمالي الأرباح', en: 'Total Earnings' },
                    recent_enrollments: { ar: 'آخر الاشتراكات', en: 'Recent Enrollments' },
                    student: { ar: 'الطالب', en: 'Student' },
                    course: { ar: 'الدورة', en: 'Course' },
                    join_date: { ar: 'تاريخ الاشتراك', en: 'Join Date' },
                    no_enrollments: { ar: 'لا توجد اشتراكات حديثة.', en: 'No recent enrollments.' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            }
        }));
    });
</script>
@endsection