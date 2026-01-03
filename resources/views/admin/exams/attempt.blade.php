@extends('layouts.admin')
@section('title', 'نتيجة الطالب: ' . $attempt->user->name)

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
        font-family: 'Cairo', sans-serif;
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
</style>

<div class="page-wrapper custom-scrollbar">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-1">
                <a href="{{ route('admin.exams.results', $exam->id) }}" class="hover:text-white transition">النتائج</a>
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                <span class="text-emerald-400">{{ $attempt->user->name }}</span>
            </div>
            <h1 class="text-2xl font-black text-white">تفاصيل المحاولة</h1>
        </div>
        <a href="{{ route('admin.exams.results', $exam->id) }}" class="bg-slate-800 text-slate-300 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-700 hover:text-white transition">
            <i class="fa-solid fa-arrow-right ml-1"></i> العودة للقائمة
        </a>
    </div>

    <!-- Score Summary Card -->
    <div class="result-card">
        <div class="p-8 grid grid-cols-1 md:grid-cols-4 gap-8 text-center relative">
            <!-- Background Glow -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">الطالب</p>
                <div class="inline-block p-1 rounded-full border-2 border-slate-600 mb-2">
                    <img src="https://ui-avatars.com/api/?name={{ $attempt->user->name }}&background=0f172a&color=fff" class="w-12 h-12 rounded-full">
                </div>
                <h3 class="font-bold text-lg text-white">{{ $attempt->user->name }}</h3>
                <p class="text-xs text-slate-500">{{ $attempt->user->email }}</p>
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">الدرجة النهائية</p>
                <h3 class="text-5xl font-black text-white font-tech">{{ $attempt->score }}</h3>
                <p class="text-xs font-bold text-slate-500 mt-1">من أصل {{ $exam->questions->sum('pivot.mark') }}</p>
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">الحالة</p>
                @if($attempt->status == 'passed')
                    <div class="inline-flex flex-col items-center">
                        <i class="fa-solid fa-circle-check text-4xl text-emerald-500 mb-2 shadow-emerald-500/50 drop-shadow-lg"></i>
                        <span class="text-xl font-bold text-emerald-400">ناجح</span>
                    </div>
                @else
                    <div class="inline-flex flex-col items-center">
                        <i class="fa-solid fa-circle-xmark text-4xl text-red-500 mb-2 shadow-red-500/50 drop-shadow-lg"></i>
                        <span class="text-xl font-bold text-red-400">راسب</span>
                    </div>
                @endif
            </div>

            <div class="relative z-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">التوقيت</p>
                <div class="text-sm font-bold text-slate-300 bg-slate-800/50 rounded-lg p-3 inline-block border border-slate-700">
                    <div class="flex justify-between gap-4 mb-1">
                        <span class="text-slate-500">البدء:</span>
                        <span>{{ $attempt->started_at->format('H:i') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">التسليم:</span>
                        <span>{{ $attempt->submitted_at ? $attempt->submitted_at->format('H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Questions Review -->
    <div class="space-y-4">
        <h3 class="font-bold text-white text-lg border-b border-white/10 pb-2 mb-4">مراجعة الإجابات التفصيلية</h3>

        @foreach($exam->questions as $index => $question)
            @php
                $userAnswer = $attempt->answers_log[$question->id] ?? null;
                $options = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                $mark = $question->pivot->mark ?? $question->default_mark;
                $isCorrect = false;

                // Logic to determine correctness (Same as controller)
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
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded border 
                                    {{ $isCorrect ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' }}">
                                    {{ $isCorrect ? "+$mark" : "0" }} / {{ $mark }} درجة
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
                                        <span class="mr-auto text-[10px] text-emerald-500 font-bold flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i> الإجابة الصحيحة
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
                                {{ $userVal === true ? ($correctVal === true ? 'bg-emerald-500/20 border-emerald-500 text-emerald-400' : 'bg-red-500/20 border-red-500 text-red-400') : ($correctVal === true ? 'border-emerald-500/50 border-dashed text-emerald-500/70' : 'bg-slate-800 border-slate-700 text-slate-500') }}">
                                صح (True)
                            </div>

                            <!-- False Option -->
                            <div class="flex-1 p-3 rounded-lg border text-center font-bold 
                                {{ $userVal === false ? ($correctVal === false ? 'bg-emerald-500/20 border-emerald-500 text-emerald-400' : 'bg-red-500/20 border-red-500 text-red-400') : ($correctVal === false ? 'border-emerald-500/50 border-dashed text-emerald-500/70' : 'bg-slate-800 border-slate-700 text-slate-500') }}">
                                خطأ (False)
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        @endforeach

    </div>
</div>
@endsection