@extends('layouts.admin')
@section('title', 'إنشاء امتحان')

@section('content')
<!-- Fonts & Styles Reuse -->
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
        font-family: 'Cairo', sans-serif;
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
    .glass-select { background-color: #0f172a; } /* Fix dropdown bg */
    .tab-btn {
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: bold;
        font-size: 0.85rem;
        color: #94a3b8;
        transition: all 0.2s;
    }
    .tab-btn.active {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
</style>

<div class="page-wrapper" x-data="{ tab: 'timing' }">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-black text-white">إعداد اختبار جديد</h2>
            <a href="{{ route('admin.exams.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors">إلغاء والعودة</a>
        </div>

        <form action="{{ route('admin.exams.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Basic Info Card -->
            <div class="glass-panel">
                <div class="grid grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-400 mb-2">عنوان الامتحان</label>
                        <input type="text" name="title" class="glass-input" placeholder="مثال: الاختبار النهائي..." required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2">الكورس التابع له</label>
                        <select name="course_id" class="glass-input glass-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-2">نسبة النجاح %</label>
                        <input type="number" name="pass_percentage" class="glass-input" value="50" min="1" max="100">
                    </div>
                </div>
            </div>

            <!-- Tabs Panel -->
            <div class="glass-panel p-0 overflow-hidden">
                <div class="flex border-b border-white/5 bg-black/20 p-2 gap-2">
                    <button type="button" @click="tab = 'timing'" :class="tab === 'timing' ? 'active' : ''" class="tab-btn">التوقيت</button>
                    <button type="button" @click="tab = 'security'" :class="tab === 'security' ? 'active' : ''" class="tab-btn">الأمان</button>
                    <button type="button" @click="tab = 'behavior'" :class="tab === 'behavior' ? 'active' : ''" class="tab-btn">السلوك</button>
                </div>

                <div class="p-8 min-h-[250px]">
                    <!-- Timing -->
                    <div x-show="tab === 'timing'" class="space-y-6 animate-fade-in">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2">تاريخ الفتح</label>
                                <input type="datetime-local" name="timing[open]" class="glass-input text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-2">تاريخ الإغلاق</label>
                                <input type="datetime-local" name="timing[close]" class="glass-input text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 mb-2">المدة الزمنية (بالدقائق)</label>
                            <input type="number" name="duration_minutes" class="glass-input w-32" value="60">
                        </div>
                    </div>

                    <!-- Security -->
                    <div x-show="tab === 'security'" class="space-y-6 animate-fade-in">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 mb-2">كلمة المرور (اختياري)</label>
                            <input type="text" name="security[password]" class="glass-input">
                        </div>
                        <div class="bg-indigo-500/10 border border-indigo-500/20 p-4 rounded-xl">
                            <label class="block text-xs font-bold text-indigo-300 mb-2">Safe Exam Browser Key</label>
                            <input type="text" name="security[seb_key]" class="glass-input border-indigo-500/30 focus:border-indigo-400" placeholder="أدخل مفتاح SEB">
                        </div>
                    </div>

                    <!-- Behavior -->
                    <div x-show="tab === 'behavior'" class="space-y-4 animate-fade-in">
                        <label class="flex items-center gap-3 p-4 bg-white/5 rounded-xl cursor-pointer hover:bg-white/10 transition">
                            <input type="checkbox" name="behavior[shuffle]" value="1" checked class="rounded bg-slate-800 border-slate-600 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                            <span class="text-sm font-bold text-slate-300">خلط الأسئلة عشوائياً</span>
                        </label>
                        <label class="flex items-center gap-3 p-4 bg-white/5 rounded-xl cursor-pointer hover:bg-white/10 transition">
                            <input type="checkbox" name="review[show_correct]" value="1" class="rounded bg-slate-800 border-slate-600 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                            <span class="text-sm font-bold text-slate-300">إظهار الإجابات الصحيحة بعد التسليم</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all transform hover:-translate-y-1">
                    إنشاء وبدء إضافة الأسئلة
                </button>
            </div>
        </form>
    </div>
</div>
@endsection