@extends('layouts.admin')
{{-- Using your layout, but we override background styles below for the 'Space' mode --}}

@section('title', 'رحلة المعلم: ' . $teacher->name)

@section('content')

<!-- FONTS & ICONS -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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

    /* SVG Path Container */
    .path-canvas {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 0;
        pointer-events: none;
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

    /* EXAM NODE */
    .level-node.node-exam {
        width: 90px; height: 90px;
        border-radius: 35%;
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
    .level-node.node-exam::before {
        border-radius: 20px 20px 10px 10px;
    }

    /* PRESS EFFECT */
    .level-node:active {
        transform: translateY(8px);
        box-shadow: 0 0 0 rgba(0,0,0,0.2), inset 0 4px 10px rgba(0,0,0,0.2);
    }

    /* --- NODE VARIANTS --- */
    .status-locked {
        background-color: #334155;
        box-shadow: 0 8px 0 #1e293b, 0 15px 20px rgba(0,0,0,0.3);
        color: #64748b;
        border-color: #475569;
    }
    .status-locked:active { box-shadow: 0 0 0 #1e293b; }

    .status-active {
        background: radial-gradient(circle at 50% 30%, #818cf8, #6366f1);
        box-shadow: 0 8px 0 #4338ca, 0 0 35px rgba(99, 102, 241, 0.6);
        color: white;
        animation: float-hover 3s ease-in-out infinite;
    }
    .status-active:active { box-shadow: 0 0 0 #4338ca; animation: none; }

    .status-completed {
        background: radial-gradient(circle at 50% 30%, #fbbf24, #d97706);
        box-shadow: 0 8px 0 #b45309, 0 10px 15px rgba(0,0,0,0.3);
        color: #fffbeb;
    }
    .status-completed:active { box-shadow: 0 0 0 #b45309; }

    .status-active.node-exam {
        background: radial-gradient(circle at 50% 30%, #f43f5e, #be123c);
        box-shadow: 0 8px 0 #9f1239, 0 0 35px rgba(244, 63, 94, 0.6);
    }
    .status-active.node-exam:active { box-shadow: 0 0 0 #9f1239; }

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
        /* Shadow for the whole card */
        filter: drop-shadow(0 20px 25px rgba(0,0,0,0.5));
        transition: transform 0.2s;
    }
    
    .course-checkpoint:active {
        transform: scale(0.98);
    }

    /* Top Thumbnail Image */
    .checkpoint-thumb {
        width: 100%;
        height: 160px; /* ~1.5x height of a standard 80px banner area */
        border-radius: 20px 20px 0 0;
        overflow: hidden;
        position: relative;
        border: 2px solid #475569;
        border-bottom: none;
        background: #0f172a;
    }
    .checkpoint-thumb.unlocked {
        border-color: #818cf8;
    }

    /* Bottom Info Banner */
    .checkpoint-banner {
        background: #1e293b;
        border: 2px solid #475569;
        border-top: none; /* Connect to image */
        border-radius: 0 0 20px 20px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        box-shadow: 0 10px 0 #0f172a; /* Thick bottom 3D edge */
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

    .popover-pos-left { right: 100%; margin-right: 1.25rem; left: auto; }
    .popover-pos-left::after {
        content: ''; position: absolute; top: 50%; right: -12px; margin-top: -8px;
        width: 16px; height: 16px; background: white; transform: rotate(45deg);
        border-right: 4px solid #e2e8f0; border-top: 4px solid #e2e8f0;
    }

    .popover-pos-right { left: 100%; margin-left: 1.25rem; right: auto; }
    .popover-pos-right::after {
        content: ''; position: absolute; top: 50%; left: -12px; margin-top: -8px;
        width: 16px; height: 16px; background: white; transform: rotate(45deg);
        border-left: 4px solid #e2e8f0; border-bottom: 4px solid #e2e8f0;
    }

    @keyframes float-hover {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
</style>

<div class="game-wrapper" dir="rtl" x-data="{ unlockModal: false, selectedCourse: null, activeLessonId: null }" @click="activeLessonId = null">
    
    <!-- Background Stars -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        @for($i = 0; $i < 60; $i++)
            <div class="star" style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; width: {{ rand(2, 4) }}px; height: {{ rand(2, 4) }}px; --duration: {{ rand(3, 7) }}s; position: absolute; background: white; border-radius: 50%; opacity: 0.3; animation: twinkle var(--duration) ease-in-out infinite;"></div>
        @endfor
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 py-8">

        <!-- HEADER: Teacher Info -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-black text-white flex items-center gap-3">
                <a href="{{ route('student.teachers.show', $teacher->id) }}" class="text-indigo-400 hover:text-white transition"><i class="fa-solid fa-arrow-right"></i></a>
                رحلة التعلم مع {{ $teacher->name }}
            </h1>
        </div>

        <!-- The Path -->
        <div class="relative max-w-md mx-auto min-h-[500px]">
            
            <svg id="path-svg" class="path-canvas" overflow="visible">
                <path id="connector-path" d="" fill="none" stroke="#334155" stroke-width="14" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

            @php
                $allCourses = $courses; // Logic handled in controller
            @endphp

            @foreach($allCourses as $cIndex => $course)
                @php
                    $isEnrolled = $course->is_enrolled ?? false; 
                    $isLockedCourse = !$isEnrolled;
                @endphp

                <!-- === COURSE CARD (THUMBNAIL + HEADER) === -->
                <div class="course-checkpoint" @click.stop>
                    
                    <!-- 1. The Thumbnail (Top Attached) -->
                    <div class="checkpoint-thumb {{ !$isLockedCourse ? 'unlocked' : '' }}">
                        @if($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" class="w-full h-full object-cover">
                            <!-- Gradient Fade at bottom to blend with banner -->
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] via-transparent to-transparent opacity-80"></div>
                        @else
                            <!-- Placeholder -->
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center relative overflow-hidden">
                                <i class="fa-solid fa-planet-ringed text-6xl text-slate-700 opacity-50 transform rotate-12 scale-150"></i>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] via-transparent to-transparent opacity-50"></div>
                            </div>
                        @endif
                        
                        <!-- Status Badge Overlay -->
                        @if($isLockedCourse)
                             <div class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur px-2 py-1 rounded-lg text-[10px] font-bold text-slate-400 border border-slate-700">
                                 <i class="fa-solid fa-lock"></i> مغلق
                             </div>
                        @endif
                    </div>

                    <!-- 2. The Banner (Bottom Attached) -->
                    <div class="checkpoint-banner {{ !$isLockedCourse ? 'unlocked' : '' }}">
                        <div class="flex items-center gap-4">
                            <div class="flex flex-col text-right">
                                <h2 class="text-xl font-black text-white leading-none mb-1">{{ $course->title }}</h2>
                                <span class="text-[10px] font-bold text-white/60 uppercase">{{ $course->chapters_count ?? 0 }} مراحل</span>
                            </div>
                        </div>

                        @if($isLockedCourse)
                            <button @click="unlockModal = true; selectedCourse = {{ json_encode($course) }}" 
                                    class="bg-slate-700 hover:bg-slate-600 text-slate-200 px-4 py-2 rounded-xl transition shadow-md text-xs font-bold">
                                فتح
                            </button>
                        @else
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-check text-white"></i>
                            </div>
                        @endif
                    </div>
                </div>

                @guest
        <!-- Guest Welcome Hero -->
        <div class="mb-12 text-center bg-gradient-to-r from-indigo-900/50 to-purple-900/50 rounded-3xl p-10 border border-indigo-500/30 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-black text-white mb-4">أهلاً بك في أكاديمية MindSparks 🚀</h1>
                <p class="text-slate-300 text-lg max-w-2xl mx-auto mb-6">اكتشف عالماً من المعرفة الفيزيائية بأسلوب تفاعلي وممتع. تصفح الكورسات وابدأ رحلتك التعليمية اليوم.</p>
                <button @click="$dispatch('open-auth-modal')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/30 transition-all transform hover:-translate-y-1">
                    انضم إلينا الآن
                </button>
            </div>
        </div>
    @endguest


                <!-- LESSONS -->
                @if(!$isLockedCourse && ($course->relationLoaded('chapters') || $course->chapters->isNotEmpty()))
                    @foreach($course->chapters as $chIndex => $chapter)
                        
                        <!-- CHAPTER HEADER -->
                        <div class="flex justify-center mt-12 mb-6">
                            <span class="text-xs font-black text-slate-300 bg-slate-800/80 backdrop-blur px-4 py-1.5 rounded-full border border-slate-600 shadow-lg">
                                {{ $chapter->title }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-6 relative z-20 pb-4">
                            @foreach($chapter->lessons as $lIndex => $lesson)
                                @php
                                    $isLocked = $lesson->is_locked ?? false;
                                    $isCompleted = !$isLocked && method_exists($lesson, 'isCompletedByUser') ? $lesson->isCompletedByUser(auth()->id()) : false;
                                    $isActive = !$isLocked && !$isCompleted;
                                    $status = $isLocked ? 'locked' : ($isCompleted ? 'completed' : 'active');
                                    $isExam = $lesson->type === 'exam';
                                    
                                    $cycle = $lIndex % 4;
                                    $offsetClass = match($cycle) {
                                        1 => '-translate-x-16', 
                                        3 => 'translate-x-16', 
                                        default => 'translate-x-0'
                                    };
                                    
                                    $popoverClass = '';
                                    if ($cycle == 1) { $popoverClass = 'popover-pos-right'; } 
                                    elseif ($cycle == 3) { $popoverClass = 'popover-pos-left'; } 
                                    else { $popoverClass = ($lIndex % 2 == 0) ? 'popover-pos-right' : 'popover-pos-left'; }

                                    $icon = match($lesson->type) {
                                        'exam' => 'fa-skull',
                                        'quiz' => 'fa-star', 
                                        'video' => 'fa-play',
                                        'pdf' => 'fa-scroll',
                                        default => 'fa-bolt'
                                    };
                                @endphp

                                <div class="flex justify-center transform {{ $offsetClass }} transition-transform duration-500">
                                    <div class="relative group">
                                        
                                        <!-- TRIGGER: 3D BUTTON -->
                                        <div class="level-node node-item status-{{ $status }} {{ $isExam ? 'node-exam' : '' }}" 
                                            data-index="{{ $cIndex }}-{{ $lIndex }}"
                                            @click.stop="activeLessonId = (activeLessonId === {{ $lesson->id }} ? null : {{ $lesson->id }})">
                                            
                                            <i class="fa-solid {{ $icon }} {{ $isExam ? 'text-3xl' : 'text-2xl' }} drop-shadow-sm {{ $isLocked ? 'opacity-40' : '' }}"></i>
                                            
                                            @if($isCompleted)
                                                <div class="absolute -top-1 -right-1 text-yellow-300 text-[10px] animate-pulse">
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- POPOVER BOX -->
                                        <div x-show="activeLessonId === {{ $lesson->id }}"
                                            @click.stop
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 scale-90 translate-y-2"
                                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 scale-90 translate-y-2"
                                            class="lesson-popover {{ $popoverClass }}">
                                            
                                            <h4 class="font-black text-lg text-slate-800 leading-tight mb-1">{{ $lesson->title }}</h4>
                                            <p class="text-xs text-slate-400 font-bold uppercase mb-4">{{ $lesson->type ?? 'درس' }}</p>

                                            @if($isLocked)
                                                <button class="w-full bg-slate-100 text-slate-400 py-2 rounded-xl font-bold text-sm cursor-not-allowed">
                                                    <i class="fa-solid fa-lock mr-1"></i> مغلق
                                                </button>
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
                
                <div class="h-12"></div>
            @endforeach
            
            <div class="flex justify-center mt-8 pb-32 text-center">
                 <div class="opacity-30">
                     <i class="fa-solid fa-flag-checkered text-5xl text-slate-500 mb-2"></i>
                 </div>
            </div>
        </div>
    </div>

    @auth
    <template x-if="unlockModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm transition-opacity" @click="unlockModal = false"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl overflow-hidden relative z-10 shadow-2xl animate-[float_0.3s_ease-out]">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fa-solid fa-unlock-keyhole"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-2">تأكيد عملية الفتح</h3>
                    <p class="text-sm text-slate-500 mb-6">هل أنت متأكد من رغبتك في فتح هذا الكورس؟ سيتم خصم المبلغ من محفظتك.</p>
                    
                    <div class="flex items-center justify-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100 mb-6">
                        <div class="text-center">
                            <div class="text-[10px] text-slate-400 font-bold">السعر</div>
                            <div class="font-black text-lg text-slate-800" x-text="selectedCourse?.price + ' EGP'"></div>
                        </div>
                        <i class="fa-solid fa-arrow-left text-slate-300"></i>
                        <div class="text-center">
                            <div class="text-[10px] text-slate-400 font-bold">رصيدك</div>
                            <div class="font-black text-lg text-emerald-600">{{ Auth::user()->wallet_balance }}</div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button @click="unlockModal = false" class="flex-1 py-3 rounded-xl font-bold text-sm text-slate-500 hover:bg-slate-50">إلغاء</button>
                        <form :action="'/student/courses/' + selectedCourse?.id + '/enroll'" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 shadow-lg shadow-indigo-200">
                                تأكيد وشراء
                            </button>
                        </form>
                    </div>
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