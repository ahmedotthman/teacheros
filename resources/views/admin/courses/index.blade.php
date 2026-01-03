@extends('layouts.admin')
@section('title', 'إدارة المناهج')

@section('content')
<!-- FONTS & ICONS -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* --- CORE SPACE THEME --- */
    :root {
        --space-dark: #0f172a;
        --path-color: #334155;
        --neon-emerald: #10b981;
    }

    .admin-wrapper {
        font-family: 'Cairo', sans-serif;
        min-height: 100vh;
        background-color: var(--space-dark);
        background-image: 
            radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 25%),
            radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.1) 0%, transparent 25%);
        background-attachment: fixed;
        color: white;
        overflow-x: hidden;
    }
    
    .course-card {
        background: #1e293b; /* Darker slate for the card background */
        border: 1px solid #334155;
        transition: all 0.2s;
    }

    .course-card:hover {
        border-color: var(--neon-emerald);
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.2);
    }
    
    /* Modal styles to match theme */
    .modal-content {
        background: #1e293b;
        border: 2px solid #334155;
    }
    
    .modal-input {
        background: #0f172a;
        border: 1px solid #334155;
        color: white;
        transition: border-color 0.2s;
    }

    .modal-input:focus {
        border-color: var(--neon-emerald);
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }
</style>

<div class="admin-wrapper p-8 h-full overflow-y-auto">
    
    <!-- Header -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 leading-tight">
                المناهج الدراسية
            </h2>
            <p class="text-slate-400 font-medium text-sm">إدارة المحتوى التعليمي والكورسات ({{ $courses->total() }})</p>
        </div>
        <button onclick="document.getElementById('createCourseModal').classList.remove('hidden')" 
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all transform hover:-translate-y-1 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> إضافة كورس جديد
        </button>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="course-card group rounded-2xl overflow-hidden hover:shadow-2xl flex flex-col h-full relative">
                
                <!-- Status Badge -->
                <div class="absolute top-4 left-4 z-10">
                    @if($course->status == 'published')
                        <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-bold px-2 py-1 rounded-lg border border-emerald-500/30 backdrop-blur-sm">منشور</span>
                    @elseif($course->status == 'draft')
                        <span class="bg-slate-500/20 text-slate-300 text-[10px] font-bold px-2 py-1 rounded-lg border border-slate-500/30 backdrop-blur-sm">مسودة</span>
                    @else
                        <span class="bg-amber-500/20 text-amber-300 text-[10px] font-bold px-2 py-1 rounded-lg border border-amber-500/30 backdrop-blur-sm">مؤرشف</span>
                    @endif
                </div>

                <!-- Thumbnail -->
                <div class="h-48 bg-slate-900 relative overflow-hidden group-hover:opacity-90 transition-opacity">
                    @if($course->thumbnail)
                        {{-- FIX: Use asset() directly on the stored public path (e.g., course_thumbnails/...) --}}
                        <img src="{{ asset($course->thumbnail) }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900">
                            <i class="fa-solid fa-layer-group text-4xl text-slate-700 group-hover:text-emerald-500/50 transition-colors"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-80"></div>
                </div>

                <!-- Content -->
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-white mb-2 leading-tight group-hover:text-emerald-400 transition-colors">{{ $course->title }}</h3>
                    <p class="text-xs text-slate-400 font-bold uppercase mb-4">{{ $course->level }}</p>
                    
                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-700/50">
                        <div class="flex items-center gap-4 text-xs text-slate-400 font-medium">
                            <span class="flex items-center gap-1"><i class="fa-solid fa-book-open text-emerald-500"></i> {{ $course->chapters_count }} فصول</span>
                            <span class="flex items-center gap-1"><i class="fa-solid fa-coins text-yellow-500"></i> {{ $course->price }} EGP</span>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <a href="{{ route('admin.courses.curriculum', $course) }}" class="absolute inset-0 z-20"></a>
            </div>
        @empty
            <div class="col-span-full py-20 text-center border-2 border-dashed border-slate-700 rounded-3xl course-card">
                <i class="fa-solid fa-box-open text-5xl text-slate-600 mb-4 block"></i>
                <p class="text-slate-400 font-bold text-lg">لا توجد كورسات حالياً</p>
                <button onclick="document.getElementById('createCourseModal').classList.remove('hidden')" class="text-emerald-500 text-sm font-bold mt-2 hover:underline">أضف أول كورس</button>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $courses->links() }}
    </div>

    <!-- Create Modal -->
    <div id="createCourseModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm" onclick="this.parentElement.classList.add('hidden')"></div>
        <div class="modal-content w-full max-w-lg rounded-2xl shadow-2xl relative z-10 overflow-hidden">
            <div class="p-6 border-b border-slate-700 bg-slate-800/50">
                <h3 class="text-xl font-bold text-white">إنشاء كورس جديد</h3>
            </div>
            <form action="{{ route('admin.courses.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">عنوان الكورس</label>
                    <input type="text" name="title" class="modal-input w-full rounded-lg px-4 py-2 text-white focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">المرحلة الدراسية</label>
                    <input type="text" name="level" class="modal-input w-full rounded-lg px-4 py-2 text-white focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">السعر (جنية)</label>
                    <input type="number" name="price" class="modal-input w-full rounded-lg px-4 py-2 text-white focus:outline-none" required>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('createCourseModal').classList.add('hidden')" class="text-slate-400 font-bold text-sm px-4 py-2 hover:text-white">إلغاء</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg font-bold text-sm shadow-lg">إنشاء وبدء التعديل</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection