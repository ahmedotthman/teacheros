@extends('layouts.admin')
@section('title', 'Create Exam | إنشاء امتحان')

@section('content')
<style>
    :root {
        --deep-space: #0f172a;
        --glass-bg: rgba(30, 41, 59, 0.6);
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
    .glass-panel {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 1.5rem;
        padding: 2rem;
    }
    .glass-input {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        width: 100%;
        transition: all 0.2s;
    }
    .glass-input:focus { border-color: #10b981; outline: none; }
    .glass-select { background-color: #0f172a; } 
    [lang="ar"] { font-family: 'Cairo', sans-serif; }
    [lang="en"] { font-family: 'Fredoka', sans-serif; }
</style>

<div class="page-wrapper" x-data="{
    get locale() { return localStorage.getItem('app_locale') || 'ar'; },
    get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
    t(key) {
        const dict = {
            new_exam_setup: { ar: 'إعداد اختبار جديد', en: 'New Exam Setup' },
            cancel_return: { ar: 'إلغاء والعودة', en: 'Cancel & Return' },
            exam_title: { ar: 'عنوان الامتحان', en: 'Exam Title' },
            exam_title_ph: { ar: 'مثال: الاختبار النهائي...', en: 'Ex: Final Exam...' },
            related_course: { ar: 'الكورس التابع له', en: 'Related Course' },
            pass_percentage: { ar: 'نسبة النجاح %', en: 'Pass Percentage %' },
            duration_min: { ar: 'المدة الزمنية (بالدقائق)', en: 'Duration (Minutes)' },
            unlimited_hint: { ar: 'ضع 0 لوقت مفتوح', en: 'Set 0 for unlimited time' },
            create_start: { ar: 'إنشاء وبدء إضافة الأسئلة', en: 'Create & Start Adding Questions' },
        };
        return dict[key][this.locale] || dict[key]['ar'];
    }
}" :dir="dir" :lang="locale">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-black text-white" x-text="t('new_exam_setup')"></h2>
            <a href="{{ route('teacher.exams.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors" x-text="t('cancel_return')"></a>
        </div>

        <form action="{{ route('teacher.exams.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Basic Info Card -->
            <div class="glass-panel">
                <div class="grid grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('exam_title')"></label>
                        <input type="text" name="title" class="glass-input" :placeholder="t('exam_title_ph')" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('related_course')"></label>
                        <select name="course_id" class="glass-input glass-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('pass_percentage')"></label>
                        <input type="number" name="pass_percentage" class="glass-input" value="50" min="1" max="100">
                    </div>
                    
                    <!-- DURATION INPUT -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('duration_min')"></label>
                        <input type="number" name="duration_minutes" class="glass-input" value="30" min="0">
                        <p class="text-[10px] text-slate-500 mt-1" x-text="t('unlimited_hint')"></p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all transform hover:-translate-y-1" x-text="t('create_start')"></button>
            </div>
        </form>
    </div>
</div>
@endsection