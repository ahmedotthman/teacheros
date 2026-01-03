@extends('layouts.admin')
@section('title', $exam->title)

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">

<!-- 
    Alpine Data: examEngine
-->
<div class="min-h-screen bg-slate-50 flex flex-col font-sans"
     x-data="examEngine({ 
         duration: {{ $remainingSeconds !== null ? $remainingSeconds : 'null' }}, 
         questions: {{ $exam->questions->count() }},
         submitUrl: '{{ route('student.exam.submit', $exam->id) }}',
         attemptId: {{ $attempt->id }}
     })"
     x-init="init()"
     :dir="dir" :lang="locale">

    <style>
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
        .font-tech { font-family: 'Orbitron', monospace; }
        
        /* Custom Animations */
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.2; } }
        .animate-blink { animation: blink 1s infinite; }
        .animate-blink-fast { animation: blink 0.5s infinite; }
    </style>

    <!-- Top Sticky Bar -->
    <div class="bg-white/90 backdrop-blur-lg border-b border-slate-200 px-4 md:px-6 py-3 sticky top-0 z-50 shadow-sm flex flex-wrap gap-4 justify-between items-center transition-all">
        
        <!-- Exam Info -->
        <div>
            <h1 class="font-black text-slate-800 text-lg md:text-xl leading-tight">{{ $exam->title }}</h1>
            <div class="flex items-center gap-3 text-xs text-slate-500 mt-1 font-bold">
                <span class="flex items-center gap-1"><i class="fa-solid fa-list-ol text-indigo-400"></i> <span x-text="t('questions_num')"></span>: {{ $exam->questions->count() }}</span>
                <span class="text-slate-300">|</span>
                <span class="flex items-center gap-1"><i class="fa-solid fa-star text-amber-400"></i> <span x-text="t('total_marks')"></span>: {{ $exam->questions->sum('pivot.mark') }}</span>
            </div>
        </div>
        
        <div class="flex items-center gap-4 md:gap-6 ltr:ml-auto rtl:mr-auto">
            
            <!-- INNOVATIVE 4-DIGIT TIMER -->
            <template x-if="timeRemaining !== null">
                <div class="relative group transition-all duration-500 transform" 
                     :class="{
                        'hover:scale-105': timeRemaining >= 300,
                        'scale-105': timeRemaining < 300 && timeRemaining >= 60, 
                        'scale-110': timeRemaining < 60
                     }">
                    
                    <!-- Glow Effect -->
                    <div class="absolute -inset-1 bg-gradient-to-r rounded-xl blur opacity-30 transition-all duration-500"
                         :class="{
                            'from-blue-600 to-cyan-500 group-hover:opacity-60': timeRemaining >= 300,
                            'from-orange-500 to-amber-500 opacity-60 animate-pulse': timeRemaining < 300 && timeRemaining >= 60,
                            'from-red-600 to-rose-600 opacity-90 animate-pulse': timeRemaining < 60
                         }"></div>
                    
                    <!-- Timer Container -->
                    <div class="relative flex items-center bg-slate-900 rounded-lg p-1.5 shadow-2xl border transition-colors duration-500 overflow-hidden"
                         :class="{
                            'border-slate-700': timeRemaining >= 300,
                            'border-orange-500/50': timeRemaining < 300 && timeRemaining >= 60,
                            'border-red-600': timeRemaining < 60
                         }">
                        
                        <!-- Glossy Overlay -->
                        <div class="absolute top-0 left-0 w-full h-1/2 bg-white/5 pointer-events-none"></div>

                        <!-- Icon Section -->
                        <div class="px-3 flex items-center justify-center transition-colors duration-500 ltr:border-r ltr:mr-1 rtl:border-l rtl:ml-1"
                             :class="{
                                'border-slate-700/50': timeRemaining >= 300,
                                'border-orange-500/30': timeRemaining < 300 && timeRemaining >= 60,
                                'border-red-500/30': timeRemaining < 60
                             }">
                            <i class="fa-regular fa-clock text-lg transition-all duration-500"
                               :class="{
                                  'text-cyan-400 drop-shadow-[0_0_5px_rgba(34,211,238,0.8)]': timeRemaining >= 300,
                                  'text-orange-400 drop-shadow-[0_0_8px_rgba(251,146,60,0.8)]': timeRemaining < 300 && timeRemaining >= 60,
                                  'text-red-500 drop-shadow-[0_0_10px_rgba(239,68,68,1)] animate-[spin_2s_linear_infinite]': timeRemaining < 60
                               }"></i>
                        </div>

                        <!-- The 4 Digits -->
                        <div dir="ltr" class="flex items-baseline px-2 font-tech font-black tracking-widest text-2xl select-none relative z-10 transition-colors duration-500"
                             :class="{
                                'text-white': timeRemaining >= 300,
                                'text-orange-100': timeRemaining < 300 && timeRemaining >= 60,
                                'text-red-50': timeRemaining < 60
                             }">
                            
                            <!-- Minutes -->
                            <span class="tabular-nums" 
                                  :class="{'drop-shadow-[0_0_10px_rgba(255,255,255,0.3)]': timeRemaining >= 300}"
                                  x-text="minsDisplay"></span>
                            
                            <!-- Separator -->
                            <span class="mx-0.5 relative -top-0.5"
                                  :class="{
                                    'text-slate-500 animate-blink': timeRemaining >= 300,
                                    'text-orange-400 animate-blink': timeRemaining < 300 && timeRemaining >= 60,
                                    'text-red-500 animate-blink-fast': timeRemaining < 60
                                  }">:</span>
                            
                            <!-- Seconds -->
                            <span class="tabular-nums" 
                                  :class="{'drop-shadow-[0_0_10px_rgba(255,255,255,0.3)]': timeRemaining >= 300}"
                                  x-text="secsDisplay"></span>
                        </div>

                        <!-- Critical Time Progress Bar -->
                        <div x-show="timeRemaining < 60" 
                             class="absolute bottom-0 h-1 bg-red-600 transition-all duration-1000 ltr:left-0 rtl:right-0"
                             :style="'width: ' + ((timeRemaining/60)*100) + '%'"></div>
                    </div>
                </div>
            </template>
            
            <!-- Submit Button -->
            <button @click="submitExam()" class="hidden md:flex bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 items-center gap-2 border-b-4 border-emerald-800 active:border-b-0 active:translate-y-1">
                <span x-text="t('submit_exam')"></span> <i class="fa-solid fa-paper-plane"></i>
            </button>
            
            <!-- Mobile Submit Icon -->
            <button @click="submitExam()" class="md:hidden bg-emerald-600 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg active:scale-95">
                <i class="fa-solid fa-paper-plane text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Main Question Area -->
    <form id="exam-form" action="{{ route('student.exam.submit', $exam->id) }}" method="POST" class="flex-1 max-w-4xl mx-auto w-full p-6 pb-24 space-y-8">
        @csrf
        
        @foreach($exam->questions as $index => $question)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 relative overflow-hidden group hover:border-indigo-300 transition-colors" id="q-{{ $question->id }}">
                
                <!-- Question Number Badge -->
                <div class="absolute top-0 right-0 left-0 h-1 bg-slate-100 group-hover:bg-indigo-500 transition-colors"></div>
                
                <div class="flex justify-between items-start mb-6">
                    <span class="bg-indigo-50 text-indigo-700 font-bold px-3 py-1.5 rounded-lg text-sm border border-indigo-100 shadow-sm">
                        <span x-text="t('question')"></span> <span class="text-indigo-900 font-black">{{ $index + 1 }}</span>
                    </span>
                    <span class="text-xs text-slate-500 font-bold bg-slate-100 px-2 py-1 rounded border border-slate-200">
                        {{ $question->pivot->mark ?? $question->default_mark }} <span x-text="t('marks')"></span>
                    </span>
                </div>

                <!-- Question Text -->
                <h3 class="text-lg md:text-xl font-bold text-slate-800 mb-6 leading-relaxed">
                    {{ $question->question_text }}
                </h3>
                
                <!-- Question Image -->
                @if($question->question_image_path)
                    <div class="mb-8 p-2 bg-slate-50 rounded-xl border border-slate-100 inline-block">
                        <img src="{{ asset($question->question_image_path) }}" class="max-h-80 w-auto rounded-lg object-contain bg-white">
                    </div>
                @endif

                <!-- Hint (Collapsible) -->
                @if($question->hint)
                    <div x-data="{ showHint: false }" class="mb-6">
                        <button @click="showHint = !showHint" type="button" 
                            class="flex items-center gap-2 text-amber-600 hover:text-amber-700 font-bold text-xs bg-amber-50 px-3 py-2 rounded-lg border border-amber-100 transition-all hover:bg-amber-100">
                            <i class="fa-regular fa-lightbulb"></i>
                            <span x-text="t('hint_help')"></span>
                        </button>
                        <div x-show="showHint" x-collapse>
                            <div class="mt-3 p-4 bg-amber-50/50 rounded-xl ltr:border-l-4 rtl:border-r-4 border-amber-300 text-slate-700 text-sm leading-relaxed italic">
                                {{ $question->hint }}
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Options Logic -->
                <div class="space-y-3">
                    @php 
                        $options = is_string($question->options) ? json_decode($question->options, true) : $question->options; 
                    @endphp

                    @if($question->type === 'mcq')
                        @foreach($options as $optIndex => $opt)
                            <label class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all hover:bg-slate-50 hover:border-indigo-200 relative group/opt"
                                   :class="{'bg-indigo-50 border-indigo-500': answers['{{ $question->id }}'] == '{{ $optIndex }}'}">
                                
                                <!-- IMPORTANT: x-model binds this radio to Alpine's 'answers' object -->
                                <input type="radio" 
                                       name="answers[{{ $question->id }}]" 
                                       value="{{ $optIndex }}" 
                                       x-model="answers['{{ $question->id }}']"
                                       class="peer w-5 h-5 text-indigo-600 focus:ring-indigo-500 shrink-0">
                                
                                <div class="peer-checked:bg-indigo-50 peer-checked:border-indigo-500 peer-checked:shadow-sm absolute inset-0 rounded-xl border-2 border-transparent pointer-events-none transition-all duration-200"></div>
                                
                                <div class="flex items-center gap-4 w-full relative z-10">
                                    @if(isset($opt['image']) && $opt['image'])
                                        <img src="{{ asset($opt['image']) }}" class="w-16 h-16 object-cover rounded-lg border border-slate-200 bg-white shrink-0 group-hover/opt:scale-105 transition-transform">
                                    @endif
                                    <span class="font-semibold text-slate-700 text-base md:text-lg leading-snug group-hover/opt:text-indigo-900">{{ $opt['text'] }}</span>
                                </div>
                            </label>
                        @endforeach

                    @elseif($question->type === 'truefalse')
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center justify-center gap-2 p-5 rounded-xl border-2 cursor-pointer text-center hover:bg-emerald-50 hover:border-emerald-200 transition-all relative"
                                   :class="{'bg-emerald-50 border-emerald-500': answers['{{ $question->id }}'] == '1'}">
                                
                                <input type="radio" 
                                       name="answers[{{ $question->id }}]" 
                                       value="1" 
                                       x-model="answers['{{ $question->id }}']"
                                       class="peer hidden">
                                
                                <div class="peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:shadow-inner absolute inset-0 rounded-xl border-2 border-transparent pointer-events-none"></div>
                                <span class="text-lg font-bold text-slate-600 relative z-10 flex items-center gap-2 peer-checked:text-emerald-700">
                                    <i class="fa-solid fa-check text-emerald-500"></i> <span x-text="t('true_val')"></span>
                                </span>
                            </label>
                            
                            <label class="flex items-center justify-center gap-2 p-5 rounded-xl border-2 cursor-pointer text-center hover:bg-red-50 hover:border-red-200 transition-all relative"
                                   :class="{'bg-red-50 border-red-500': answers['{{ $question->id }}'] == '0'}">
                                
                                <input type="radio" 
                                       name="answers[{{ $question->id }}]" 
                                       value="0" 
                                       x-model="answers['{{ $question->id }}']"
                                       class="peer hidden">
                                
                                <div class="peer-checked:bg-red-50 peer-checked:border-red-500 peer-checked:shadow-inner absolute inset-0 rounded-xl border-2 border-transparent pointer-events-none"></div>
                                <span class="text-lg font-bold text-slate-600 relative z-10 flex items-center gap-2 peer-checked:text-red-700">
                                    <i class="fa-solid fa-xmark text-red-500"></i> <span x-text="t('false_val')"></span>
                                </span>
                            </label>
                        </div>
                    @endif
                </div>

            </div>
        @endforeach

        <div class="pt-8">
            <button type="button" @click="submitExam()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-xl font-black text-xl shadow-xl shadow-indigo-200 transition-all hover:-translate-y-1 active:translate-y-0 active:scale-99 flex items-center justify-center gap-3">
                <span x-text="t('finish_submit')"></span>
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </form>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('examEngine', (config) => ({
        timeRemaining: config.duration ? parseInt(config.duration) : null,
        attemptId: config.attemptId, // ID used for LocalStorage Key
        timerInterval: null,
        answers: {}, // Reactive object to store choices

        get locale() { return localStorage.getItem('app_locale') || 'ar'; },
        get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

        // Timer Display Logic
        get minsDisplay() {
            if(this.timeRemaining === null) return '00';
            const mins = Math.floor(this.timeRemaining / 60);
            return String(Math.min(200, mins)).padStart(2, '0');
        },
        get secsDisplay() {
            if(this.timeRemaining === null) return '00';
            const secs = Math.floor(this.timeRemaining % 60);
            return String(secs).padStart(2, '0');
        },

        translations: {
            questions_num: { ar: 'الأسئلة', en: 'Questions' },
            total_marks: { ar: 'الدرجات', en: 'Total Marks' },
            time_remaining: { ar: 'الوقت المتبقي', en: 'Time Remaining' },
            submit_exam: { ar: 'تسليم الامتحان', en: 'Submit Exam' },
            question: { ar: 'سؤال', en: 'Question' },
            marks: { ar: 'درجة', en: 'Marks' },
            hint_help: { ar: 'تلميح', en: 'Hint' },
            true_val: { ar: 'صح', en: 'True' },
            false_val: { ar: 'خطأ', en: 'False' },
            finish_submit: { ar: 'إنهاء وتسليم', en: 'Finish & Submit' },
            submit_confirm: { ar: 'هل أنت متأكد من تسليم الامتحان؟ لا يمكن التراجع عن هذا الإجراء.', en: 'Are you sure you want to submit? This cannot be undone.' },
        },

        t(key) {
            return this.translations[key] ? (this.translations[key][this.locale] || this.translations[key]['ar']) : key;
        },

        init() {
            // 1. Initialize Timer
            this.initTimer();

            // 2. Restore Answers from LocalStorage
            this.restoreAnswers();

            // 3. Watch for changes and Auto-Save to LocalStorage
            this.$watch('answers', (value) => {
                const key = `exam_progress_${this.attemptId}`;
                localStorage.setItem(key, JSON.stringify(value));
            });
        },

        restoreAnswers() {
            const key = `exam_progress_${this.attemptId}`;
            const saved = localStorage.getItem(key);
            if (saved) {
                try {
                    this.answers = JSON.parse(saved);
                } catch (e) {
                    console.error("Failed to parse saved answers", e);
                }
            }
        },

        initTimer() {
            if(this.timeRemaining !== null && this.timeRemaining > 0) {
                this.timerInterval = setInterval(() => {
                    this.timeRemaining--;
                    
                    if(this.timeRemaining <= 0) {
                        clearInterval(this.timerInterval);
                        this.forceSubmit();
                    }
                }, 1000);
            }
        },

        submitExam() {
            if(!confirm(this.t('submit_confirm'))) return;
            
            // Clear LocalStorage on intentional submit
            localStorage.removeItem(`exam_progress_${this.attemptId}`);
            
            document.getElementById('exam-form').submit();
        },

        forceSubmit() {
            const form = document.getElementById('exam-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'forced_submit';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);
            
            // Clear LocalStorage on forced submit
            localStorage.removeItem(`exam_progress_${this.attemptId}`);

            alert(this.locale === 'ar' ? 'انتهى الوقت!' : 'Time is up!');
            form.submit();
        }
    }));
});
</script>
@endsection