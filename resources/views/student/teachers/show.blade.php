@extends('layouts.admin')

@section('title', $teacher->name)

@section('content')

<!-- FONTS & ICONS -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    /* --- CORE SPACE THEME --- */
    :root {
        --space-dark: #0f172a;
        --path-color: #334155;
    }

    .game-wrapper {
        font-family: 'Cairo', sans-serif;
        min-height: 100vh;
        background-color: var(--space-dark);
        background-image: 
            radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 25%),
            radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.1) 0%, transparent 25%);
        background-attachment: fixed;
        color: white;
        position: relative;
        overflow-x: hidden;
    }
    
    html[dir="ltr"] .game-wrapper {
        font-family: 'Segoe UI', 'Cairo', sans-serif;
    }

    /* SVG Path Container */
    .path-canvas {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 0;
        pointer-events: none;
    }
    
    /* CRITICAL FIX: Flip SVG horizontally in LTR mode so the zig-zag matches the CSS transforms */
    html[dir="ltr"] .path-canvas {
        transform: scaleX(-1);
    }

    /* --- PROFILE HEADER STYLES --- */
    .glass-header {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        position: relative;
        z-index: 50;
    }

    .avatar-glow {
        box-shadow: 0 0 40px rgba(16, 185, 129, 0.3);
    }

    /* --- 3D BUTTON NODES --- */
    .level-node {
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        position: relative; z-index: 20;
        cursor: pointer;
        transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s;
        box-shadow: 0 8px 0 rgba(0,0,0,0.2), 0 15px 20px rgba(0,0,0,0.3);
        border: 4px solid transparent;
    }

    /* Inner Highlight */
    .level-node::before {
        content: '';
        position: absolute;
        top: 4px; left: 10px; right: 10px; height: 35px;
        border-radius: 40px 40px 20px 20px;
        background: linear-gradient(to bottom, rgba(255,255,255,0.35), transparent);
        pointer-events: none;
    }

    /* EXAM NODE VARIANT */
    .level-node.node-exam {
        width: 90px; height: 90px;
        border-radius: 35%;
    }
    .level-node.node-exam::before {
        border-radius: 20px 20px 10px 10px;
    }

    /* PDF NODE VARIANT */
    .level-node.node-pdf {
        width: 85px; height: 85px;
        border-radius: 1.5rem; 
    }
    .level-node.node-pdf::before {
        border-radius: 12px 12px 5px 5px;
    }

    /* PRESS EFFECT */
    .level-node:active {
        transform: translateY(8px);
        box-shadow: 0 0 0 rgba(0,0,0,0.2), inset 0 4px 10px rgba(0,0,0,0.2);
    }

    /* --- NODE STATUS COLORS --- */
    .status-locked {
        background-color: #334155;
        box-shadow: 0 8px 0 #1e293b, 0 15px 20px rgba(0,0,0,0.3);
        color: #64748b;
        border-color: #475569;
    }
    
    .status-active {
        background: radial-gradient(circle at 50% 30%, #818cf8, #6366f1);
        box-shadow: 0 8px 0 #4338ca, 0 0 35px rgba(99, 102, 241, 0.6);
        color: white;
        animation: float-hover 3s ease-in-out infinite;
    }
    
    .status-active.node-exam {
        background: radial-gradient(circle at 50% 30%, #f43f5e, #be123c);
        box-shadow: 0 8px 0 #9f1239, 0 0 35px rgba(244, 63, 94, 0.6);
    }

    .status-active.node-pdf {
        background: radial-gradient(circle at 50% 30%, #ef4444, #b91c1c);
        box-shadow: 0 8px 0 #991b1b, 0 0 35px rgba(239, 68, 68, 0.6);
    }

    .status-completed {
        background: radial-gradient(circle at 50% 30%, #fbbf24, #d97706);
        box-shadow: 0 8px 0 #b45309, 0 10px 15px rgba(0,0,0,0.3);
        color: #fffbeb;
    }

    /* --- CHECKPOINT/COURSE HEADER --- */
    .course-checkpoint {
        position: relative;
        z-index: 10;
        margin: 4rem auto 2rem;
        width: 100%;
        max-width: 500px;
        display: flex;
        flex-direction: column;
        align-items: center;
        filter: drop-shadow(0 20px 25px rgba(0,0,0,0.5));
        transition: transform 0.2s;
    }
    .checkpoint-thumb {
        width: 100%;
        height: 160px;
        border-radius: 20px 20px 0 0;
        overflow: hidden;
        position: relative;
        border: 2px solid #475569;
        border-bottom: none;
        background: #0f172a;
    }
    .checkpoint-thumb.unlocked { border-color: #818cf8; }
    .checkpoint-banner {
        background: #1e293b;
        border: 2px solid #475569;
        border-top: none;
        border-radius: 0 0 20px 20px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        box-shadow: 0 10px 0 #0f172a;
    }
    .checkpoint-banner.unlocked {
        background: #4f46e5;
        border-color: #818cf8;
        box-shadow: 0 10px 0 #312e81;
    }

    /* --- POPOVER --- */
    .lesson-popover {
        position: absolute;
        z-index: 100;
        background: white;
        color: #0f172a;
        width: 220px;
        padding: 1rem;
        border-radius: 1.5rem;
        box-shadow: 0 20px 40px -5px rgba(0,0,0,0.4);
        border: 4px solid #e2e8f0;
        text-align: center;
        top: 50%; 
        transform: translateY(-50%);
    }
    
    /* Popover Arrows (CSS Flipping based on dir) */
    html[dir="rtl"] .popover-pos-left { right: 100%; margin-right: 1.25rem; left: auto; }
    html[dir="rtl"] .popover-pos-left::after { content: ''; position: absolute; top: 50%; right: -12px; margin-top: -8px; width: 16px; height: 16px; background: white; transform: rotate(45deg); border-right: 4px solid #e2e8f0; border-top: 4px solid #e2e8f0; }
    html[dir="ltr"] .popover-pos-left { left: 100%; margin-left: 1.25rem; right: auto; }
    html[dir="ltr"] .popover-pos-left::after { content: ''; position: absolute; top: 50%; left: -12px; margin-top: -8px; width: 16px; height: 16px; background: white; transform: rotate(45deg); border-left: 4px solid #e2e8f0; border-bottom: 4px solid #e2e8f0; }

    html[dir="rtl"] .popover-pos-right { left: 100%; margin-left: 1.25rem; right: auto; }
    html[dir="rtl"] .popover-pos-right::after { content: ''; position: absolute; top: 50%; left: -12px; margin-top: -8px; width: 16px; height: 16px; background: white; transform: rotate(45deg); border-left: 4px solid #e2e8f0; border-bottom: 4px solid #e2e8f0; }
    html[dir="ltr"] .popover-pos-right { right: 100%; margin-right: 1.25rem; left: auto; }
    html[dir="ltr"] .popover-pos-right::after { content: ''; position: absolute; top: 50%; right: -12px; margin-top: -8px; width: 16px; height: 16px; background: white; transform: rotate(45deg); border-right: 4px solid #e2e8f0; border-top: 4px solid #e2e8f0; }

    @keyframes float-hover {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
</style>

<div class="game-wrapper" :dir="dir" x-data="{ 
    unlockModal: false, 
    selectedCourse: null, 
    activeLessonId: null, 
    couponCode: '',
    
    // Injected Locale Data
    locale: '{{ app()->getLocale() }}',
    dir: '{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}',

    // Translation Data
    translations: {
        teacher_title: { ar: 'المعلم', en: 'Teacher' },
        courses: { ar: 'الدورات', en: 'Courses' },
        students: { ar: 'الطلاب', en: 'Students' },
        followers: { ar: 'المتابعين', en: 'Followers' },
        unfollow: { ar: 'إلغاء المتابعة', en: 'Unfollow' },
        follow: { ar: 'متابعة المعلم', en: 'Follow' },
        learning_map: { ar: 'خريطة التعلم', en: 'Learning Map' },
        edu_path: { ar: 'مسارك التعليمي', en: 'Your Educational Path' },
        stages: { ar: 'مراحل', en: 'Stages' },
        locked: { ar: 'مغلق', en: 'Locked' },
        unlock_course: { ar: 'فتح الكورس', en: 'Unlock Course' },
        lesson: { ar: 'درس', en: 'Lesson' },
        review: { ar: 'مراجعة', en: 'Review' },
        start: { ar: 'ابدأ', en: 'Start' },
        journey_end: { ar: 'نهاية الرحلة الحالية', en: 'End of Current Journey' },
        unlock_title: { ar: 'فتح الكورس', en: 'Unlock Course' },
        unlock_msg: { ar: 'هل أنت متأكد من رغبتك في فتح هذا الكورس؟ سيتم خصم المبلغ من محفظتك.', en: 'Are you sure you want to unlock this course? The amount will be deducted from your wallet.' },
        coupon_label: { ar: 'كود الخصم (اختياري)', en: 'Coupon Code (Optional)' },
        coupon_placeholder: { ar: 'أدخل الكود هنا', en: 'Enter code here' },
        price: { ar: 'السعر', en: 'Price' },
        balance: { ar: 'رصيدك', en: 'Your Balance' },
        cancel: { ar: 'إلغاء', en: 'Cancel' },
        confirm_buy: { ar: 'تأكيد وشراء', en: 'Confirm & Buy' },
        your_stage: { ar: 'مرحلتك الدراسية:', en: 'Your Stage:' },
        // Empty States
        no_stage_title: { ar: 'لم يتم تعيين مرحلة دراسية', en: 'No Educational Stage Assigned' },
        no_stage_desc: { ar: 'يجب تعيينك لمرحلة دراسية محددة (مثل الصف الأول الثانوي) لتتمكن من رؤية دورات هذا المعلم. يرجى التواصل مع الإدارة.', en: 'You must be assigned to a specific educational stage (e.g., Grade 10) to view this teacher\'s courses. Please contact support.' },
        no_courses_title: { ar: 'لا توجد دورات متاحة', en: 'No Courses Available' },
        no_courses_desc: { ar: 'لم يقم المعلم بنشر أي دورات لمرحلتك الدراسية بعد.', en: 'The teacher has not published any courses for your stage yet.' },
    },
    
    // Translation Function
    t(key) { 
        return this.translations[key][this.locale] || this.translations[key]['ar']; 
    }
}" @click="activeLessonId = null">
    
    <!-- Background Stars -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        @for($i = 0; $i < 60; $i++)
            <div class="star" style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; width: {{ rand(2, 4) }}px; height: {{ rand(2, 4) }}px; --duration: {{ rand(3, 7) }}s; position: absolute; background: white; border-radius: 50%; opacity: 0.3; animation: twinkle var(--duration) ease-in-out infinite;"></div>
        @endfor
    </div>

    <!-- === PROFILE HEADER === -->
    <div class="glass-header pt-12 pb-8 px-4 md:px-8">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-8">
            
            <!-- Avatar -->
            <div class="relative group">
                <div class="absolute inset-0 bg-emerald-500 blur-xl rounded-full opacity-30 group-hover:opacity-50 transition-opacity duration-500"></div>
                <div class="w-32 h-32 rounded-3xl border-4 border-slate-700 bg-slate-800 shadow-2xl overflow-hidden relative z-10 avatar-glow transition-transform duration-300 group-hover:scale-105">
                    @if($teacher->avatar)
                        <img src="{{ asset($teacher->avatar) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl font-black text-slate-500 bg-slate-900">
                            {{ substr($teacher->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="absolute -bottom-3 -right-3 z-20">
                    <i class="fa-solid fa-certificate text-2xl text-yellow-400 drop-shadow-lg"></i>
                </div>
            </div>

            <!-- Teacher Info -->
            <div class="flex-1 text-center" :class="dir === 'rtl' ? 'md:text-right' : 'md:text-left'">
                <h1 class="text-4xl font-black text-white mb-2 tracking-tight">{{ $teacher->name }}</h1>
                <p class="text-indigo-200/80 text-sm max-w-2xl leading-relaxed mb-6">
                    {{ $teacher->bio ?? '...' }}
                </p>

                <!-- Stats Badges -->
                <div class="flex flex-wrap justify-center gap-4 mb-6" :class="dir === 'rtl' ? 'md:justify-start' : 'md:justify-start'">
                    <div class="bg-slate-800/50 border border-slate-700/50 px-4 py-2 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center"><i class="fa-solid fa-layer-group"></i></div>
                        <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <div class="text-xs text-slate-400 font-bold uppercase" x-text="t('courses')"></div>
                            <div class="text-white font-black">{{ $teacher->taught_courses_count }}</div>
                        </div>
                    </div>
                    <div class="bg-slate-800/50 border border-slate-700/50 px-4 py-2 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center"><i class="fa-solid fa-users"></i></div>
                        <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <div class="text-xs text-slate-400 font-bold uppercase" x-text="t('students')"></div>
                            <div class="text-white font-black">{{ $totalStudents }}</div>
                        </div>
                    </div>
                    <div class="bg-slate-800/50 border border-slate-700/50 px-4 py-2 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center"><i class="fa-solid fa-heart"></i></div>
                        <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <div class="text-xs text-slate-400 font-bold uppercase" x-text="t('followers')"></div>
                            <div class="text-white font-black">{{ $teacher->followers_count }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Follow Action -->
            <div class="min-w-[160px]">
                @if(Auth::check() && Auth::id() !== $teacher->id)
                    <form action="{{ route('teacher.follow', $teacher->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-4 rounded-2xl font-bold transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105 active:scale-95 {{ $isFollowing ? 'bg-slate-800 text-slate-300 hover:bg-red-500/20 hover:text-red-400 hover:border-red-500/50 border border-slate-700' : 'bg-emerald-500 text-white hover:bg-emerald-400 shadow-emerald-500/30' }}">
                            @if($isFollowing)
                                <i class="fa-solid fa-user-minus"></i> <span x-text="t('unfollow')"></span>
                            @else
                                <i class="fa-solid fa-user-plus"></i> <span x-text="t('follow')"></span>
                            @endif
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- === THE JOURNEY MAP === -->
    <div class="relative z-10 max-w-4xl mx-auto px-4 py-12">
        
        <!-- Stage Info Banner -->
        @if(auth()->check() && auth()->user()->stage)
            <div class="text-center mb-8">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold text-sm">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span x-text="t('your_stage')"></span> {{ auth()->user()->stage->name }}
                </span>
            </div>
        @endif

        @php
            $user = auth()->user();

            // --- FIX: Filter courses to only show ones matching the student's stage ---
            // If the user is a student with a valid stage_id, we filter the $courses collection
            // to REMOVE any course that does not belong to this stage.
            if ($user && $user->stage_id) {
                $courses = $courses->filter(function ($course) use ($user) {
                    return $course->stage_id == $user->stage_id;
                });
            }
            // -------------------------------------------------------------------------

            // We consider it "No Stage" if user is logged in AND doesn't have a stage_id
            // If user is NOT logged in (guest), hasNoStage is false, so they see public courses if any.
            $hasNoStage = $user && !$user->stage_id;
            
            // Only show courses if list is not empty AND user is not in "No Stage" state
            $shouldShowCourses = $courses->isNotEmpty() && !$hasNoStage;
        @endphp

        @if($shouldShowCourses)
            <div class="text-center mb-16">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-300 text-xs font-bold uppercase tracking-widest mb-3" x-text="t('learning_map')"></span>
                <h2 class="text-3xl font-black text-white" x-text="t('edu_path')"></h2>
            </div>

            <div class="relative max-w-md mx-auto min-h-[500px]">
                
                <!-- Connecting Lines SVG -->
                <svg id="path-svg" class="path-canvas" overflow="visible">
                    <path id="connector-path" d="" fill="none" stroke="#334155" stroke-width="14" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                @foreach($courses as $cIndex => $course)
                    @php
                        $isEnrolled = $course->is_enrolled ?? false; 
                        $isLockedCourse = !$isEnrolled;
                    @endphp

                    <!-- COURSE CHECKPOINT (Card) -->
                    <div class="course-checkpoint node-item" 
                         @if(!$isLockedCourse)
                         onclick="window.location='{{ route('student.learn', $course->id) }}'"
                         @endif
                         @click.stop>
                        
                        <!-- Thumbnail -->
                        <div class="checkpoint-thumb {{ !$isLockedCourse ? 'unlocked' : '' }}">
                            @if($course->thumbnail)
                                <img src="{{ asset($course->thumbnail) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] via-transparent to-transparent opacity-80"></div>
                            @else
                                <div class="w-full h-full bg-slate-800 flex items-center justify-center relative overflow-hidden">
                                    <i class="fa-solid fa-planet-ringed text-6xl text-slate-700 opacity-50 transform rotate-12 scale-150"></i>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] via-transparent to-transparent opacity-50"></div>
                                </div>
                            @endif
                            
                            @if($isLockedCourse)
                                 <div class="absolute top-3 bg-slate-900/80 backdrop-blur px-2 py-1 rounded-lg text-[10px] font-bold text-slate-400 border border-slate-700" :class="dir === 'rtl' ? 'left-3' : 'right-3'">
                                     <i class="fa-solid fa-lock"></i> <span x-text="t('locked')"></span>
                                 </div>
                            @endif
                        </div>

                        <!-- Banner -->
                        <div class="checkpoint-banner {{ !$isLockedCourse ? 'unlocked' : '' }}">
                            <div class="flex items-center gap-4">
                                <div class="flex flex-col" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                                    <h2 class="text-xl font-black text-white leading-none mb-1">{{ $course->title }}</h2>
                                    <span class="text-[10px] font-bold text-white/60 uppercase">{{ $course->chapters_count ?? 0 }} <span x-text="t('stages')"></span></span>
                                </div>
                            </div>

                            @if($isLockedCourse)
                                <button @click="unlockModal = true; selectedCourse = {{ json_encode($course) }}" 
                                        class="bg-slate-700 hover:bg-slate-600 text-slate-200 px-4 py-2 rounded-xl transition shadow-md text-xs font-bold border border-slate-600" x-text="t('unlock_course')">
                                </button>
                            @else
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center animate-pulse">
                                    <i class="fa-solid fa-check text-white"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if(!$isLockedCourse && ($course->relationLoaded('chapters') || $course->chapters->isNotEmpty()))
                        @foreach($course->chapters as $chIndex => $chapter)
                            <!-- Chapter Separator -->
                            <div class="flex justify-center mt-12 mb-6">
                                <span class="text-xs font-black text-slate-300 bg-slate-800/80 backdrop-blur px-4 py-1.5 rounded-full border border-slate-600 shadow-lg z-20">
                                    {{ $chapter->title }}
                                </span>
                            </div>

                            <div class="flex flex-col gap-6 relative z-20 pb-4">
                                @foreach($chapter->lessons as $lIndex => $lesson)
                                    @php
                                        $isLocked = $lesson->is_locked ?? false;
                                        $isCompleted = !$isLocked && method_exists($lesson, 'isCompletedByUser') ? $lesson->isCompletedByUser(auth()->id()) : false;
                                        $status = $isLocked ? 'locked' : ($isCompleted ? 'completed' : 'active');
                                        
                                        $isExam = $lesson->type === 'exam';
                                        $isPdf = $lesson->type === 'pdf';
                                        
                                        // ZigZag Path Logic
                                        $cycle = $lIndex % 4;
                                        $rtlOffset = match($cycle) { 1 => '-translate-x-16', 3 => 'translate-x-16', default => 'translate-x-0' };
                                        $ltrOffset = match($cycle) { 1 => 'translate-x-16', 3 => '-translate-x-16', default => 'translate-x-0' };
                                        $popoverSide = ($cycle == 1 || ($cycle != 3 && $lIndex % 2 == 0)) ? 'popover-pos-right' : 'popover-pos-left';
                                    @endphp

                                    <div class="flex justify-center transform transition-transform duration-500"
                                         :class="dir === 'ltr' ? '{{ $ltrOffset }}' : '{{ $rtlOffset }}'">
                                        <div class="relative group">
                                            
                                            <!-- Node Button -->
                                            <div class="level-node node-item status-{{ $status }} {{ $isExam ? 'node-exam' : ($isPdf ? 'node-pdf' : '') }}" 
                                                 data-index="{{ $cIndex }}-{{ $lIndex }}"
                                                 @click.stop="activeLessonId = (activeLessonId === {{ $lesson->id }} ? null : {{ $lesson->id }})">
                                                
                                                <i class="fa-solid {{ match($lesson->type) { 'exam' => 'fa-skull', 'quiz' => 'fa-star', 'video' => 'fa-play', 'pdf' => 'fa-file-pdf', default => 'fa-bolt' } }} {{ $lesson->type === 'exam' ? 'text-3xl' : 'text-2xl' }} drop-shadow-sm {{ $isLocked ? 'opacity-40' : '' }}"></i>
                                                
                                                @if($isCompleted) <div class="absolute -top-1 -right-1 text-yellow-300 text-[10px] animate-pulse"><i class="fa-solid fa-star"></i></div> @endif
                                            </div>

                                            <!-- Popover -->
                                            <div x-show="activeLessonId === {{ $lesson->id }}" @click.stop x-transition class="lesson-popover {{ $popoverSide }}">
                                                <h4 class="font-black text-lg text-slate-800 leading-tight mb-1">{{ $lesson->title }}</h4>
                                                <p class="text-xs text-slate-400 font-bold uppercase mb-4" x-text="t('lesson')"></p>
                                                
                                                @if($isLocked)
                                                    <button class="w-full bg-slate-100 text-slate-400 py-2 rounded-xl font-bold text-sm cursor-not-allowed"><i class="fa-solid fa-lock mr-1"></i> <span x-text="t('locked')"></span></button>
                                                @else
                                                    <a href="{{ route('student.lesson.show', ['course' => $course->id, 'lesson' => $lesson->id]) }}" 
                                                       class="block w-full bg-indigo-600 hover:bg-indigo-500 text-white py-2 rounded-xl font-bold text-sm shadow-[0_4px_0_#3730a3] active:translate-y-1 active:shadow-none transition-all">
                                                        {{ $isCompleted ? 'مراجعة' : 'ابدأ' }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                    
                    <div class="h-16"></div>
                @endforeach
                
                <div class="flex justify-center mt-8 pb-32 text-center">
                     <div class="opacity-30 flex flex-col items-center gap-2">
                         <i class="fa-solid fa-flag-checkered text-5xl text-slate-500"></i>
                         <span class="text-xs font-bold text-slate-500 uppercase tracking-widest" x-text="t('journey_end')"></span>
                     </div>
                </div>
            </div>

        @else
            <!-- EMPTY STATE: NO COURSES OR NO STAGE -->
            <div class="flex flex-col items-center justify-center py-20 text-center animate-fade-in-up">
                
                @if(auth()->check() && !auth()->user()->stage_id)
                    <!-- Case 1: Student has NO stage assigned -->
                    <div class="bg-slate-800/50 border border-slate-700 p-8 rounded-3xl max-w-lg relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 to-orange-500"></div>
                        <div class="w-20 h-20 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-amber-500 text-4xl">
                            <i class="fa-solid fa-user-lock"></i>
                        </div>
                        <h2 class="text-2xl font-black text-white mb-2" x-text="t('no_stage_title')"></h2>
                        <p class="text-slate-400 leading-relaxed" x-text="t('no_stage_desc')"></p>
                    </div>

                @else
                    <!-- Case 2: Student has a stage, but no courses match -->
                    <div class="bg-slate-800/50 border border-slate-700 p-8 rounded-3xl max-w-lg">
                        <div class="w-20 h-20 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-indigo-500 text-4xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h2 class="text-2xl font-black text-white mb-2" x-text="t('no_courses_title')"></h2>
                        <p class="text-slate-400 leading-relaxed" x-text="t('no_courses_desc')"></p>
                    </div>
                @endif
                
            </div>
        @endif

    </div>

    @auth
    <!-- Unlock Modal -->
    <template x-if="unlockModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm transition-opacity" @click="unlockModal = false"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl overflow-hidden relative z-10 shadow-2xl animate-[float_0.3s_ease-out]">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl"><i class="fa-solid fa-unlock-keyhole"></i></div>
                    <h3 class="text-xl font-black text-slate-800 mb-2" x-text="t('unlock_title')"></h3>
                    <p class="text-sm text-slate-500 mb-6" x-text="t('unlock_msg')"></p>
                    
                    <form :action="'/student/courses/' + selectedCourse?.id + '/enroll'" method="POST">
                        @csrf
                        
                        <div class="mb-4" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <label class="text-[10px] font-bold text-slate-400 block mb-1" x-text="t('coupon_label')"></label>
                            <input type="text" name="coupon_code" x-model="couponCode" 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-indigo-500 placeholder-slate-400 font-mono text-center uppercase" 
                                   :placeholder="t('coupon_placeholder')">
                        </div>

                        <div class="flex items-center justify-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100 mb-6">
                            <div class="text-center">
                                <div class="text-xs text-slate-400 font-bold" x-text="t('price')"></div>
                                <div class="font-black text-lg text-slate-800" x-text="selectedCourse?.price + ' EGP'"></div>
                            </div>
                            <i class="fa-solid text-slate-300" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                            <div class="text-center">
                                <div class="text-xs text-slate-400 font-bold" x-text="t('balance')"></div>
                                <div class="font-black text-lg text-emerald-600">{{ Auth::user()->wallet_balance }}</div>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" @click="unlockModal = false" class="flex-1 py-3 rounded-xl font-bold text-sm text-slate-500 hover:bg-slate-50" x-text="t('cancel')"></button>
                            <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 shadow-lg shadow-indigo-200" x-text="t('confirm_buy')"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
    @endauth
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const svg = document.getElementById('path-svg');
        const path = document.getElementById('connector-path');
        
        function drawPath() {
            const nodes = document.querySelectorAll('.node-item');
            if (!svg || !path || nodes.length < 2) return;

            const svgRect = svg.getBoundingClientRect();
            let d = '';

            nodes.forEach((node, index) => {
                const rect = node.getBoundingClientRect();
                const x = rect.left + rect.width / 2 - svgRect.left;
                const y = rect.top + rect.height / 2 - svgRect.top;

                if (index === 0) {
                    d += `M ${x} ${y}`;
                } else {
                    const prevRect = nodes[index - 1].getBoundingClientRect();
                    const prevX = prevRect.left + prevRect.width / 2 - svgRect.left;
                    const prevY = prevRect.top + prevRect.height / 2 - svgRect.top;
                    
                    const cp1x = prevX;
                    const cp1y = prevY + (y - prevY) / 2;
                    const cp2x = x;
                    const cp2y = prevY + (y - prevY) / 2;

                    d += ` C ${cp1x} ${cp1y}, ${cp2x} ${cp2y}, ${x} ${y}`;
                }
            });

            path.setAttribute('d', d);
        }

        setTimeout(drawPath, 200);
        window.addEventListener('resize', drawPath);
        const observer = new ResizeObserver(drawPath);
        observer.observe(document.body);
    });
</script>
@endsection