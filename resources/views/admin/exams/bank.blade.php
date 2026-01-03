@extends('layouts.admin')
@section('title', 'بنك الأسئلة')

@section('content')
<div class="p-8 h-full overflow-y-auto" x-data="{ 
    questionTypes: [
        { id: 'mcq', label: 'اختيار من متعدد', icon: 'fa-list-ul', cat: 'قياسي' },
        { id: 'truefalse', label: 'صح أم خطأ', icon: 'fa-check', cat: 'قياسي' },
        { id: 'short', label: 'إجابة قصيرة', icon: 'fa-font', cat: 'قياسي' },
        { id: 'essay', label: 'مقال', icon: 'fa-paragraph', cat: 'قياسي' },
    ],
    showNewQuestionModal: false,
    selectedType: 'mcq',
    mcqOptions: [{ text: '', image: null, is_correct: false }, { text: '', image: null, is_correct: false }]
}">

    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 leading-tight">بنك الأسئلة المركزي</h2>
            <p class="text-slate-400 font-medium text-sm">مستودع الأسئلة الشامل ({{ $questions->total() }})</p>
        </div>
        <button @click="showNewQuestionModal = true" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> إضافة سؤال جديد
        </button>
    </div>

    <!-- Questions List -->
    <div class="space-y-4">
        @forelse($questions as $question)
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-5 hover:border-emerald-500/30 transition-all group">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex gap-2">
                        <span class="text-[10px] font-bold text-slate-300 bg-slate-700 px-2 py-1 rounded uppercase tracking-wider">{{ $question->type }}</span>
                        <span class="text-[10px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded border border-emerald-500/20">{{ $question->default_mark }} درجة</span>
                    </div>
                    <button class="text-slate-500 hover:text-white transition-colors"><i class="fa-solid fa-pen"></i></button>
                </div>
                <p class="text-white font-bold leading-relaxed text-sm">{{ $question->question_text }}</p>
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
                <p class="text-slate-400 font-bold">لا توجد أسئلة في البنك حتى الآن.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $questions->links() }}
    </div>
    
    <!-- MODAL: Create New Question -->
    <div x-show="showNewQuestionModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm" @click="showNewQuestionModal = false"></div>
        <div class="bg-slate-800 w-full max-w-5xl h-[90vh] rounded-3xl overflow-hidden relative z-10 flex flex-col shadow-2xl border border-slate-700">
            
            <div class="bg-slate-900/50 p-6 border-b border-slate-700 flex justify-between items-center">
                <h2 class="text-xl font-black text-white">إضافة سؤال جديد</h2>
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
                                <h4 class="font-bold text-white text-sm" x-text="q.label"></h4>
                                <span class="text-[10px] text-slate-400" x-text="q.cat"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <form action="{{ route('admin.questions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="type" :value="selectedType">
                    
                    <div class="space-y-4 p-6 border border-slate-700 rounded-xl bg-slate-900/30">
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">نص السؤال <span class="text-emerald-500">*</span></label>
                            <textarea name="question_text" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-24" placeholder="اكتب نص السؤال هنا..." required></textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2">صورة توضيحية (اختياري)</label>
                                <input type="file" name="question_image" class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-700 file:text-slate-300 hover:file:bg-slate-600">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2">العلامة (الدرجة)</label>
                                <input type="number" name="default_mark" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-2 text-sm text-white focus:border-emerald-500 focus:outline-none" value="1" min="1">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">الشرح / التغذية الراجعة</label>
                            <textarea name="explanation" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white focus:border-emerald-500 focus:outline-none h-20" placeholder="يظهر للطالب بعد الحل..."></textarea>
                        </div>
                    </div>

                    <hr class="border-slate-700">

                    <!-- MCQ Options -->
                    <div x-show="selectedType === 'mcq'" class="space-y-4">
                        <h4 class="font-bold text-white text-sm">خيارات الإجابة</h4>
                        <div class="space-y-3">
                            <template x-for="(option, index) in mcqOptions" :key="index">
                                <div class="flex items-start gap-3 p-3 border border-slate-700 rounded-lg bg-slate-800/50">
                                    <div class="pt-2">
                                        <input type="radio" :name="'correct_index'" :value="index" 
                                            @click="mcqOptions = mcqOptions.map((o, i) => i === index ? { ...o, is_correct: true } : { ...o, is_correct: false })"
                                            class="w-4 h-4 text-emerald-500 bg-slate-700 border-slate-600 focus:ring-emerald-500 cursor-pointer" :checked="option.is_correct" required>
                                    </div>
                                    <div class="flex-1 space-y-2">
                                        <input type="text" :name="'options_text[' + index + ']'" x-model="mcqOptions[index].text" class="w-full bg-slate-900 border border-slate-600 rounded-md p-2 text-xs text-white focus:border-emerald-500 focus:outline-none" placeholder="نص الخيار" required>
                                        <input type="file" :name="'options_image[' + index + ']'" class="text-xs text-slate-500">
                                    </div>
                                    <button type="button" @click="mcqOptions.splice(index, 1)" class="text-slate-500 hover:text-red-500 pt-2" x-show="mcqOptions.length > 2">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="mcqOptions.push({ text: '', image: null, is_correct: false })" class="text-emerald-400 text-xs font-bold hover:text-emerald-300 flex items-center gap-2">
                                <i class="fa-solid fa-plus"></i> إضافة خيار آخر
                            </button>
                        </div>
                    </div>

                    <!-- True/False -->
                    <div x-show="selectedType === 'truefalse'" class="space-y-4">
                        <div class="flex gap-4 p-4 border border-slate-700 rounded-lg bg-slate-800/50">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-300 cursor-pointer">
                                <input type="radio" name="truefalse_answer" value="true" class="text-emerald-500 bg-slate-700 border-slate-600" checked> <span>صح (True)</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-300 cursor-pointer">
                                <input type="radio" name="truefalse_answer" value="false" class="text-emerald-500 bg-slate-700 border-slate-600"> <span>خطأ (False)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Essay -->
                    <div x-show="selectedType === 'essay'" class="space-y-4">
                         <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">الإجابة النموذجية</label>
                            <textarea name="essay_model_answer" class="w-full bg-slate-800 border border-slate-600 rounded-lg p-3 text-sm text-white h-24 focus:border-emerald-500 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-slate-700">
                        <button type="button" @click="showNewQuestionModal = false" class="text-slate-400 font-bold px-6 py-2 ml-2 text-sm hover:text-white">إلغاء</button>
                        <button type="submit" class="bg-emerald-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-emerald-500 shadow-lg shadow-emerald-500/20 text-sm">
                            حفظ السؤال
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection