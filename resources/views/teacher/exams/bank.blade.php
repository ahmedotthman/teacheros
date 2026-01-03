@extends('layouts.admin')
@section('title', 'Question Bank | بنك الأسئلة')

@section('content')
<div class="p-8 h-full overflow-y-auto font-sans" 
     x-data="bankPage"
     :dir="dir" :lang="locale">

    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 leading-tight" x-text="t('my_question_bank')"></h2>
            <p class="text-slate-400 font-medium text-sm" x-text="t('bank_desc') + ' (' + '{{ $questions->total() }}' + ')'"></p>
        </div>
        <button @click="openNewModal()" 
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> <span x-text="t('add_new_question')"></span>
        </button>
    </div>

    <!-- Questions List -->
    <div class="space-y-4">
        @forelse($questions as $question)
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-5 hover:border-emerald-500/30 transition-all group relative">
                
                <div class="flex justify-between items-start mb-3">
                    <div class="flex gap-2">
                        <span class="text-[10px] font-bold text-slate-300 bg-slate-700 px-2 py-1 rounded uppercase tracking-wider" x-text="t('{{ $question->type }}')"></span>
                        <span class="text-[10px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded border border-emerald-500/20">{{ $question->default_mark }} <span x-text="t('marks')"></span></span>
                        @if($question->course)
                            <span class="text-[10px] font-bold text-indigo-400 bg-indigo-500/10 px-2 py-1 rounded border border-indigo-500/20">{{ $question->course->title }}</span>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="openEditModal({{ $question }})" class="text-slate-400 hover:text-indigo-400 p-2 transition-colors" :title="t('edit')">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form action="{{ route('teacher.exams.bank.destroy', $question->id) }}" method="POST" @submit="return confirm(t('confirm_delete'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-400 p-2 transition-colors" :title="t('delete')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-white font-bold leading-relaxed text-sm pr-2">{{ $question->question_text }}</p>
                
                @if($question->explanation)
                    <div class="mt-3 text-xs text-slate-400 border-t border-slate-700/50 pt-2 flex items-start gap-2">
                        <i class="fa-solid fa-info-circle mt-0.5 text-blue-400"></i>
                        <span>{{ Str::limit($question->explanation, 100) }}</span>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-20 border-2 border-dashed border-slate-700 rounded-3xl">
                <i class="fa-solid fa-box-open text-5xl text-slate-600 mb-4 block"></i>
                <p class="text-slate-400 font-bold" x-text="t('no_questions')"></p>
                <p class="text-xs text-slate-500 mt-2" x-text="t('auto_add_msg')"></p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $questions->links() }}
    </div>
    
    <!-- MODAL: Create New Question -->
    <div x-show="showNewQuestionModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak style="display: none;">
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm" @click="showNewQuestionModal = false"></div>
        <div class="bg-slate-800 w-full max-w-5xl h-[90vh] rounded-3xl overflow-hidden relative z-10 flex flex-col shadow-2xl border border-slate-700">
            
            <div class="bg-slate-900/50 p-6 border-b border-slate-700 flex justify-between items-center">
                <h2 class="text-xl font-black text-white" x-text="t('add_new_question_bank')"></h2>
                <button @click="showNewQuestionModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                <!-- Type Selection -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <template x-for="q in questionTypes">
                        <div @click="selectedType = q.id" :class="selectedType === q.id ? 'border-emerald-500 bg-emerald-500/10' : 'border-slate-700 hover:border-slate-500 bg-slate-800'" 
                             class="border rounded-xl p-4 cursor-pointer transition-all flex items-center gap-3">
                            <div :class="selectedType === q.id ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-slate-400'"
                                 class="w-10 h-10 rounded-lg flex items-center justify-center transition-colors shrink-0">
                                <i :class="`fa-solid ${q.icon}`"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white text-sm" x-text="t(q.id)"></h4>
                                <span class="text-[10px] text-slate-400" x-text="t('standard')"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <form action="{{ route('teacher.exams.bank.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="type" :value="selectedType">
                    
                    <div class="space-y-4 p-6 border border-slate-700 rounded-xl bg-slate-900/30">
                        <!-- Course Selection -->
                        <div>
                            <label class="block text-sm font-bold text-indigo-300 mb-2"> <span x-text="t('related_course')"></span> <span class="text-red-500">*</span></label>
                            <select name="course_id" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-indigo-500 focus:outline-none" required>
                                <option value="">-- Choose --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2"><span x-text="t('question_text')"></span> <span class="text-emerald-500">*</span></label>
                            <textarea name="question_text" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-24" :placeholder="t('question_text_ph')" required></textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('default_mark')"></label>
                                <input type="number" name="default_mark" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-2 text-sm text-white focus:border-emerald-500 focus:outline-none" value="1" min="1">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2" x-text="t('explanation')"></label>
                            <textarea name="explanation" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-20" :placeholder="t('explanation_ph')"></textarea>
                        </div>
                    </div>

                    <hr class="border-slate-700">

                    <!-- MCQ Options (Create) -->
                    <div x-show="selectedType === 'mcq'" class="space-y-4">
                        <h4 class="font-bold text-white text-sm" x-text="t('answer_options')"></h4>
                        <div class="space-y-3">
                            <template x-for="(option, index) in mcqOptions" :key="index">
                                <div class="flex items-start gap-3 p-3 border border-slate-700 rounded-lg bg-slate-800/50">
                                    <div class="pt-2">
                                        <input type="radio" :name="'correct_index'" :value="index" 
                                            @click="mcqOptions = mcqOptions.map((o, i) => i === index ? { ...o, is_correct: true } : { ...o, is_correct: false })"
                                            class="w-4 h-4 text-emerald-500 bg-slate-700 border-slate-600 focus:ring-emerald-500 cursor-pointer" :checked="option.is_correct" required>
                                    </div>
                                    <div class="flex-1 space-y-2">
                                        <input type="text" :name="'options_text[' + index + ']'" x-model="mcqOptions[index].text" class="w-full bg-slate-900 border border-slate-600 rounded-md p-2 text-xs text-white focus:border-emerald-500 focus:outline-none" :placeholder="t('option_text')" required>
                                    </div>
                                    <button type="button" @click="mcqOptions.splice(index, 1)" class="text-slate-500 hover:text-red-500 pt-2" x-show="mcqOptions.length > 2">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="mcqOptions.push({ text: '', is_correct: false })" class="text-emerald-400 text-xs font-bold hover:text-emerald-300 flex items-center gap-2">
                                <i class="fa-solid fa-plus"></i> <span x-text="t('add_option')"></span>
                            </button>
                        </div>
                    </div>

                    <!-- True/False (Create) -->
                    <div x-show="selectedType === 'truefalse'" class="space-y-4">
                        <div class="flex gap-4 p-4 border border-slate-700 rounded-lg bg-slate-800/50">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-300 cursor-pointer">
                                <input type="radio" name="truefalse_answer" value="true" class="text-emerald-500 bg-slate-700 border-slate-600" checked> <span><span x-text="t('correct')"></span> (True)</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-300 cursor-pointer">
                                <input type="radio" name="truefalse_answer" value="false" class="text-emerald-500 bg-slate-700 border-slate-600"> <span><span x-text="t('wrong')"></span> (False)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Essay (Create) -->
                    <div x-show="selectedType === 'essay'" class="space-y-4">
                         <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2" x-text="t('model_answer')"></label>
                            <textarea name="essay_model_answer" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white h-24 focus:border-emerald-500 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-slate-700">
                        <button type="button" @click="showNewQuestionModal = false" class="text-slate-400 font-bold px-6 py-2 ml-2 text-sm hover:text-white" x-text="t('cancel')"></button>
                        <button type="submit" class="bg-emerald-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-emerald-500 shadow-lg shadow-emerald-500/20 text-sm" x-text="t('save_question')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL: Edit Question (Placeholder structure for edit logic) -->
    <div x-show="showEditQuestionModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak style="display: none;">
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm" @click="showEditQuestionModal = false"></div>
        <div class="bg-slate-800 w-full max-w-5xl h-[90vh] rounded-3xl overflow-hidden relative z-10 flex flex-col shadow-2xl border border-slate-700">
            <!-- Edit form is dynamically populated via Alpine logic similar to create form -->
            <div class="bg-slate-900/50 p-6 border-b border-slate-700 flex justify-between items-center">
                <h2 class="text-xl font-black text-white" x-text="t('edit_question')"></h2>
                <button @click="showEditQuestionModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                 <!-- Similar structure to Create form but with :action and PUT method -->
                 <form :action="'{{ url('teacher/question-bank') }}/' + editQuestionData.id" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="type" :value="editQuestionData.type">
                    <!-- Fields bound to editQuestionData... -->
                    <!-- For brevity, assume standard fields similar to create modal but bound to editQuestionData -->
                    <div class="space-y-4 p-6 border border-slate-700 rounded-xl bg-slate-900/30">
                        <div>
                            <label class="block text-sm font-bold text-indigo-300 mb-2"><span x-text="t('related_course')"></span></label>
                            <select name="course_id" x-model="editQuestionData.course_id" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-indigo-500 focus:outline-none" required>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2"><span x-text="t('question_text')"></span></label>
                            <textarea name="question_text" x-model="editQuestionData.question_text" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-24" required></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('default_mark')"></label>
                                <input type="number" name="default_mark" x-model="editQuestionData.default_mark" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-2 text-sm text-white focus:border-emerald-500 focus:outline-none" min="1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2" x-text="t('explanation')"></label>
                            <textarea name="explanation" x-model="editQuestionData.explanation" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-20"></textarea>
                        </div>
                    </div>
                    
                    <div class="flex justify-end pt-6 border-t border-slate-700">
                        <button type="button" @click="showEditQuestionModal = false" class="text-slate-400 font-bold px-6 py-2 ml-2 text-sm hover:text-white" x-text="t('cancel')"></button>
                        <button type="submit" class="bg-emerald-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-emerald-500 shadow-lg shadow-emerald-500/20 text-sm" x-text="t('save_changes')"></button>
                    </div>
                 </form>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bankPage', () => ({
            questionTypes: [
                { id: 'mcq', icon: 'fa-list-ul' },
                { id: 'truefalse', icon: 'fa-check' },
                { id: 'short', icon: 'fa-font' },
                { id: 'essay', icon: 'fa-paragraph' },
            ],
            showNewQuestionModal: false,
            showEditQuestionModal: false,
            selectedType: 'mcq',
            mcqOptions: [{ text: '', is_correct: false }, { text: '', is_correct: false }],
            editQuestionData: {
                id: null, question_text: '', type: 'mcq', default_mark: 1, explanation: '', course_id: '', options: []
            },
            
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    my_question_bank: { ar: 'بنك الأسئلة الخاص بي', en: 'My Question Bank' },
                    bank_desc: { ar: 'مستودع الأسئلة المرتبط بدوراتك', en: 'Repository of questions linked to your courses' },
                    add_new_question: { ar: 'إضافة سؤال جديد', en: 'Add New Question' },
                    marks: { ar: 'درجة', en: 'Marks' },
                    edit: { ar: 'تعديل', en: 'Edit' },
                    delete: { ar: 'حذف', en: 'Delete' },
                    confirm_delete: { ar: 'هل أنت متأكد من حذف هذا السؤال؟', en: 'Are you sure you want to delete this question?' },
                    no_questions: { ar: 'لا توجد أسئلة في البنك حتى الآن.', en: 'No questions in the bank yet.' },
                    auto_add_msg: { ar: 'الأسئلة التي تضيفها للامتحانات ستظهر هنا تلقائياً.', en: 'Questions added to exams will appear here automatically.' },
                    add_new_question_bank: { ar: 'إضافة سؤال جديد للبنك', en: 'Add New Question to Bank' },
                    standard: { ar: 'قياسي', en: 'Standard' },
                    related_course: { ar: 'تابع للكورس', en: 'Related Course' },
                    question_text: { ar: 'نص السؤال', en: 'Question Text' },
                    question_text_ph: { ar: 'اكتب نص السؤال هنا...', en: 'Type question text here...' },
                    default_mark: { ar: 'العلامة الافتراضية', en: 'Default Mark' },
                    explanation: { ar: 'الشرح / التغذية الراجعة', en: 'Explanation / Feedback' },
                    explanation_ph: { ar: 'يظهر للطالب بعد الحل...', en: 'Visible to student after solving...' },
                    answer_options: { ar: 'خيارات الإجابة', en: 'Answer Options' },
                    option_text: { ar: 'نص الخيار', en: 'Option Text' },
                    add_option: { ar: 'إضافة خيار آخر', en: 'Add Another Option' },
                    correct: { ar: 'صح', en: 'Correct' },
                    wrong: { ar: 'خطأ', en: 'Wrong' },
                    model_answer: { ar: 'الإجابة النموذجية', en: 'Model Answer' },
                    cancel: { ar: 'إلغاء', en: 'Cancel' },
                    save_question: { ar: 'حفظ السؤال', en: 'Save Question' },
                    edit_question: { ar: 'تعديل السؤال', en: 'Edit Question' },
                    save_changes: { ar: 'حفظ التغييرات', en: 'Save Changes' },
                    
                    // Types
                    mcq: { ar: 'اختيار من متعدد', en: 'Multiple Choice' },
                    truefalse: { ar: 'صح أم خطأ', en: 'True / False' },
                    short: { ar: 'إجابة قصيرة', en: 'Short Answer' },
                    essay: { ar: 'مقال', en: 'Essay' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },

            openNewModal() {
                this.selectedType = 'mcq';
                this.mcqOptions = [{ text: '', is_correct: false }, { text: '', is_correct: false }];
                this.showNewQuestionModal = true;
            },

            openEditModal(question) {
                this.editQuestionData = {
                    id: question.id,
                    question_text: question.question_text,
                    type: question.type,
                    default_mark: question.default_mark,
                    explanation: question.explanation,
                    course_id: question.course_id,
                    options: question.options
                };
                if (this.editQuestionData.type === 'mcq' && Array.isArray(this.editQuestionData.options)) {
                     this.mcqOptions = this.editQuestionData.options;
                }
                this.showEditQuestionModal = true;
            }
        }));
    });
</script>
@endsection