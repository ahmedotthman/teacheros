@extends('layouts.admin')
@section('title', 'منشئ المنهج: ' . $course->title)

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

<style>
    :root {
        --deep-space: #0f172a;
        --glass-bg: rgba(30, 41, 59, 0.7);
        --glass-border: rgba(255, 255, 255, 0.08);
        --neon-emerald: #10b981;
        --neon-blue: #3b82f6;
    }

    .wizard-wrapper {
        height: 100%;
        background-color: var(--deep-space);
        background-image: 
            radial-gradient(circle at 0% 0%, rgba(16, 185, 129, 0.05) 0%, transparent 40%),
            radial-gradient(circle at 100% 100%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
        font-family: 'Cairo', sans-serif;
        color: white;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* --- SIDEBAR --- */
    .wizard-sidebar {
        background: rgba(15, 23, 42, 0.95);
        border-left: 1px solid var(--glass-border);
        display: flex;
        flex-direction: column;
    }

    .chapter-item {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        transition: all 0.2s;
    }
    .chapter-item:hover { background: rgba(255,255,255,0.06); }

    .lesson-item {
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .lesson-item:hover { background: rgba(255,255,255,0.05); }
    .lesson-item.active {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.3);
        color: var(--neon-emerald);
    }

    /* --- MAIN AREA --- */
    .wizard-main {
        flex: 1;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(20px);
        overflow-y: auto;
    }

    /* --- FORMS --- */
    .glass-input {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        width: 100%;
        transition: all 0.2s;
    }
    .glass-input:focus {
        border-color: var(--neon-emerald);
        outline: none;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }

    .glass-select {
        background-color: rgba(0, 0, 0, 0.3);
        color: white; /* Important for options */
    }
    
    .glass-card {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 1rem;
    }

    .font-tech { font-family: 'Orbitron', sans-serif; letter-spacing: 1px; }

    /* Custom styles for error messages */
    .error-message {
        font-size: 0.65rem;
        color: #f87171;
        margin-top: 0.25rem;
        display: block;
    }
</style>

<div class="wizard-wrapper" 
     x-data="{ 
        showAddChapter: false, 
        showAddLesson: false, 
        activeChapterId: null,
        activeLesson: null, 
        selectLesson(lesson) { this.activeLesson = lesson; this.showAddLesson = false; },
        showSettings() { this.activeLesson = null; this.showAddLesson = false; },
        getAttachmentName(url) { if (!url) return 'لا يوجد'; const parts = url.split('/'); return parts[parts.length - 1]; }
     }">
    
    <!-- Top Nav -->
    <div class="h-16 border-b border-white/10 flex justify-between items-center px-6 shrink-0 bg-[#0f172a]">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.courses.index') }}" class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <div>
                <h1 class="font-bold text-white text-lg leading-none">{{ $course->title }}</h1>
                <p class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider mt-1">انشاء وتعديل الكورس</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1 bg-white/5 rounded-lg border border-white/5">
                <div class="w-2 h-2 rounded-full {{ $course->status === 'published' ? 'bg-emerald-500 shadow-[0_0_10px_#10b981]' : 'bg-amber-500 shadow-[0_0_10px_#f59e0b]' }}"></div>
                <span class="text-xs font-bold text-slate-300 capitalize">{{ $course->status }}</span>
            </div>
            
            <form action="{{ route('admin.courses.update', $course) }}" method="POST">
                @csrf @method('PUT')
                @if($course->status === 'draft')
                    <input type="hidden" name="status" value="published">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-rocket"></i> إطلاق الكورس
                    </button>
                @else
                    <input type="hidden" name="status" value="draft">
                    <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-xs font-bold transition-colors">
                        <i class="fa-solid fa-eye-slash"></i> إخفاء
                    </button>
                @endif
            </form>
        </div>
    </div>

    <div class="flex-1 flex overflow-hidden">
        
        <!-- LEFT: Sidebar Tree -->
        <div class="w-80 wizard-sidebar overflow-hidden flex flex-col">
            
            <!-- Settings Link -->
            <div class="p-4 border-b border-white/5">
                <div @click="showSettings()" 
                     class="flex items-center gap-3 p-3 rounded-xl cursor-pointer font-bold transition-all border border-transparent"
                     :class="!activeLesson && !showAddLesson ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'text-slate-400 hover:bg-white/5 hover:text-white'">
                    <i class="fa-solid fa-sliders"></i>
                    <span>إعدادات الكورس</span>
                </div>
            </div>

            <!-- Chapters List -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
                <div class="flex justify-between items-end mb-2 px-1">
                    <h3 class="font-bold text-slate-500 text-[10px] uppercase tracking-wider">هيكل البيانات</h3>
                    <button @click="showAddChapter = true; activeLesson = null" class="text-emerald-400 text-xs hover:text-emerald-300 font-bold transition-colors">+ فصل جديد</button>
                </div>

                @foreach($course->chapters as $chapter)
                <div class="rounded-xl overflow-hidden chapter-item" x-data="{ open: true }">
                    <div class="p-3 flex items-center justify-between bg-black/20">
                        <div class="flex items-center gap-2 font-bold text-sm text-slate-200 cursor-pointer select-none" @click="open = !open">
                            <i class="fa-solid text-amber-500/80 transition-transform duration-200" :class="open ? 'fa-folder-open' : 'fa-folder'"></i> 
                            {{ $chapter->title }}
                        </div>
                        <button @click="showAddLesson = true; activeChapterId = {{ $chapter->id }}; activeLesson = null" 
                                class="text-[10px] bg-white/5 border border-white/10 px-2 py-1 rounded hover:bg-emerald-500/20 hover:text-emerald-400 hover:border-emerald-500/30 transition-colors">
                            <i class="fa-solid fa-plus"></i> درس
                        </button>
                        <form action="{{ route('admin.chapters.destroy', $chapter) }}" method="POST" onsubmit="return confirm('تأكيد حذف الوحدة؟ سيتم حذف جميع الدروس المرتبطة بها.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="حذف الوحدة" class="text-[10px] bg-red-500/20 border border-red-500/30 px-2 py-1 rounded hover:bg-red-500/30 text-red-300 transition-colors">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                    </div>
                    
                    <div class="space-y-1 p-2 bg-black/10" x-show="open" x-transition>
                        @forelse($chapter->lessons as $lesson)
                        <div @click="selectLesson({{ $lesson }})" 
                             class="lesson-item flex items-center gap-3 text-sm font-medium text-slate-400"
                             :class="activeLesson && activeLesson.id === {{ $lesson->id }} ? 'active' : ''">
                            <i class="fa-solid {{ $lesson->icon }} w-4 text-center opacity-70"></i>
                            <span class="truncate">{{ $lesson->title }}</span>
                        </div>
                        @empty
                        <div class="text-[10px] text-slate-600 italic text-center py-2">فارغ</div>
                        @endforelse
                    </div>
                </div>
                @endforeach

                <!-- Add Chapter Form -->
                <div x-show="showAddChapter" class="p-4 bg-slate-800 border border-emerald-500/30 rounded-xl shadow-lg animate-fade-in-up" @click.away="showAddChapter = false">
                    <form action="{{ route('admin.courses.chapter.store', $course) }}" method="POST">
                        @csrf
                        <label class="block text-xs font-bold text-slate-400 mb-2">اسم الوحدة الجديدة</label>
                        <input type="text" name="title" class="glass-input text-xs mb-3" placeholder="مثال: وحدة الطاقة..." autofocus>
                        @error('title', 'storeChapter')<span class="error-message">{{ $message }}</span>@enderror
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-emerald-600 text-white text-xs py-2 rounded-lg font-bold hover:bg-emerald-500">إضافة</button>
                            <button type="button" @click="showAddChapter = false" class="flex-1 bg-slate-700 text-slate-300 text-xs py-2 rounded-lg font-bold hover:bg-slate-600">إلغاء</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT: Main Content -->
        <div class="wizard-main p-8 custom-scrollbar">
            <div class="max-w-4xl mx-auto">
                
                <!-- 1. COURSE SETTINGS (Default) -->
                <div x-show="!activeLesson && !showAddLesson" class="space-y-6 animate-fade-in">
                    <div class="glass-card p-6">
                        <h2 class="font-bold text-xl text-white mb-6 flex items-center gap-2 pb-4 border-b border-white/5">
                            <i class="fa-solid fa-sliders text-emerald-500"></i> إعدادات الكورس الأساسية
                        </h2>
                        
                        <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-8">
                            @csrf @method('PUT')
                            
                            <!-- CRITICAL FIX: Add hidden status field for validation -->
                            <input type="hidden" name="status" value="{{ $course->status }}">

                            <div class="col-span-8 space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 mb-1">اسم الكورس</label>
                                    <input type="text" name="title" value="{{ old('title', $course->title) }}" class="glass-input" required>
                                    @error('title', 'update')<span class="error-message">{{ $message }}</span>@enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 mb-1">الوصف</label>
                                    <textarea name="description" rows="4" class="glass-input">{{ old('description', $course->description) }}</textarea>
                                    @error('description', 'update')<span class="error-message">{{ $message }}</span>@enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1">المستوى</label>
                                        <input type="text" name="level" value="{{ old('level', $course->level) }}" class="glass-input">
                                        @error('level', 'update')<span class="error-message">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1">السعر</label>
                                        <input type="number" name="price" value="{{ old('price', $course->price) }}" class="glass-input" step="0.01">
                                        @error('price', 'update')<span class="error-message">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            
                            <!-- FIX: Use asset() directly with the stored path -->
                            <div class="col-span-4" x-data="{ photoName: null, photoPreview: '{{ $course->thumbnail ? asset($course->thumbnail) : '' }}' }">
                                <label class="block text-xs font-bold text-slate-400 mb-2">صورة العرض</label>
                                <div class="bg-black/20 border-2 border-dashed border-slate-600 rounded-xl p-4 text-center hover:bg-black/30 transition-colors relative group">
                                    <div class="aspect-video bg-slate-800 rounded-lg overflow-hidden mb-3 relative">
                                        <template x-if="photoPreview"><img :src="photoPreview" class="w-full h-full object-cover"></template>
                                        <template x-if="!photoPreview">
                                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-600">
                                                <i class="fa-regular fa-image text-3xl mb-2"></i>
                                            </div>
                                        </template>
                                    </div>
                                    <input type="file" name="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           @change="const file = $event.target.files[0]; if(file){ const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                                    <span class="text-[10px] text-emerald-500 font-bold block">اضغط للتغيير</span>
                                </div>
                                @error('thumbnail', 'update')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="col-span-12 border-t border-white/5 pt-4 flex justify-end">
                                <button type="submit" class="bg-emerald-600 text-white px-6 py-2.5 rounded-lg font-bold shadow-lg hover:bg-emerald-500 transition-all">حفظ التغييرات</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 2. EDIT LESSON -->
                <div x-show="activeLesson" class="glass-card p-6 animate-fade-in">
                    <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-lg" x-text="activeLesson ? activeLesson.title : ''"></h3>
                                <p class="text-xs text-slate-400">تعديل البيانات</p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <!-- Note: Lesson deletion should be handled via a custom modal instead of window.confirm for better UX -->
                             <form :action="'{{ url('admin/lessons') }}/' + activeLesson.id" method="POST" onsubmit="return confirm('تأكيد الحذف؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500/10 text-red-400 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-500/20 transition-colors border border-red-500/20">حذف</button>
                            </form>
                        </div>
                    </div>

                    <form :action="'{{ route('admin.lessons.update', ['lesson' => ':lessonId']) }}'.replace(':lessonId', activeLesson.id)" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf @method('PUT')
                        
                        <!-- CRITICAL FIX: Add hidden type field so controller can check the lesson type -->
                        <input type="hidden" name="type" :value="activeLesson.type">

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">العنوان</label>
                                <input type="text" name="title" class="glass-input" x-model="activeLesson.title" required>
                                @error('title', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">النوع</label>
                                <input type="text" class="glass-input text-slate-500 cursor-not-allowed" :value="activeLesson.type" disabled>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-400 mb-1">مدة الدرس (بالدقائق)</label>
                                <input type="number" name="duration_minutes" class="glass-input" x-model="activeLesson.duration_minutes">
                                @error('duration_minutes', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <!-- Video Specifics -->
                        <div x-show="activeLesson.type === 'video'" class="bg-black/20 p-4 rounded-xl border border-white/5 space-y-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">المصدر</label>
                                    <select name="provider" class="glass-input glass-select text-sm" x-model="activeLesson.provider">
                                        <option value="youtube">YouTube</option>
                                        <option value="bunny">BunnyCDN</option>
                                        <option value="vimeo">Vimeo</option>
                                    </select>
                                    @error('provider', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">ID</label>
                                    <input type="text" name="video_id" class="glass-input font-mono" x-model="activeLesson.video_id">
                                    @error('video_id', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <!-- PDF/Attachment Specifics -->
                        <div x-show="activeLesson.type === 'pdf'" class="bg-black/20 p-4 rounded-xl border border-white/5 space-y-4">
                            <label class="block text-[10px] font-bold text-slate-500 mb-1">ملف المرفق الحالي: <span class="font-normal" x-text="getAttachmentName(activeLesson.attachment_url)"></span></label>
                            <input type="file" name="attachment" class="glass-input text-xs">
                            @error('attachment', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <!-- Exam Linking -->
                        <div x-show="activeLesson.type === 'exam'" class="bg-amber-500/5 p-4 rounded-xl border border-amber-500/20 space-y-4">
                             <div>
                                <label class="block text-[10px] font-bold text-amber-400/80 mb-1">الامتحان المرتبط</label>
                                <select name="exam_id" class="glass-input glass-select" x-model="activeLesson.exam_id">
                                    <option value="">-- اختر --</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}">{{ $exam->title }}</option>
                                    @endforeach
                                </select>
                                @error('exam_id', 'updateLesson')<span class="error-message">{{ $message }}</span>@enderror
                             </div>
                        </div>
                        
                        <!-- General Checkboxes -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="required_to_pass" value="1" x-model="activeLesson.required_to_pass" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400">مطلوب للاجتياز</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_free" value="1" x-model="activeLesson.is_free" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400">درس مجاني (للمعاينة)</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/5">
                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20">حفظ التغييرات</button>
                        </div>
                    </form>
                </div>

                <!-- 3. ADD LESSON -->
                <div x-show="showAddLesson" class="glass-card p-6 animate-fade-in">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-white text-lg">إضافة عنصر جديد</h3>
                        <button @click="showAddLesson = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-times text-xl"></i></button>
                    </div>
                    <form action="{{ route('admin.courses.lesson.store', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ type: 'video' }">
                        @csrf
                        <input type="hidden" name="chapter_id" :value="activeChapterId">
                        
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">العنوان</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="glass-input" required placeholder="عنوان الدرس...">
                                @error('title', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">النوع</label>
                                <select name="type" class="glass-input glass-select" x-model="type">
                                    <option value="video">فيديو</option>
                                    <option value="pdf">ملف</option>
                                    <option value="exam">امتحان</option>
                                </select>
                                @error('type', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        
                        <!-- General fields for lesson creation -->
                        <div class="grid grid-cols-2 gap-5">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-400 mb-1">مدة الدرس (بالدقائق)</label>
                                <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" class="glass-input" placeholder="0">
                                @error('duration_minutes', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <!-- Dynamic Fields Based on Type (Simplified for Brevity - similar to Edit) -->
                        <div x-show="type === 'video'" class="bg-black/20 p-4 rounded-xl border border-white/5">
                             <div class="grid grid-cols-3 gap-4">
                                <select name="provider" class="glass-input glass-select text-xs">
                                    <option value="youtube">YouTube</option>
                                    <option value="bunny">BunnyCDN</option>
                                    <option value="vimeo">Vimeo</option>
                                </select>
                                <input type="text" name="video_id" value="{{ old('video_id') }}" class="glass-input text-xs col-span-2" placeholder="Video ID">
                             </div>
                             @error('provider', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                             @error('video_id', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <div x-show="type === 'pdf'" class="bg-black/20 p-4 rounded-xl border border-white/5">
                            <input type="file" name="attachment" class="glass-input text-xs">
                            @error('attachment', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <div x-show="type === 'exam'" class="bg-amber-500/5 p-4 rounded-xl border border-amber-500/20">
                            <select name="exam_id" class="glass-input glass-select text-xs">
                                <option value="">-- اختر الامتحان --</option>
                                @foreach($exams as $exam) <option value="{{ $exam->id }}">{{ $exam->title }}</option> @endforeach
                            </select>
                            @error('exam_id', 'storeLesson')<span class="error-message">{{ $message }}</span>@enderror
                        </div>

                        <!-- Checkboxes for creation form -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="required_to_pass" value="1" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400">مطلوب للاجتياز</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_free" value="1" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400">درس مجاني (للمعاينة)</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold">إضافة</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection