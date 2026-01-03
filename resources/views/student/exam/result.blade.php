@extends('layouts.admin')
@section('title', 'Results | ' . $exam->title)

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

{{-- FIX: Changed 'min-h-screen' to 'h-full overflow-y-auto' so it scrolls inside the dashboard --}}
<div x-data="resultPage" :dir="dir" :lang="locale" class="h-full overflow-y-auto bg-slate-50 py-8 px-4 custom-scrollbar font-sans">
    
    <style>
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    @php
        // Calculate attempt count directly in view to avoid controller changes for now
        $attemptCount = \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', auth()->id())
            ->whereNotNull('submitted_at')
            ->count();
    @endphp

    {{-- Added pb-20 to ensure the bottom content isn't cut off --}}
    <div class="max-w-4xl mx-auto space-y-8 pb-20">
        
        <!-- Attempts Info Banner -->
        @if($attemptCount > 1)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center justify-center gap-2 text-blue-700 font-bold">
            <i class="fa-solid fa-history"></i>
            <span>{{ __('You have taken this exam') }} {{ $attemptCount }} {{ __('times') }}</span>
        </div>
        @endif

        <!-- RETAKE BANNER (Only shows if Teacher allowed it) -->
        @if($completedAttempt->allow_retake)
        <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-amber-500 p-1 rounded-2xl shadow-lg animate-[pulse_4s_infinite]">
            <div class="bg-white rounded-xl p-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-rotate-right"></i>
                    </div>
                    <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                        <h3 class="font-bold text-slate-800 text-lg" x-text="t('retake_available')"></h3>
                        <p class="text-slate-500 text-sm" x-text="t('retake_msg')"></p>
                    </div>
                </div>
                <!-- Link to take exam again -->
                <a href="{{ route('student.exam.take', $exam->id) }}" class="w-full md:w-auto bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-xl font-bold shadow-md transition-transform active:scale-95 flex items-center justify-center gap-2">
                    <span x-text="t('retake_btn')"></span>
                    <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                </a>
            </div>
        </div>
        @endif

        <!-- HEADER CARD: SCORE SUMMARY -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-6 text-white flex flex-col md:flex-row justify-between items-center gap-4">
                <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                    <h1 class="text-2xl font-black mb-1">{{ $exam->title }}</h1>
                    <p class="text-slate-400 text-sm">
                        <span x-text="t('submitted_at')"></span>: {{ $completedAttempt->submitted_at->format('Y-m-d h:i A') }}
                    </p>
                </div>
                {{-- Ensure this route exists or change to route('student.dashboard') --}}
                <a href="{{ route('student.learn', $exam->course_id) }}" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg text-sm font-bold transition-colors flex items-center gap-2">
                    <span x-text="t('back_to_course')"></span>
                    <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                </a>
            </div>
            
            <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                
                <!-- Status -->
                <div class="p-4 rounded-xl {{ $completedAttempt->status == 'passed' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                    <span class="block text-xs font-bold uppercase tracking-wider opacity-70 mb-1" x-text="t('status')"></span>
                    <span class="text-3xl font-black flex items-center justify-center gap-2">
                        <span x-text="t('{{ $completedAttempt->status }}')"></span>
                        <i class="fa-solid {{ $completedAttempt->status == 'passed' ? 'fa-check-circle' : 'fa-circle-xmark' }}"></i>
                    </span>
                </div>

                <!-- Score -->
                <div class="p-4 rounded-xl bg-indigo-50 text-indigo-700">
                    <span class="block text-xs font-bold uppercase tracking-wider opacity-70 mb-1" x-text="t('final_score')"></span>
                    <span class="text-3xl font-black">
                        {{ $completedAttempt->score }} <span class="text-lg opacity-50">/ {{ $exam->questions->sum('pivot.mark') }}</span>
                    </span>
                </div>

                <!-- Percentage -->
                @php 
                    $total = $exam->questions->sum('pivot.mark');
                    $percent = $total > 0 ? round(($completedAttempt->score / $total) * 100) : 0;
                @endphp
                <div class="p-4 rounded-xl bg-amber-50 text-amber-700">
                    <span class="block text-xs font-bold uppercase tracking-wider opacity-70 mb-1" x-text="t('percentage')"></span>
                    <span class="text-3xl font-black">{{ $percent }}%</span>
                </div>
            </div>
        </div>

        <!-- DETAILED BREAKDOWN -->
        <div class="space-y-6">
            <h2 class="font-bold text-slate-700 text-lg border-b border-slate-200 pb-2 flex justify-between items-center">
                <span x-text="t('answer_details')"></span>
                @if($attemptCount > 1)
                    <span class="text-xs bg-slate-100 text-slate-500 px-2 py-1 rounded">
                        <i class="fa-solid fa-layer-group"></i> {{ __('Attempt') }} #{{ $attemptCount }}
                    </span>
                @endif
            </h2>
            
            @foreach($exam->questions as $index => $question)
                @php
                    // Safely get user answer (default to null if not found)
                    $userAnswer = $completedAttempt->answers_log[$question->id] ?? null;
                    $isCorrect = false;
                    
                    // Decode options
                    $options = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                    $mark = $question->pivot->mark ?? $question->default_mark;

                    // Logic to check if answer is correct
                    if ($question->type === 'mcq') {
                        foreach($options as $idx => $opt) {
                            // Check if option is marked correct AND matches user selection
                            if (($opt['is_correct'] ?? false) && (string)$idx === (string)$userAnswer) {
                                $isCorrect = true;
                            }
                        }
                    } elseif ($question->type === 'truefalse') {
                        $correctVal = $options['correct_value'] ?? null;
                        $userBool = filter_var($userAnswer, FILTER_VALIDATE_BOOLEAN);
                        if ($userBool === $correctVal) $isCorrect = true;
                    }
                @endphp

                <div class="bg-white rounded-xl shadow-sm border {{ $isCorrect ? 'border-emerald-200' : 'border-red-200' }} overflow-hidden">
                    
                    <!-- Question Header -->
                    <div class="px-6 py-4 {{ $isCorrect ? 'bg-emerald-50' : 'bg-red-50' }} flex justify-between items-start">
                        <div class="flex gap-3 w-full">
                            <span class="bg-white/50 w-8 h-8 flex items-center justify-center rounded-lg font-bold text-sm {{ $isCorrect ? 'text-emerald-700' : 'text-red-700' }} shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <div class="w-full">
                                <h3 class="font-bold text-slate-800 text-lg">{{ $question->question_text }}</h3>
                                
                                <!-- Question Image (ADDED AS REQUESTED) -->
                                @if($question->question_image_path)
                                    <img src="{{ asset($question->question_image_path) }}" class="mt-3 max-h-64 rounded-lg border border-slate-200 bg-white object-contain">
                                @endif

                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-xs px-2 py-0.5 rounded font-bold {{ $isCorrect ? 'bg-emerald-200 text-emerald-800' : 'bg-red-200 text-red-800' }}">
                                        {{ $isCorrect ? '+' . $mark : '0' }} / {{ $mark }} <span x-text="t('marks')"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 ml-4 rtl:mr-4 rtl:ml-0">
                            @if($isCorrect)
                                <i class="fa-solid fa-check text-2xl text-emerald-500"></i>
                            @else
                                <i class="fa-solid fa-xmark text-2xl text-red-500"></i>
                            @endif
                        </div>
                    </div>

                    <!-- User Answer Display -->
                    <div class="p-6 space-y-4">
                        
                        {{-- MCQ DISPLAY --}}
                        @if($question->type === 'mcq')
                            <div class="space-y-2">
                                @foreach($options as $optIndex => $option)
                                    @php
                                        $isUserSelected = (string)$optIndex === (string)$userAnswer;
                                        $isActuallyCorrect = $option['is_correct'] ?? false;
                                        
                                        $class = 'border-slate-100 bg-white'; // Default
                                        
                                        if ($isUserSelected && $isActuallyCorrect) {
                                            $class = 'border-emerald-500 bg-emerald-50 ring-1 ring-emerald-500'; // Correctly Selected
                                        } elseif ($isUserSelected && !$isActuallyCorrect) {
                                            $class = 'border-red-500 bg-red-50 ring-1 ring-red-500'; // Wrongly Selected
                                        } elseif (!$isUserSelected && $isActuallyCorrect) {
                                            $class = 'border-emerald-500 bg-emerald-50 border-dashed'; // Correct but missed
                                        }
                                    @endphp
                                    <div class="flex items-center gap-3 p-3 rounded-lg border {{ $class }}">
                                        <div class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0
                                            {{ $isUserSelected ? ($isActuallyCorrect ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-red-500 border-red-500 text-white') : 'border-slate-300' }}">
                                            @if($isUserSelected)
                                                <i class="fa-solid {{ $isActuallyCorrect ? 'fa-check' : 'fa-xmark' }} text-xs"></i>
                                            @endif
                                        </div>
                                        <div class="flex flex-col gap-1 w-full">
                                            <span class="text-sm font-bold text-slate-700">{{ $option['text'] }}</span>
                                            @if(isset($option['image']) && $option['image'])
                                                <img src="{{ asset($option['image']) }}" class="h-16 w-auto object-contain rounded border border-slate-200">
                                            @endif
                                        </div>
                                        
                                        @if($isActuallyCorrect && !$isUserSelected)
                                            <span class="text-xs text-emerald-600 font-bold flex items-center gap-1 shrink-0" :class="dir === 'rtl' ? 'mr-auto' : 'ml-auto'">
                                                <i class="fa-solid fa-check"></i> <span x-text="t('correct_answer')"></span>
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        
                        {{-- TRUE/FALSE DISPLAY --}}
                        @elseif($question->type === 'truefalse')
                            <div class="flex gap-4">
                                @php
                                    $correctVal = $options['correct_value'];
                                    $userVal = filter_var($userAnswer, FILTER_VALIDATE_BOOLEAN);
                                @endphp
                                
                                <!-- True Option -->
                                <div class="flex-1 p-3 rounded-lg border text-center font-bold 
                                    {{ $userVal === true ? ($correctVal === true ? 'bg-emerald-100 border-emerald-500 text-emerald-800' : 'bg-red-100 border-red-500 text-red-800') : ($correctVal === true ? 'bg-emerald-50 border-emerald-300 border-dashed' : 'bg-white border-slate-200') }}">
                                    <span x-text="t('true_val')"></span>
                                </div>

                                <!-- False Option -->
                                <div class="flex-1 p-3 rounded-lg border text-center font-bold
                                    {{ $userVal === false ? ($correctVal === false ? 'bg-emerald-100 border-emerald-500 text-emerald-800' : 'bg-red-100 border-red-500 text-red-800') : ($correctVal === false ? 'bg-emerald-50 border-emerald-300 border-dashed' : 'bg-white border-slate-200') }}">
                                    <span x-text="t('false_val')"></span>
                                </div>
                            </div>
                        @endif

                        <!-- Explanation / Feedback -->
                        @if($question->explanation)
                            <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-lg text-sm text-blue-800">
                                <strong class="block mb-1 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-info"></i> <span x-text="t('explanation')"></span>:
                                </strong>
                                {{ $question->explanation }}
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('resultPage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    submitted_at: { ar: 'تم التسليم في', en: 'Submitted at' },
                    back_to_course: { ar: 'العودة للكورس', en: 'Back to Course' },
                    status: { ar: 'الحالة', en: 'Status' },
                    passed: { ar: 'ناجح', en: 'Passed' },
                    failed: { ar: 'راسب', en: 'Failed' },
                    final_score: { ar: 'الدرجة النهائية', en: 'Final Score' },
                    percentage: { ar: 'النسبة المئوية', en: 'Percentage' },
                    answer_details: { ar: 'تفاصيل الإجابات', en: 'Answer Details' },
                    marks: { ar: 'درجة', en: 'Marks' },
                    correct_answer: { ar: 'الإجابة الصحيحة', en: 'Correct Answer' },
                    true_val: { ar: 'صح', en: 'True' },
                    false_val: { ar: 'خطأ', en: 'False' },
                    explanation: { ar: 'الشرح / التوضيح', en: 'Explanation / Note' },
                    // NEW TRANSLATIONS
                    retake_available: { ar: 'إعادة الامتحان متاحة!', en: 'Retake Available!' },
                    retake_msg: { ar: 'قام المعلم بفتح المجال لك لإعادة هذا الامتحان.', en: 'The teacher has allowed you to retake this exam.' },
                    retake_btn: { ar: 'إعادة الامتحان الآن', en: 'Retake Exam Now' },
                };
                return dict[key][this.locale] || dict[key]['ar'];
            }
        }));
    });
</script>
@endsection