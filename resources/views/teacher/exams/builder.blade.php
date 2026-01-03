@extends('layouts.admin')
@section('title')
    <span x-data="{ t(k) { const l=localStorage.getItem('app_locale')||'ar'; const d={build:{ar:'بناء الامتحان',en:'Exam Builder'}}; return d[k]?d[k][l]:''; } }" x-text="t('build') + ': ' + '{{ $exam->title }}'"></span>
@endsection

@section('content')
<div class="p-8 h-full flex flex-col font-sans" 
     x-data="examBuilder"
     :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <!-- Top Bar -->
    <div class="flex justify-between items-start mb-6 shrink-0">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.exams.index') }}" class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 hover:text-white hover:border-slate-600 transition-colors">
                <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-right' : 'fa-arrow-left'"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-white leading-none">{{ $exam->title }}</h1>
                <p class="text-xs text-slate-400 mt-1 font-bold uppercase tracking-wider flex items-center gap-2">
                    <span>{{ $exam->course->title }}</span>
                    <span>•</span>
                    <span>{{ $exam->questions->count() }} <span x-text="t('questions_count')"></span></span>
                    <span>•</span>
                    <span>{{ $exam->questions->sum('pivot.mark') }} <span x-text="t('total_marks')"></span></span>
                </p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('teacher.exams.results', $exam) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                <i class="fa-solid fa-chart-pie"></i> <span x-text="t('results')"></span>
            </a>
            <button @click="openAddModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> <span x-text="t('add_question')"></span>
            </button>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex gap-6 overflow-hidden">
        
        <!-- Questions List -->
        <div class="flex-1 overflow-y-auto custom-scrollbar ltr:pr-1 rtl:pl-1">
            <div class="space-y-4">
                @forelse($exam->questions as $index => $question)
                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5 group hover:border-slate-600 transition-colors relative">
                    <!-- Action Buttons -->
                    <div class="absolute top-4 opacity-0 group-hover:opacity-100 transition-opacity flex gap-2" :class="dir === 'rtl' ? 'left-4' : 'right-4'">
                        <button @click="openEditModal({{ json_encode($question) }})" class="text-blue-400 hover:text-blue-300 bg-blue-500/10 p-2 rounded-lg transition-colors" :title="t('edit')">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('teacher.exams.questions.detach', [$exam, $question]) }}" method="POST" @submit="return confirm(t('delete_confirm'))">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 bg-red-500/10 p-2 rounded-lg transition-colors" :title="t('delete')"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-slate-500 font-bold text-sm shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <div class="w-full">
                                    <h3 class="font-bold text-white text-lg">{{ $question->question_text }}</h3>
                                    @if($question->question_image_path)
                                        <img src="{{ asset($question->question_image_path) }}" class="mt-2 max-h-32 rounded-lg border border-slate-600">
                                    @endif
                                </div>
                                <span class="bg-indigo-500/10 text-indigo-400 text-[10px] font-bold px-2 py-1 rounded border border-indigo-500/20 shrink-0 mx-4">
                                    {{ $question->pivot->mark }} <span x-text="t('total_marks')"></span>
                                </span>
                            </div>
                            
                            @if($question->hint)
                                <div class="mb-2 inline-flex items-center gap-1 text-[10px] text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded border border-amber-500/20">
                                    <i class="fa-regular fa-lightbulb"></i> <span x-text="t('hint_available')"></span>
                                </div>
                            @endif
                            
                            @if($question->type === 'mcq' && is_array($question->options))
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-3">
                                    @foreach($question->options as $opt)
                                        <div class="flex items-center gap-3 p-2 rounded-lg border {{ ($opt['is_correct'] ?? false) ? 'border-emerald-500/30 bg-emerald-500/5' : 'border-slate-700 bg-slate-900/50' }}">
                                            <i class="fa-regular {{ ($opt['is_correct'] ?? false) ? 'fa-circle-check text-emerald-400' : 'fa-circle text-slate-500' }}"></i>
                                            <div class="flex items-center gap-2">
                                                @if(isset($opt['image']) && $opt['image'])
                                                    <img src="{{ asset($opt['image']) }}" class="w-8 h-8 object-cover rounded bg-slate-800">
                                                @endif
                                                <span class="text-sm {{ ($opt['is_correct'] ?? false) ? 'text-emerald-100' : 'text-slate-300' }}">{{ $opt['text'] ?? '' }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($question->type === 'truefalse')
                                <div class="flex gap-4 mt-2">
                                    <span class="text-emerald-400 font-bold text-sm flex items-center gap-1"><i class="fa-solid fa-check"></i> <span x-text="t('correct')"></span></span>
                                    <span class="text-red-400 font-bold text-sm flex items-center gap-1"><i class="fa-solid fa-xmark"></i> <span x-text="t('wrong')"></span></span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="h-64 flex flex-col items-center justify-center text-slate-500 border-2 border-dashed border-slate-700 rounded-2xl">
                    <i class="fa-solid fa-box-open text-4xl mb-4 opacity-50"></i>
                    <p class="font-bold" x-text="t('no_questions_yet')"></p>
                    <p class="text-xs mt-1" x-text="t('start_adding')"></p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Settings Sidebar -->
        <div class="w-80 shrink-0 bg-slate-800 border border-slate-700 rounded-2xl p-6 h-fit">
            <h3 class="font-bold text-white mb-4 flex items-center gap-2 text-sm">
                <i class="fa-solid fa-sliders text-slate-400"></i> <span x-text="t('exam_settings')"></span>
            </h3>
            
            <form action="{{ route('teacher.exams.update', $exam) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('title')"></label>
                    <input type="text" name="title" value="{{ $exam->title }}" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 text-white text-sm focus:border-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('course')">Course</label>
                    <select name="course_id" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 text-white text-sm focus:border-indigo-500 outline-none">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ $exam->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1" x-text="t('duration_mins')"></label>
                        <input type="number" name="duration_minutes" value="{{ $exam->duration_minutes }}" min="0" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 text-white text-sm focus:border-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1" x-text="t('pass_percentage')"></label>
                        <input type="number" name="pass_percentage" value="{{ $exam->pass_percentage }}" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 text-white text-sm focus:border-indigo-500 outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white py-2 rounded-lg font-bold text-sm transition-colors mt-2" x-text="t('save_settings')"></button>
            </form>
            
            <!-- Question Bank Sidebar -->
            <div class="mt-8 border-t border-slate-700 pt-6">
                 <h3 class="font-bold text-white mb-4 flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-database text-slate-400"></i> <span x-text="t('question_bank')"></span>
                </h3>
                <div class="space-y-2 max-h-60 overflow-y-auto custom-scrollbar">
                    @forelse($bankQuestions as $bq)
                        <form action="{{ route('teacher.exams.attach', $exam) }}" method="POST" class="bg-slate-900 border border-slate-700 p-3 rounded-lg flex justify-between items-center group hover:border-emerald-500/50 transition-colors">
                            @csrf
                            <input type="hidden" name="question_id" value="{{ $bq->id }}">
                            <div class="flex items-center gap-2 overflow-hidden">
                                @if($bq->question_image_path)
                                    <i class="fa-regular fa-image text-slate-500 text-[10px]"></i>
                                @endif
                                <div class="text-xs text-slate-300 truncate w-32">{{ $bq->question_text }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="number" name="mark" value="{{ $bq->default_mark }}" class="w-8 bg-slate-800 border border-slate-600 rounded text-[10px] text-center text-white p-1">
                                <button type="submit" class="text-emerald-400 hover:text-emerald-300"><i class="fa-solid fa-plus-circle"></i></button>
                            </div>
                        </form>
                    @empty
                        <p class="text-[10px] text-slate-500 text-center" x-text="t('no_bank_questions')"></p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Question Modal -->
    <div x-show="showQuestionModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
        <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto" @click.away="showQuestionModal = false">
            <div class="p-6 border-b border-slate-700 flex justify-between items-center sticky top-0 bg-slate-800 z-10">
                <h2 class="text-xl font-bold text-white">
                    <span x-text="isEditing ? t('edit_question') : t('new_question')"></span>
                </h2>
                <button @click="showQuestionModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-times"></i></button>
            </div>
            
            <form :action="formAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                <input type="hidden" name="_method" :value="isEditing ? 'PUT' : 'POST'">
                
                <div class="flex bg-slate-900 p-1 rounded-xl w-fit">
                    <button type="button" @click="qType = 'mcq'" :class="qType === 'mcq' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white'" class="px-4 py-2 rounded-lg text-xs font-bold transition-all" x-text="t('choose_mcq')"></button>
                    <button type="button" @click="qType = 'truefalse'" :class="qType === 'truefalse' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white'" class="px-4 py-2 rounded-lg text-xs font-bold transition-all" x-text="t('choose_tf')"></button>
                </div>
                <input type="hidden" name="type" x-model="qType">

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('question_text')"></label>
                        <textarea name="question_text" x-model="formData.question_text" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-4 text-white focus:border-indigo-500 outline-none" :placeholder="t('write_question')" required></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('question_image')"></label>
                            <template x-if="isEditing && formData.question_image_path">
                                <div class="mb-2 relative w-fit">
                                    <img :src="'{{ asset('') }}' + formData.question_image_path" class="h-16 rounded border border-slate-600">
                                    <span class="text-[9px] text-slate-500 block mt-1" x-text="t('current_image')"></span>
                                </div>
                            </template>
                            <input type="file" name="question_image" accept="image/*" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('mark')"></label>
                            <input type="number" name="mark" x-model="formData.mark" min="1" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-white focus:border-indigo-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-amber-500/80 mb-2"><i class="fa-regular fa-lightbulb"></i> <span x-text="t('hint_label')"></span></label>
                        <textarea name="hint" x-model="formData.hint" rows="2" class="w-full bg-amber-500/5 border border-amber-500/20 rounded-xl p-3 text-white focus:border-amber-500/50 outline-none placeholder-amber-500/30" :placeholder="t('hint_placeholder')"></textarea>
                    </div>
                </div>

                <hr class="border-slate-700/50">

                <div x-show="qType === 'mcq'" class="space-y-4">
                    <label class="block text-xs font-bold text-slate-400" x-text="t('options_label')"></label>
                    <template x-for="(opt, index) in formData.options" :key="index">
                        <div class="flex items-start gap-3 bg-slate-900/50 p-3 rounded-xl border border-slate-700/50">
                            <input type="radio" name="correct_index" :value="index" x-model="formData.correct_index" class="w-4 h-4 mt-2.5 text-emerald-500 bg-slate-900 border-slate-600 focus:ring-emerald-500">
                            <div class="flex-1 space-y-2">
                                <input type="text" :name="'options_text['+index+']'" x-model="opt.text" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-white text-sm focus:border-indigo-500 outline-none" :placeholder="t('option_text') + ' ' + (index+1)" required>
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-image text-slate-500 text-xs"></i>
                                    <template x-if="opt.image">
                                        <img :src="'{{ asset('') }}' + opt.image" class="w-6 h-6 object-cover rounded border border-slate-600">
                                    </template>
                                    <input type="file" :name="'options_image['+index+']'" accept="image/*" class="bg-transparent text-[10px] text-slate-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="qType === 'truefalse'" class="space-y-3">
                    <label class="block text-xs font-bold text-slate-400" x-text="t('correct_answer')"></label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 bg-slate-900 border border-slate-700 px-4 py-3 rounded-xl cursor-pointer hover:border-emerald-500 transition-colors">
                            <input type="radio" name="truefalse_answer" value="1" x-model="formData.truefalse_answer" class="text-emerald-500 focus:ring-emerald-500">
                            <span class="text-white font-bold text-sm" x-text="t('correct')"></span>
                        </label>
                        <label class="flex items-center gap-2 bg-slate-900 border border-slate-700 px-4 py-3 rounded-xl cursor-pointer hover:border-red-500 transition-colors">
                            <input type="radio" name="truefalse_answer" value="0" x-model="formData.truefalse_answer" class="text-red-500 focus:ring-red-500">
                            <span class="text-white font-bold text-sm" x-text="t('wrong')"></span>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold shadow-lg" x-text="t('save_changes')"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('examBuilder', () => ({
            showQuestionModal: false, 
            isEditing: false, 
            formAction: '', 
            qType: 'mcq',
            formData: {
                id: null, question_text: '', mark: 1, hint: '',
                options: [{text: '', image: null}, {text: '', image: null}, {text: '', image: null}, {text: '', image: null}],
                question_image_path: null, correct_index: 0, truefalse_answer: 1, explanation: ''
            },
            
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    results: { ar: 'النتائج', en: 'Results' },
                    build_exam: { ar: 'بناء الامتحان', en: 'Exam Builder' },
                    questions_count: { ar: 'أسئلة', en: 'Questions' },
                    total_marks: { ar: 'درجة', en: 'Marks' },
                    add_question: { ar: 'إضافة سؤال', en: 'Add Question' },
                    edit: { ar: 'تعديل', en: 'Edit' },
                    delete: { ar: 'حذف', en: 'Delete' },
                    delete_confirm: { ar: 'إزالة السؤال من الامتحان؟', en: 'Remove question from exam?' },
                    question_text: { ar: 'نص السؤال', en: 'Question Text' },
                    hint_available: { ar: 'تلميح متوفر', en: 'Hint Available' },
                    correct: { ar: 'صح', en: 'Correct' },
                    wrong: { ar: 'خطأ', en: 'Wrong' },
                    no_questions_yet: { ar: 'لا توجد أسئلة بعد', en: 'No questions yet' },
                    start_adding: { ar: 'اضغط على \'إضافة سؤال\' للبدء', en: 'Click \'Add Question\' to start' },
                    exam_settings: { ar: 'إعدادات الامتحان', en: 'Exam Settings' },
                    title: { ar: 'العنوان', en: 'Title' },
                    course: { ar: 'الكورس', en: 'Course' },
                    duration_mins: { ar: 'المدة (د)', en: 'Duration (m)' },
                    pass_percentage: { ar: 'النجاح (%)', en: 'Pass (%)' },
                    save_settings: { ar: 'حفظ الإعدادات', en: 'Save Settings' },
                    question_bank: { ar: 'من بنك الأسئلة', en: 'From Question Bank' },
                    no_bank_questions: { ar: 'لا توجد أسئلة متاحة في البنك.', en: 'No questions in bank.' },
                    edit_question: { ar: 'تعديل السؤال', en: 'Edit Question' },
                    new_question: { ar: 'إضافة سؤال جديد', en: 'Add New Question' },
                    choose_mcq: { ar: 'اختر متعدد (MCQ)', en: 'Multiple Choice (MCQ)' },
                    choose_tf: { ar: 'صواب/خطأ', en: 'True/False' },
                    write_question: { ar: 'اكتب السؤال هنا...', en: 'Write question here...' },
                    question_image: { ar: 'صورة السؤال', en: 'Question Image' },
                    current_image: { ar: 'الصورة الحالية', en: 'Current Image' },
                    mark: { ar: 'الدرجة', en: 'Mark' },
                    hint_label: { ar: 'تلميح (يظهر للطالب عند الحاجة)', en: 'Hint (Visible to student if needed)' },
                    hint_placeholder: { ar: 'مثال: تذكر قانون نيوتن الثاني...', en: 'Ex: Remember Newton\'s second law...' },
                    options_label: { ar: 'الخيارات (حدد الإجابة الصحيحة)', en: 'Options (Select correct answer)' },
                    option_text: { ar: 'نص الخيار', en: 'Option Text' },
                    correct_answer: { ar: 'الإجابة الصحيحة', en: 'Correct Answer' },
                    save_changes: { ar: 'حفظ التغييرات', en: 'Save Changes' }
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },
            
            openAddModal() {
                this.isEditing = false;
                this.formAction = '{{ route('teacher.exams.questions.store', $exam) }}';
                this.qType = 'mcq';
                this.formData = {
                    id: null, question_text: '', mark: 1, hint: '',
                    options: [{text: '', image: null}, {text: '', image: null}, {text: '', image: null}, {text: '', image: null}],
                    question_image_path: null, correct_index: 0, truefalse_answer: 1, explanation: ''
                };
                this.showQuestionModal = true;
            },

            openEditModal(q) {
                this.isEditing = true;
                const updateUrl = '{{ route("teacher.exams.questions.update", ["exam" => $exam->id, "question" => ":id"]) }}';
                this.formAction = updateUrl.replace(':id', q.id);

                this.qType = q.type;
                
                let opts = [{}, {}, {}, {}];
                if(q.type === 'mcq' && Array.isArray(q.options)) {
                    opts = q.options; 
                    while(opts.length < 4) opts.push({text: '', image: null});
                }

                this.formData = {
                    id: q.id, question_text: q.question_text,
                    mark: q.pivot ? q.pivot.mark : q.default_mark,
                    hint: q.hint, question_image_path: q.question_image_path,
                    explanation: q.explanation, options: opts,
                    truefalse_answer: (q.type === 'truefalse' && q.options) ? q.options.correct_value : 1,
                    correct_index: (q.type === 'mcq' && q.options) ? q.options.findIndex(o => o.is_correct) : 0
                };
                this.showQuestionModal = true;
            }
        }));
    });
</script>
@endsection