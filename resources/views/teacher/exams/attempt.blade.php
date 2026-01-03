@extends('layouts.admin')
@section('title', 'Student Result: ' . $attempt->user->name)

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

<style>
    :root {
        --deep-space: #0f172a;
        --glass-bg: rgba(30, 41, 59, 0.7);
        --glass-border: rgba(255, 255, 255, 0.08);
    }
    .page-wrapper {
        height: 100%;
        background-color: var(--deep-space);
        background-image: radial-gradient(circle at 50% 0%, rgba(16, 185, 129, 0.05) 0%, transparent 40%);
        color: white;
        padding: 2rem;
        overflow-y: auto;
    }
    .result-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 1.5rem;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .question-card {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.2s;
    }
    .question-card.correct { border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.05); }
    .question-card.incorrect { border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.05); }
    
    .font-tech { font-family: 'Orbitron', sans-serif; letter-spacing: 1px; }
    [lang="ar"] { font-family: 'Cairo', sans-serif; }
    [lang="en"] { font-family: 'Fredoka', sans-serif; }
</style>

<div class="page-wrapper custom-scrollbar" x-data="{
    get locale() { return localStorage.getItem('app_locale') || 'ar'; },
    get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
    t(key) {
        const dict = {
            results: { ar: 'النتائج', en: 'Results' },
            attempt_details: { ar: 'تفاصيل المحاولة', en: 'Attempt Details' },
            back_to_list: { ar: 'العودة للقائمة', en: 'Back to List' },
            student: { ar: 'الطالب', en: 'Student' },
            final_score: { ar: 'الدرجة النهائية', en: 'Final Score' },
            out_of: { ar: 'من أصل', en: 'Out of' },
            status: { ar: 'الحالة', en: 'Status' },
            passed: { ar: 'ناجح', en: 'Passed' },
            failed: { ar: 'راسب', en: 'Failed' },
            timing: { ar: 'التوقيت', en: 'Timing' },
            started: { ar: 'البدء:', en: 'Started:' },
            submitted: { ar: 'التسليم:', en: 'Submitted:' },
            review_details: { ar: 'مراجعة الإجابات التفصيلية', en: 'Detailed Answer Review' },
            grade: { ar: 'درجة', en: 'Grade' },
            correct_answer: { ar: 'الإجابة الصحيحة', en: 'Correct Answer' },
            true: { ar: 'صح (True)', en: 'True' },
            false: { ar: 'خطأ (False)', en: 'False' },
            retake_allowed: { ar: 'تم السماح بالإعادة', en: 'Retake Allowed' },
            attempt_info: { ar: 'معلومات المحاولة', en: 'Attempt Info' },
            of: { ar: 'من', en: 'of' },
            attempts: { ar: 'محاولات', en: 'Attempts' },
            student_retook: { ar: 'الطالب قام بإعادة الامتحان', en: 'Student Retook Exam' },
        };
        return dict[key][this.locale] || dict[key]['ar'];
    }
}" :dir="dir" :lang="locale">
    
    @php
        // 1. Calculate Total Attempts for this User & Exam
        $totalAttempts = \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $attempt->user_id)
            ->count();
            
        // 2. Determine Current Attempt Number (chronological order)
        $thisAttemptNumber = \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $attempt->user_id)
            ->where('created_at', '<=', $attempt->created_at)
            ->count();
    @endphp

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-1">
                <a href="{{ route('teacher.exams.results', $exam->id) }}" class="hover:text-white transition" x-text="t('results')"></a>
                <i class="fa-solid fa-chevron-left text-[10px]" :class="dir==='rtl'?'':'rotate-180'"></i>
                <span class="text-emerald-400">{{ $attempt->user->name }}</span>
            </div>
            <h1 class="text-2xl font-black text-white mb-2" x-text="t('attempt_details')"></h1>
            
            <!-- Attempt Number Badge -->
            <div class="inline-flex items-center gap-2 bg-slate-800/80 rounded-lg px-3 py-1.5 border border-slate-700">
                <span class="text-xs text-slate-400 font-bold" x-text="t('attempt_info')"></span>
                <div class="h-4 w-px bg-slate-600"></div>
                <span class="text-sm font-tech font-bold text-white">
                    #{{ $thisAttemptNumber }} <span class="text-slate-500 text-xs mx-1" x-text="t('of')"></span> {{ $totalAttempts }}
                </span>
                
                @if($totalAttempts > 1)
                    <span class="ml-2 bg-blue-500/20 text-blue-300 text-[10px] px-2 py-0.5 rounded border border-blue-500/30 font-bold">
                        <i class="fa-solid fa-layer-group"></i> {{ $totalAttempts }} <span x-text="t('attempts')"></span>
                    </span>
                @endif
            </div>
        </div>

        <a href="{{ route('teacher.exams.results', $exam->id) }}" class="bg-slate-800 text-slate-300 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-700 hover:text-white transition flex items-center gap-2">
            <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-right' : 'fa-arrow-left'"></i>
            <span x-text="t('back_to_list')"></span>
        </a>
    </div>

    <!-- Score Summary Card -->
    <div class="result-card">
        <div class="p-8 grid grid-cols-1 md:grid-cols-4 gap-8 text-center relative">
            <!-- Background Glow -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2" x-text="t('student')"></p>
                <div class="inline-block p-1 rounded-full border-2 border-slate-600 mb-2">
                    <img src="https://ui-avatars.com/api/?name={{ $attempt->user->name }}&background=0f172a&color=fff" class="w-12 h-12 rounded-full">
                </div>
                <h3 class="font-bold text-lg text-white">{{ $attempt->user->name }}</h3>
                <p class="text-xs text-slate-500">{{ $attempt->user->email }}</p>
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2" x-text="t('final_score')"></p>
                <h3 class="text-5xl font-black text-white font-tech">{{ $attempt->score }}</h3>
                <p class="text-xs font-bold text-slate-500 mt-1"><span x-text="t('out_of')"></span> {{ $exam->questions->sum('pivot.mark') }}</p>
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2" x-text="t('status')"></p>
                @if($attempt->status == 'passed')
                    <div class="inline-flex flex-col items-center">
                        <i class="fa-solid fa-circle-check text-4xl text-emerald-500 mb-2 shadow-emerald-500/50 drop-shadow-lg"></i>
                        <span class="text-xl font-bold text-emerald-400" x-text="t('passed')"></span>
                    </div>
                @else
                    <div class="inline-flex flex-col items-center">
                        <i class="fa-solid fa-circle-xmark text-4xl text-red-500 mb-2 shadow-red-500/50 drop-shadow-lg"></i>
                        <span class="text-xl font-bold text-red-400" x-text="t('failed')"></span>
                    </div>
                @endif

                <!-- RETAKE INDICATORS -->
                <div class="mt-3 space-y-2 flex flex-col items-center">
                    {{-- 1. If teacher manually allowed retake on THIS attempt --}}
                    @if($attempt->allow_retake)
                        <span class="bg-amber-500/20 text-amber-400 border border-amber-500/30 px-3 py-1 rounded-full text-[10px] font-bold flex items-center gap-1 animate-pulse">
                             <i class="fa-solid fa-rotate-right"></i> <span x-text="t('retake_allowed')"></span>
                        </span>
                    @endif

                    {{-- 2. If student HAS retaken (newer attempts exist) --}}
                    @if($totalAttempts > $thisAttemptNumber)
                        <span class="bg-blue-500/20 text-blue-300 border border-blue-500/30 px-3 py-1 rounded-full text-[10px] font-bold flex items-center gap-1">
                             <i class="fa-solid fa-clock-rotate-left"></i> <span x-text="t('student_retook')"></span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2" x-text="t('timing')"></p>
                <div class="text-sm font-bold text-slate-300 bg-slate-800/50 rounded-lg p-3 inline-block border border-slate-700">
                    <div class="flex justify-between gap-4 mb-1">
                        <span class="text-slate-500" x-text="t('started')"></span>
                        <span>{{ $attempt->started_at->format('H:i') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500" x-text="t('submitted')"></span>
                        <span>{{ $attempt->submitted_at ? $attempt->submitted_at->format('H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Questions Review -->
    <div class="space-y-4">
        <h3 class="font-bold text-white text-lg border-b border-white/10 pb-2 mb-4" x-text="t('review_details')"></h3>

        @foreach($exam->questions as $index => $question)
            @php
                $userAnswer = $attempt->answers_log[$question->id] ?? null;
                $options = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                $mark = $question->pivot->mark ?? $question->default_mark;
                $isCorrect = false;

                if ($question->type === 'mcq') {
                    foreach($options as $idx => $opt) {
                        if (($opt['is_correct'] ?? false) && (string)$idx === (string)$userAnswer) $isCorrect = true;
                    }
                } elseif ($question->type === 'truefalse') {
                    $correctVal = $options['correct_value'] ?? null;
                    $userBool = filter_var($userAnswer, FILTER_VALIDATE_BOOLEAN);
                    if ($userBool === $correctVal) $isCorrect = true;
                }
            @endphp

            <div class="question-card {{ $isCorrect ? 'correct' : 'incorrect' }}">
                
                <!-- Question Header -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm shrink-0 
                            {{ $isCorrect ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white' }}">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-lg leading-snug">{{ $question->question_text }}</h4>
                            @if($question->question_image_path)
                                <img src="{{ asset($question->question_image_path) }}" class="mt-3 max-h-64 rounded-lg border border-slate-600 bg-black/20 object-contain">
                            @endif
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded border 
                                    {{ $isCorrect ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' }}">
                                    {{ $isCorrect ? "+$mark" : "0" }} / {{ $mark }} <span x-text="t('grade')"></span>
                                </span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase bg-slate-800 px-2 py-0.5 rounded">{{ $question->type }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                         @if($isCorrect)
                            <i class="fa-solid fa-check text-2xl text-emerald-500"></i>
                        @else
                            <i class="fa-solid fa-xmark text-2xl text-red-500"></i>
                        @endif
                    </div>
                </div>

                <!-- Options / Answers Display -->
                <div class="bg-black/20 rounded-xl p-4 border border-white/5">
                    
                    {{-- MCQ --}}
                    @if($question->type === 'mcq')
                        <div class="space-y-2">
                            @foreach($options as $optIndex => $opt)
                                @php
                                    $isSelected = (string)$optIndex === (string)$userAnswer;
                                    $isActuallyCorrect = $opt['is_correct'] ?? false;
                                    
                                    $optClass = 'border-transparent text-slate-400'; // Default
                                    if ($isSelected && $isActuallyCorrect) $optClass = 'bg-emerald-500/20 border-emerald-500 text-emerald-300';
                                    elseif ($isSelected && !$isActuallyCorrect) $optClass = 'bg-red-500/20 border-red-500 text-red-300';
                                    elseif (!$isSelected && $isActuallyCorrect) $optClass = 'border-emerald-500/50 border-dashed text-emerald-500/70';
                                @endphp
                                <div class="flex items-center gap-3 p-3 rounded-lg border {{ $optClass }}">
                                    <div class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0
                                        {{ $isSelected ? ($isActuallyCorrect ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-red-500 border-red-500 text-white') : 'border-slate-600' }}">
                                        @if($isSelected) 
                                            <i class="fa-solid {{ $isActuallyCorrect ? 'fa-check' : 'fa-xmark' }} text-xs"></i> 
                                        @endif
                                    </div>
                                    <span class="text-sm font-bold">{{ $opt['text'] }}</span>
                                    
                                    @if($isActuallyCorrect && !$isSelected)
                                        <span class="text-[10px] text-emerald-500 font-bold flex items-center gap-1" :class="dir === 'rtl' ? 'mr-auto' : 'ml-auto'">
                                            <i class="fa-solid fa-check"></i> <span x-text="t('correct_answer')"></span>
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    {{-- TRUE/FALSE --}}
                    @elseif($question->type === 'truefalse')
                         <div class="flex gap-4">
                            @php
                                $correctVal = $options['correct_value'];
                                $userVal = filter_var($userAnswer, FILTER_VALIDATE_BOOLEAN);
                            @endphp
                            
                            <!-- True Option -->
                            <div class="flex-1 p-3 rounded-lg border text-center font-bold 
                                {{ $userVal === true ? ($correctVal === true ? 'bg-emerald-500/20 border-emerald-500 text-emerald-400' : 'bg-red-500/20 border-red-500 text-red-400') : ($correctVal === true ? 'border-emerald-500/50 border-dashed text-emerald-500/70' : 'bg-slate-800 border-slate-700 text-slate-500') }}" x-text="t('true')">
                            </div>

                            <!-- False Option -->
                            <div class="flex-1 p-3 rounded-lg border text-center font-bold 
                                {{ $userVal === false ? ($correctVal === false ? 'bg-emerald-500/20 border-emerald-500 text-emerald-400' : 'bg-red-500/20 border-red-500 text-red-400') : ($correctVal === false ? 'border-emerald-500/50 border-dashed text-emerald-500/70' : 'bg-slate-800 border-slate-700 text-slate-500') }}" x-text="t('false')">
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        @endforeach

    </div>
</div>
@endsection