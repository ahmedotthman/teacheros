@extends('layouts.admin')
@section('title', 'Exam Manager | إدارة الاختبارات')

@section('content')
<div class="p-8 font-sans" x-data="examsPage" :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white" x-text="t('exams_bank')"></h1>
            <p class="text-slate-400 text-sm mt-1" x-text="t('manage_exams_desc')"></p>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex gap-3">
            <a href="{{ route('teacher.exams.bank') }}" class="bg-slate-800 border border-slate-600 text-slate-300 px-5 py-2.5 rounded-xl font-bold hover:bg-slate-700 hover:text-white transition-colors flex items-center gap-2">
                <i class="fa-solid fa-database"></i> <span x-text="t('question_bank')"></span>
            </a>
            
            <button @click="showCreateModal = true" 
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> <span x-text="t('new_exam')"></span>
            </button>
        </div>
    </div>

    <!-- Exams Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        <table class="w-full text-sm" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4" x-text="t('exam_title')"></th>
                    <th class="px-6 py-4" x-text="t('course')"></th>
                    <th class="px-6 py-4" x-text="t('questions_count')"></th>
                    <th class="px-6 py-4" x-text="t('duration')"></th>
                    <th class="px-6 py-4" x-text="t('actions')"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-sm">
                @forelse($exams as $exam)
                <tr class="hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4 text-white font-bold">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                                <i class="fa-solid fa-file-pen"></i>
                            </div>
                            {{ $exam->title }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-300">{{ $exam->course->title ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-slate-400 font-mono">{{ $exam->questions_count }}</td>
                    <td class="px-6 py-4 text-slate-400">{{ $exam->duration_minutes }} <span x-text="t('min')"></span></td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('teacher.exams.edit', $exam) }}" class="bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20 border border-indigo-500/20 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-pen-to-square"></i> <span x-text="t('edit')"></span>
                        </a>
                        <form action="{{ route('teacher.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">
                        <div class="flex flex-col items-center gap-2">
                            <i class="fa-solid fa-clipboard-question text-3xl opacity-50"></i>
                            <p x-text="t('no_exams')"></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $exams->links() }}
    </div>

    <!-- Create Exam Modal -->
    <div x-show="showCreateModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak style="display: none;">
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-full max-w-md animate-fade-in-up" @click.away="showCreateModal = false">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-white" x-text="t('create_new_exam')"></h2>
                <button @click="showCreateModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-times"></i></button>
            </div>
            
            <form action="{{ route('teacher.exams.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('exam_title')"></label>
                    <input type="text" name="title" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" required :placeholder="t('exam_title_ph')">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('course')"></label>
                    <select name="course_id" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" required>
                        <option value="">-- Choose --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('duration_mins')"></label>
                        <input type="number" name="duration_minutes" value="30" min="1" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('pass_percentage')"></label>
                        <input type="number" name="pass_percentage" value="50" min="0" max="100" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20" x-text="t('create_start')"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('examsPage', () => ({
            showCreateModal: false,
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    exams_bank: { ar: 'الاختبارات وبنك الأسئلة', en: 'Exams & Question Bank' },
                    manage_exams_desc: { ar: 'إنشاء وإدارة الاختبارات لجميع دوراتك.', en: 'Create and manage exams for all your courses.' },
                    question_bank: { ar: 'بنك الأسئلة', en: 'Question Bank' },
                    new_exam: { ar: 'اختبار جديد', en: 'New Exam' },
                    exam_title: { ar: 'عنوان الامتحان', en: 'Exam Title' },
                    course: { ar: 'الكورس التابع له', en: 'Related Course' },
                    questions_count: { ar: 'عدد الأسئلة', en: 'Questions Count' },
                    duration: { ar: 'المدة', en: 'Duration' },
                    actions: { ar: 'إجراءات', en: 'Actions' },
                    min: { ar: 'دقيقة', en: 'min' },
                    edit: { ar: 'تعديل', en: 'Edit' },
                    no_exams: { ar: 'لا توجد اختبارات مضافة بعد.', en: 'No exams added yet.' },
                    create_new_exam: { ar: 'إنشاء امتحان جديد', en: 'Create New Exam' },
                    exam_title_ph: { ar: 'مثال: اختبار منتصف الفصل...', en: 'Ex: Midterm Exam...' },
                    duration_mins: { ar: 'المدة (دقائق)', en: 'Duration (Minutes)' },
                    pass_percentage: { ar: 'درجة النجاح (%)', en: 'Pass Score (%)' },
                    create_start: { ar: 'إنشاء والانتقال للأسئلة', en: 'Create & Add Questions' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            }
        }));
    });
</script>
@endsection