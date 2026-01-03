@extends('layouts.admin')
@section('title', 'Course Creator | ' . $course->title)

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@700&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div class="wizard-wrapper font-sans" x-data="courseWizard" :dir="dir" :lang="locale">

    <style>
        :root {
            --deep-space: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.08);
            --neon-emerald: #10b981;
            --neon-blue: #3b82f6;
        }

        /* Dynamic Fonts */
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }

        .wizard-wrapper {
            height: 100%;
            background-color: var(--deep-space);
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(16, 185, 129, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
            color: white;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* --- SIDEBAR --- */
        .wizard-sidebar {
            background: rgba(15, 23, 42, 0.95);
            border-left: 1px solid var(--glass-border); /* Default RTL */
            display: flex;
            flex-direction: column;
        }
        [dir="ltr"] .wizard-sidebar { border-left: none; border-right: 1px solid var(--glass-border); }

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

        .error-message {
            font-size: 0.65rem;
            color: #f87171;
            margin-top: 0.25rem;
            display: block;
        }
        
        /* Upload Box */
        .upload-box {
            position: relative;
            background: rgba(0,0,0,0.3);
            border: 2px dashed rgba(255,255,255,0.2);
            border-radius: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            cursor: pointer;
            transition: all 0.3s;
            min-height: 160px;
        }
        .upload-box:hover {
            border-color: var(--neon-emerald);
            background: rgba(16,185,129,0.05);
        }
    </style>
    
    <!-- Top Nav -->
    <div class="h-16 border-b border-white/10 flex justify-between items-center px-6 shrink-0 bg-[#0f172a]">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses') }}" class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                <i class="fa-solid" :class="dir === 'rtl' ? 'fa-arrow-right' : 'fa-arrow-left'"></i>
            </a>
            <div>
                <h1 class="font-bold text-white text-lg leading-none">{{ $course->title }}</h1>
                <p class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider mt-1" x-text="t('course_editor')"></p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1 bg-white/5 rounded-lg border border-white/5">
                <div class="w-2 h-2 rounded-full {{ $course->status === 'published' ? 'bg-emerald-500 shadow-[0_0_10px_#10b981]' : 'bg-amber-500 shadow-[0_0_10px_#f59e0b]' }}"></div>
                <span class="text-xs font-bold text-slate-300 capitalize" x-text="t('{{ $course->status }}')"></span>
            </div>
            
            <form action="{{ route('teacher.courses.update', $course) }}" method="POST">
                @csrf @method('PUT')
                @if($course->status === 'draft')
                    <input type="hidden" name="status" value="published">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-rocket"></i> <span x-text="t('launch_course')"></span>
                    </button>
                @else
                    <input type="hidden" name="status" value="draft">
                    <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-xs font-bold transition-colors">
                        <i class="fa-solid fa-eye-slash"></i> <span x-text="t('unpublish')"></span>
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
                    <span x-text="t('course_settings')"></span>
                </div>
            </div>

            <!-- Chapters List -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
                <div class="flex justify-between items-end mb-2 px-1">
                    <h3 class="font-bold text-slate-500 text-[10px] uppercase tracking-wider" x-text="t('structure')"></h3>
                    <button @click="showAddChapter = true; activeLesson = null" class="text-emerald-400 text-xs hover:text-emerald-300 font-bold transition-colors" x-text="t('new_chapter')"></button>
                </div>

                @foreach($course->chapters as $chapter)
                <div class="rounded-xl overflow-hidden chapter-item" x-data="{ open: true }">
                    <div class="p-3 flex items-center justify-between bg-black/20">
                        <div class="flex items-center gap-2 font-bold text-sm text-slate-200 cursor-pointer select-none" @click="open = !open">
                            <i class="fa-solid text-amber-500/80 transition-transform duration-200" :class="open ? 'fa-folder-open' : 'fa-folder'"></i> 
                            {{ $chapter->title }}
                        </div>
                        <div class="flex gap-1">
                            <button @click="showAddLesson = true; activeChapterId = {{ $chapter->id }}; activeLesson = null" 
                                    class="text-[10px] bg-white/5 border border-white/10 px-2 py-1 rounded hover:bg-emerald-500/20 hover:text-emerald-400 hover:border-emerald-500/30 transition-colors">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                            <form action="{{ route('teacher.chapters.destroy', $chapter) }}" method="POST" onsubmit="return confirm('Delete Chapter?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[10px] bg-red-500/20 border border-red-500/30 px-2 py-1 rounded hover:bg-red-500/30 text-red-300 transition-colors">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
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
                        <div class="text-[10px] text-slate-600 italic text-center py-2" x-text="t('empty')"></div>
                        @endforelse
                    </div>
                </div>
                @endforeach

                <!-- Add Chapter Form -->
                <div x-show="showAddChapter" class="p-4 bg-slate-800 border border-emerald-500/30 rounded-xl shadow-lg animate-fade-in-up" @click.away="showAddChapter = false">
                    <form action="{{ route('teacher.chapters.store', $course) }}" method="POST">
                        @csrf
                        <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('chapter_name')"></label>
                        <input type="text" name="title" class="glass-input text-xs mb-3" :placeholder="t('chapter_placeholder')" autofocus>
                        @error('title', 'storeChapter')<span class="error-message">{{ $message }}</span>@enderror
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-emerald-600 text-white text-xs py-2 rounded-lg font-bold hover:bg-emerald-500" x-text="t('add')"></button>
                            <button type="button" @click="showAddChapter = false" class="flex-1 bg-slate-700 text-slate-300 text-xs py-2 rounded-lg font-bold hover:bg-slate-600" x-text="t('cancel')"></button>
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
                            <i class="fa-solid fa-sliders text-emerald-500"></i> <span x-text="t('basic_settings')"></span>
                        </h2>
                        
                        <form action="{{ route('teacher.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-8">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $course->status }}">

                            <div class="col-span-8 space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('course_title')"></label>
                                    <input type="text" name="title" value="{{ old('title', $course->title) }}" class="glass-input" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('description')"></label>
                                    <textarea name="description" rows="4" class="glass-input">{{ old('description', $course->description) }}</textarea>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('level')"></label>
                                        <input type="text" name="level" value="{{ old('level', $course->level) }}" class="glass-input">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('price')"></label>
                                        <input type="number" name="price" value="{{ old('price', $course->price) }}" class="glass-input" step="0.01">
                                    </div>
                                    
                                    <!-- NEW: Stage Selector -->
                                    <div class="col-span-2">
                                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('assigned_stage')"></label>
                                        <select name="stage_id" class="glass-input glass-select">
                                            <option value="">-- No Stage (Public) --</option>
                                            @foreach(\App\Models\Stage::where('teacher_id', Auth::id())->get() as $stage)
                                                <option value="{{ $stage->id }}" {{ $course->stage_id == $stage->id ? 'selected' : '' }}>
                                                    {{ $stage->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="text-[10px] text-slate-500 mt-1">Students can only see courses assigned to their stage.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-span-4" x-data="{ photoName: null, photoPreview: '{{ $course->thumbnail ? asset($course->thumbnail) : '' }}' }">
                                <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('thumbnail')"></label>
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
                                    <span class="text-[10px] text-emerald-500 font-bold block" x-text="t('click_change')"></span>
                                </div>
                            </div>
                            
                            <div class="col-span-12 border-t border-white/5 pt-4 flex justify-end">
                                <button type="submit" class="bg-emerald-600 text-white px-6 py-2.5 rounded-lg font-bold shadow-lg hover:bg-emerald-500 transition-all" x-text="t('save_changes')"></button>
                            </div>
                        </form>

                        <!-- Danger Zone -->
                        <div class="mt-8 pt-6 border-t border-red-500/10">
                            <h3 class="text-red-400 font-bold mb-2 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation"></i> <span x-text="t('danger_zone')"></span>
                            </h3>
                            <div class="flex items-center justify-between bg-red-500/5 border border-red-500/10 rounded-xl p-4">
                                <p class="text-slate-400 text-xs leading-relaxed max-w-md" x-text="t('delete_warning')"></p>
                                <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Warning: This cannot be undone!');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/20 px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2">
                                        <i class="fa-solid fa-trash"></i> <span x-text="t('delete_course')"></span>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 2. EDIT LESSON -->
                <div x-show="activeLesson" class="glass-card p-6 animate-fade-in" x-data="{ loading: false }">
                    <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-lg" x-text="activeLesson ? activeLesson.title : ''"></h3>
                                <p class="text-xs text-slate-400" x-text="t('edit_data')"></p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                             <form :action="'{{ url('teacher/lessons') }}/' + activeLesson.id" method="POST" onsubmit="return confirm('Confirm delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500/10 text-red-400 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-500/20 transition-colors border border-red-500/20" x-text="t('delete')"></button>
                            </form>
                        </div>
                    </div>

                    <form :action="'{{ route('teacher.lessons.update', ['lesson' => ':lessonId']) }}'.replace(':lessonId', activeLesson.id)" 
                          method="POST" enctype="multipart/form-data" class="space-y-6" @submit="loading = true">
                        @csrf @method('PUT')
                        
                        <input type="hidden" name="type" :value="activeLesson.type">

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('title')"></label>
                                <input type="text" name="title" class="glass-input" x-model="activeLesson.title" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('type')"></label>
                                <input type="text" class="glass-input text-slate-500 cursor-not-allowed" :value="activeLesson.type" disabled>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('duration_min')"></label>
                                <input type="number" name="duration_minutes" class="glass-input" x-model="activeLesson.duration_minutes">
                            </div>
                        </div>

                        <!-- Video Specifics (Edit) -->
                        <div x-show="activeLesson.type === 'video'" class="bg-black/20 p-4 rounded-xl border border-white/5 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="col-span-1">
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1" x-text="t('provider')"></label>
                                    <select name="provider" class="glass-input glass-select text-sm" x-model="activeLesson.provider">
                                        <option value="youtube">YouTube</option>
                                        <option value="bunny">BunnyCDN</option>
                                        <option value="vimeo">Vimeo</option>
                                        <option value="upload">Upload</option>
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <!-- Dynamic Inputs based on Provider -->
                                    <div x-show="['youtube', 'vimeo', 'bunny'].includes(activeLesson.provider)">
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">Video Link / ID</label>
                                        <input type="text" name="video_id" class="glass-input font-mono" x-model="activeLesson.video_id" placeholder="ID or URL">
                                    </div>
                                    
                                    <div x-show="activeLesson.provider === 'upload'" x-data="{ vidName: null, vidPreview: null }">
                                            <label class="block text-[10px] font-bold text-slate-500 mb-1" x-text="t('video_file')"></label>
                                            
                                            <!-- Current Video Preview -->
                                            <div x-show="activeLesson.video_id && !vidPreview" class="mb-3">
                                                <p class="text-xs text-emerald-400 mb-1"><i class="fa-solid fa-check"></i> <span x-text="t('current_video')"></span></p>
                                                <video :src="'{{ asset('') }}' + activeLesson.video_id" controls class="w-full rounded-lg border border-white/10"></video>
                                            </div>

                                            <div class="upload-box">
                                                <div x-show="!vidPreview && !loading">
                                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-500 mb-2"></i>
                                                    <p class="text-sm font-bold text-slate-300" x-text="t('click_upload_video')"></p>
                                                </div>
                                                <!-- New Upload Preview -->
                                                <div x-show="vidPreview" class="w-full">
                                                    <p class="text-xs text-amber-400 mb-2 font-bold" x-text="t('preview_new')"></p>
                                                    <video :src="vidPreview" controls class="w-full max-h-48 rounded-lg"></video>
                                                </div>
                                                
                                                <!-- Loading State -->
                                                <div x-show="loading" class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center rounded-lg z-10">
                                                    <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500 mb-2"></i>
                                                    <p class="text-xs font-bold text-white" x-text="t('uploading')"></p>
                                                </div>

                                                <input type="file" name="video_file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="video/*"
                                                    @change="const file = $event.target.files[0]; 
                                                             if(file){ 
                                                                vidName = file.name; 
                                                                vidPreview = URL.createObjectURL(file); 
                                                             }">
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PDF/Attachment Specifics -->
                        <div x-show="activeLesson.type === 'pdf'" class="bg-black/20 p-4 rounded-xl border border-white/5 space-y-4" x-data="{ pdfName: null }">
                             <div class="flex items-center justify-between">
                                 <label class="text-[10px] font-bold text-slate-500">PDF File</label>
                                 <span class="text-[10px] text-emerald-400 font-mono" x-text="getAttachmentName(activeLesson.attachment_url)"></span>
                             </div>

                             <div class="upload-box min-h-[120px]">
                                 <div x-show="!pdfName && !loading" class="flex flex-col items-center">
                                     <i class="fa-solid fa-file-pdf text-3xl text-red-500/70 mb-2"></i>
                                     <p class="text-sm font-bold text-slate-300" x-text="t('update_pdf')"></p>
                                 </div>
                                 
                                 <div x-show="pdfName" class="flex flex-col items-center animate-fade-in">
                                     <i class="fa-solid fa-file-circle-check text-4xl text-emerald-500 mb-2"></i>
                                     <p class="text-sm font-bold text-white" x-text="pdfName"></p>
                                     <p class="text-[10px] text-emerald-400 mt-1" x-text="t('ready_upload')"></p>
                                 </div>

                                 <!-- Loading State -->
                                <div x-show="loading" class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center rounded-lg z-10">
                                    <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500 mb-2"></i>
                                    <p class="text-xs font-bold text-white" x-text="t('uploading')"></p>
                                </div>

                                 <input type="file" name="attachment" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="application/pdf"
                                         @change="const file = $event.target.files[0]; if(file){ pdfName = file.name; }">
                             </div>
                        </div>

                        <!-- Exam Linking -->
                        <div x-show="activeLesson.type === 'exam'" class="bg-amber-500/5 p-4 rounded-xl border border-amber-500/20 space-y-4">
                             <div>
                                <label class="block text-[10px] font-bold text-amber-400/80 mb-1" x-text="t('linked_exam')"></label>
                                <select name="exam_id" class="glass-input glass-select" x-model="activeLesson.exam_id">
                                    <option value="">-- Choose --</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}">{{ $exam->title }}</option>
                                    @endforeach
                                </select>
                             </div>
                        </div>
                        
                        <!-- General Checkboxes -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="required_to_pass" value="1" x-model="activeLesson.required_to_pass" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400" x-text="t('required_pass')"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_free" value="1" x-model="activeLesson.is_free" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400" x-text="t('free_lesson')"></span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/5">
                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20" :disabled="loading">
                                <span x-show="!loading" x-text="t('save_changes')"></span>
                                <span x-show="loading" x-text="t('saving')"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 3. ADD LESSON -->
                <div x-show="showAddLesson" class="glass-card p-6 animate-fade-in" x-data="{ type: 'video', provider: 'youtube', loading: false, vidPreview: null, pdfName: null }">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-white text-lg" x-text="t('add_new_item')"></h3>
                        <button @click="showAddLesson = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-times text-xl"></i></button>
                    </div>
                    <form action="{{ route('teacher.lessons.store', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-5" @submit="loading = true">
                        @csrf
                        <input type="hidden" name="chapter_id" :value="activeChapterId">
                        
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('title')"></label>
                                <input type="text" name="title" value="{{ old('title') }}" class="glass-input" required :placeholder="t('lesson_title_ph')">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('type')"></label>
                                <select name="type" class="glass-input glass-select" x-model="type">
                                    <option value="video">Video</option>
                                    <option value="pdf">PDF File</option>
                                    <option value="exam">Exam</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- General fields for lesson creation -->
                        <div class="grid grid-cols-2 gap-5">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('duration_min')"></label>
                                <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" class="glass-input" placeholder="0">
                            </div>
                        </div>

                        <!-- Video Fields -->
                        <div x-show="type === 'video'" class="bg-black/20 p-4 rounded-xl border border-white/5">
                             <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="col-span-1">
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1" x-text="t('provider')"></label>
                                    <select name="provider" class="glass-input glass-select text-xs" x-model="provider">
                                        <option value="youtube">YouTube</option>
                                        <option value="bunny">BunnyCDN</option>
                                        <option value="vimeo">Vimeo</option>
                                        <option value="upload">Upload</option>
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <!-- Link Input -->
                                    <div x-show="['youtube', 'vimeo', 'bunny'].includes(provider)">
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">Video Link / ID</label>
                                        <input type="text" name="video_id" value="{{ old('video_id') }}" class="glass-input text-xs" placeholder="Video URL or ID">
                                    </div>
                                    
                                    <!-- Upload Input -->
                                    <div x-show="provider === 'upload'">
                                        <div class="upload-box p-4">
                                            <div x-show="!vidPreview && !loading">
                                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-500 mb-2"></i>
                                                <p class="text-xs font-bold text-slate-400" x-text="t('click_upload_video')"></p>
                                            </div>
                                            
                                            <div x-show="vidPreview" class="w-full">
                                                <video :src="vidPreview" controls class="w-full max-h-32 rounded-lg"></video>
                                                <p class="text-[10px] text-center mt-2 text-emerald-400" x-text="t('ready_upload')"></p>
                                            </div>

                                            <div x-show="loading" class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center rounded-lg z-10">
                                                <i class="fa-solid fa-circle-notch fa-spin text-2xl text-emerald-500 mb-2"></i>
                                            </div>

                                            <input type="file" name="video_file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="video/*"
                                                @change="const file = $event.target.files[0]; 
                                                         if(file){ vidPreview = URL.createObjectURL(file); }">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PDF Upload -->
                        <div x-show="type === 'pdf'" class="bg-black/20 p-4 rounded-xl border border-white/5">
                            <label class="block text-[10px] font-bold text-slate-500 mb-2">PDF</label>
                            <div class="upload-box min-h-[120px]">
                                 <div x-show="!pdfName && !loading" class="flex flex-col items-center">
                                     <i class="fa-solid fa-file-pdf text-3xl text-red-500/70 mb-2"></i>
                                     <p class="text-sm font-bold text-slate-300" x-text="t('choose_pdf')"></p>
                                 </div>
                                 
                                 <div x-show="pdfName" class="flex flex-col items-center animate-fade-in">
                                     <i class="fa-solid fa-file-circle-check text-4xl text-emerald-500 mb-2"></i>
                                     <p class="text-sm font-bold text-white" x-text="pdfName"></p>
                                     <p class="text-[10px] text-emerald-400 mt-1" x-text="t('ready_upload')"></p>
                                 </div>

                                 <!-- Loading State -->
                                <div x-show="loading" class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center rounded-lg z-10">
                                    <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500 mb-2"></i>
                                    <p class="text-xs font-bold text-white" x-text="t('uploading')"></p>
                                </div>

                                 <input type="file" name="attachment" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="application/pdf"
                                         @change="const file = $event.target.files[0]; if(file){ pdfName = file.name; }">
                             </div>
                        </div>

                        <div x-show="type === 'exam'" class="bg-amber-500/5 p-4 rounded-xl border border-amber-500/20">
                            <select name="exam_id" class="glass-input glass-select text-xs">
                                <option value="">-- Select Exam --</option>
                                @foreach($exams as $exam) <option value="{{ $exam->id }}">{{ $exam->title }}</option> @endforeach
                            </select>
                        </div>

                        <!-- Checkboxes for creation form -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="required_to_pass" value="1" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400" x-text="t('required_pass')"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_free" value="1" class="rounded bg-black/30 border-emerald-500/50 text-emerald-500 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-emerald-400" x-text="t('free_lesson')"></span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all" :disabled="loading">
                            <span x-show="!loading" x-text="t('add')"></span>
                            <span x-show="loading" x-text="t('adding')"></span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('courseWizard', () => ({
            showAddChapter: false, 
            showAddLesson: false, 
            activeChapterId: null,
            activeLesson: null,
            
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    course_editor: { ar: 'انشاء وتعديل الكورس', en: 'Course Editor' },
                    launch_course: { ar: 'إطلاق الكورس', en: 'Launch Course' },
                    unpublish: { ar: 'إخفاء', en: 'Unpublish' },
                    course_settings: { ar: 'إعدادات الكورس', en: 'Course Settings' },
                    structure: { ar: 'هيكل البيانات', en: 'Data Structure' },
                    new_chapter: { ar: '+ فصل جديد', en: '+ New Chapter' },
                    empty: { ar: 'فارغ', en: 'Empty' },
                    chapter_name: { ar: 'اسم الوحدة الجديدة', en: 'New Chapter Name' },
                    chapter_placeholder: { ar: 'مثال: وحدة الطاقة...', en: 'Ex: Energy Unit...' },
                    add: { ar: 'إضافة', en: 'Add' },
                    cancel: { ar: 'إلغاء', en: 'Cancel' },
                    basic_settings: { ar: 'إعدادات الكورس الأساسية', en: 'Basic Course Settings' },
                    course_title: { ar: 'اسم الكورس', en: 'Course Title' },
                    description: { ar: 'الوصف', en: 'Description' },
                    level: { ar: 'المستوى', en: 'Level' },
                    price: { ar: 'السعر', en: 'Price' },
                    thumbnail: { ar: 'صورة العرض', en: 'Thumbnail' },
                    click_change: { ar: 'اضغط للتغيير', en: 'Click to change' },
                    save_changes: { ar: 'حفظ التغييرات', en: 'Save Changes' },
                    danger_zone: { ar: 'منطقة الخطر', en: 'Danger Zone' },
                    delete_warning: { ar: 'حذف الكورس سيؤدي إلى مسح جميع البيانات والدروس والملفات والطلاب المسجلين بشكل نهائي.', en: 'Deleting this course will permanently remove all data, lessons, files, and enrolled students.' },
                    delete_course: { ar: 'حذف الكورس نهائياً', en: 'Delete Course Permanently' },
                    edit_data: { ar: 'تعديل البيانات', en: 'Edit Data' },
                    delete: { ar: 'حذف', en: 'Delete' },
                    title: { ar: 'العنوان', en: 'Title' },
                    type: { ar: 'النوع', en: 'Type' },
                    duration_min: { ar: 'مدة الدرس (بالدقائق)', en: 'Duration (Minutes)' },
                    provider: { ar: 'المصدر', en: 'Provider' },
                    video_file: { ar: 'ملف الفيديو', en: 'Video File' },
                    current_video: { ar: 'فيديو مرفوع حالياً', en: 'Current Video Uploaded' },
                    click_upload_video: { ar: 'اضغط لرفع فيديو', en: 'Click to upload video' },
                    preview_new: { ar: 'معاينة الملف الجديد:', en: 'New file preview:' },
                    uploading: { ar: 'جاري الرفع...', en: 'Uploading...' },
                    update_pdf: { ar: 'اضغط لتحديث ملف PDF', en: 'Click to update PDF' },
                    ready_upload: { ar: 'جاهز للرفع', en: 'Ready to upload' },
                    linked_exam: { ar: 'الامتحان المرتبط', en: 'Linked Exam' },
                    required_pass: { ar: 'مطلوب للاجتياز', en: 'Required to Pass' },
                    free_lesson: { ar: 'درس مجاني (للمعاينة)', en: 'Free Lesson (Preview)' },
                    saving: { ar: 'جاري الحفظ...', en: 'Saving...' },
                    add_new_item: { ar: 'إضافة عنصر جديد', en: 'Add New Item' },
                    lesson_title_ph: { ar: 'عنوان الدرس...', en: 'Lesson Title...' },
                    choose_pdf: { ar: 'اضغط لاختيار ملف PDF', en: 'Click to choose PDF' },
                    adding: { ar: 'جاري الإضافة...', en: 'Adding...' },
                    published: { ar: 'منشور', en: 'Published' },
                    draft: { ar: 'مسودة', en: 'Draft' },
                    assigned_stage: { ar: 'المرحلة الدراسية', en: 'Educational Stage' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },

            selectLesson(lesson) { 
                this.activeLesson = lesson; 
                this.showAddLesson = false; 
            },
            
            showSettings() { 
                this.activeLesson = null; 
                this.showAddLesson = false; 
            },
            
            getAttachmentName(url) { 
                if (!url) return this.t('empty'); 
                const parts = url.split('/'); 
                return parts[parts.length - 1]; 
            }
        }));
    });
</script>
@endsection