@extends('layouts.admin')
@section('title', $currentLesson->title ?? 'الدرس')

@section('content')
<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Plyr CSS -->
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    /* --- THEME --- */
    :root {
        --space-dark: #0f172a;
        --card-bg: #1e293b;
        
        /* Plyr Theme Overrides */
        --plyr-color-main: #10b981; /* Emerald 500 */
        --plyr-video-background: #000;
        --plyr-menu-background: rgba(30, 41, 59, 0.95);
        --plyr-menu-color: #fff;
        --plyr-menu-border-color: rgba(255, 255, 255, 0.1);
        --plyr-video-control-color: #fff;
        --plyr-video-control-color-hover: #10b981;
    }

    body { font-family: 'Fredoka', 'Cairo', sans-serif; }
    [lang="ar"] { font-family: 'Cairo', sans-serif; }

    .classroom-wrapper {
        min-height: 100vh;
        background-color: var(--space-dark);
        background-image: 
            radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 25%),
            radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.1) 0%, transparent 25%);
        color: white;
        display: flex;
        flex-direction: column;
    }

    /* Cinematic Header */
    .cinema-header {
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding: 1rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 50;
        position: sticky;
        top: 0;
    }

    /* Back Button */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.1);
        padding: 0.5rem 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 0.9rem;
        color: #94a3b8;
        transition: all 0.2s;
    }
    .back-btn:hover {
        background: rgba(99, 102, 241, 0.2);
        color: white;
        transform: translateX(5px);
    }
    [dir="rtl"] .back-btn:hover { transform: translateX(-5px); }

    /* Completion Button */
    .complete-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 1rem;
        font-weight: 900;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        transition: all 0.2s;
        border: 2px solid #34d399;
    }
    .complete-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
    }
    .complete-btn:active { transform: translateY(1px); }
    
    .complete-btn.disabled {
        background: #334155;
        border-color: #475569;
        cursor: not-allowed;
        box-shadow: none;
        opacity: 0.7;
        color: #94a3b8;
    }

    /* Content Area */
    .stage-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding: 2rem;
        width: 100%;
    }

    /* Cinematic Player Wrapper */
    .video-wrapper {
        width: 100%;
        max-width: 1200px; /* Wide cinema view */
        aspect-ratio: 16/9;
        background: black;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        border: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 2rem;
        position: relative;
    }

    /* --- SECURITY & OVERLAYS --- */
    
    /* 1. Kill interactions with the iframe directly (YouTube/Vimeo) */
    .plyr__video-embed iframe {
        pointer-events: none !important;
    }

    /* 2. Create a transparent overlay ON TOP of the video but UNDER the controls */
    .plyr__video-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10; /* Covers the video/iframe */
        background: transparent;
    }

    /* 3. Elevate Controls ABOVE the overlay so they are clickable */
    .plyr__controls {
        z-index: 20 !important; /* Higher than overlay */
    }
    
    .plyr__control--overlaid {
        z-index: 20 !important; /* Big play button higher than overlay */
    }
    
    .plyr__captions {
        z-index: 20 !important;
    }

    /* 4. Prevent Context Menu globally on wrapper */
    .video-wrapper, .pdf-viewer-container {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Plyr Customization */
    .plyr--full-ui input[type=range] {
        color: var(--plyr-color-main);
    }
    .plyr__control--overlaid {
        background: var(--plyr-color-main);
    }
    .plyr--video .plyr__control.plyr__tab-focus, .plyr--video .plyr__control:hover, .plyr--video .plyr__control[aria-expanded=true] {
        background: var(--plyr-color-main);
    }

    /* Exam/Quiz Card */
    .activity-card {
        background: var(--card-bg);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 2rem;
        padding: 3rem;
        text-align: center;
        max-width: 700px;
        width: 100%;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        margin: auto;
    }
    
    /* PDF Viewer Container */
    .pdf-viewer-container {
        width: 100%;
        max-width: 1100px;
        height: 85vh;
        background: #1e293b;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        flex-direction: column;
        margin-top: 1rem;
    }
</style>

<!-- Pass completion status safely -->
<div class="classroom-wrapper" 
     x-data="playerPage({{ in_array($currentLesson->id, $completedLessons ?? []) ? 'true' : 'false' }})" 
     :dir="dir" :lang="locale">
    
    <!-- TOP HEADER -->
    <header class="cinema-header">
        <div class="flex items-center gap-4">
            <!-- Back to Map -->
            <a href="{{ route('student.browse') }}" class="back-btn">
                <i class="fa-solid fa-map"></i>
                <span x-text="t('map')"></span>
            </a>
            
            <div class="h-8 w-px bg-slate-700 mx-2"></div>

            <!-- Title Info -->
            <div>
                <h1 class="font-black text-white text-lg leading-tight">{{ $currentLesson->title }}</h1>
                <div class="text-xs text-slate-400 font-bold mt-0.5 flex items-center gap-2">
                    <span class="bg-indigo-500/20 text-indigo-300 px-2 py-0.5 rounded text-[10px] uppercase tracking-wider border border-indigo-500/30">
                        {{ $currentLesson->type }}
                    </span>
                    <span>{{ $course->title }}</span>
                </div>
            </div>
        </div>

        <!-- Action: Mark Complete -->
        @if($currentLesson->type !== 'exam') 
            <button 
                @click="completeLesson({{ $currentLesson->id }})"
                class="complete-btn"
                :class="completed ? 'disabled' : ''"
                :disabled="completed">
                <span x-text="completed ? t('completed_btn') : t('finish_lesson')"></span>
            </button>
        @endif
    </header>

    <!-- MAIN STAGE -->
    <main class="stage-container">
        
        @if(isset($currentLesson))
            
            {{-- 1. VIDEO PLAYER (PLYR) --}}
            @if($currentLesson->type === 'video')
                <div class="video-wrapper" oncontextmenu="return false;">
                    @if($currentLesson->provider === 'youtube')
                        <div id="player" data-plyr-provider="youtube" data-plyr-embed-id="{{ $currentLesson->video_id }}"></div>
                    
                    @elseif($currentLesson->provider === 'vimeo')
                        <div id="player" data-plyr-provider="vimeo" data-plyr-embed-id="{{ $currentLesson->video_id }}"></div>
                    
                    @elseif($currentLesson->provider === 'upload')
                        <!-- Local Uploaded Video - Secured -->
                        <video id="player" playsinline controls controlsList="nodownload" oncontextmenu="return false;">
                            <source src="{{ asset($currentLesson->video_id) }}" type="video/mp4" />
                        </video>
                    
                    @elseif($currentLesson->provider === 'bunny')
                        <!-- Fallback for BunnyCDN iframe if Plyr doesn't wrap it well -->
                        <iframe class="w-full h-full" src="https://iframe.mediadelivery.net/embed/{{ env('BUNNY_LIBRARY_ID') }}/{{ $currentLesson->video_id }}" frameborder="0" allowfullscreen style="pointer-events: none;"></iframe>
                    @endif
                </div>
                
                <div class="text-center text-slate-400 text-sm max-w-2xl bg-slate-800/50 p-4 rounded-xl border border-white/5">
                    <p x-text="t('video_hint')"></p>
                </div>

            {{-- 2. EXAM INTERFACE --}}
            @elseif($currentLesson->type === 'exam')
                
                @if(isset($previousAttempt) && $previousAttempt)
                    
                    @if($previousAttempt->allow_retake)
                        <!-- Retake Allowed Card -->
                        <div class="activity-card relative overflow-hidden group">
                            <!-- Subtle amber gradient background for retake -->
                            <div class="absolute inset-0 bg-amber-500/5 group-hover:bg-amber-500/10 transition-colors pointer-events-none"></div>
                            
                            <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-orange-500/20 relative z-10 animate-[pulse_3s_infinite]">
                                <i class="fa-solid fa-rotate-right text-4xl text-white"></i>
                            </div>
                            
                            <h2 class="text-3xl font-black text-white mb-4 relative z-10" x-text="t('retake_available')"></h2>
                            <p class="text-slate-400 mb-8 leading-relaxed relative z-10 max-w-md mx-auto" x-text="t('retake_msg')"></p>
                            
                            <div class="relative z-10 space-y-4">
                                <a href="{{ route('student.exam.take', $currentLesson->exam_id) }}" 
                                   class="block w-full max-w-sm mx-auto bg-amber-600 hover:bg-amber-500 text-white py-4 rounded-xl font-black text-lg shadow-lg shadow-amber-600/30 transition-transform active:scale-95">
                                    <span x-text="t('retake_btn')"></span>
                                </a>
                                
                                <a href="{{ route('student.exam.results', $currentLesson->exam_id) }}" 
                                   class="inline-block text-slate-500 hover:text-white font-bold text-sm transition-colors mt-4">
                                    <span x-text="t('review_prev_results')"></span>
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Exam Result Card (Standard) -->
                        <div class="activity-card">
                            <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 border-4 
                                {{ $previousAttempt->status == 'passed' ? 'bg-emerald-500/10 border-emerald-500 text-emerald-500' : 'bg-red-500/10 border-red-500 text-red-500' }}">
                                <i class="fa-solid {{ $previousAttempt->status == 'passed' ? 'fa-check' : 'fa-xmark' }} text-4xl"></i>
                            </div>

                            <h2 class="text-3xl font-black text-white mb-2">
                                <span x-text="t('{{ $previousAttempt->status == 'passed' ? 'exam_passed' : 'try_again' }}')"></span>
                            </h2>
                            
                            <div class="flex justify-center gap-8 my-8">
                                <div class="text-center">
                                    <div class="text-xs text-slate-400 font-bold uppercase mb-1" x-text="t('score')"></div>
                                    <div class="text-2xl font-black text-white">{{ $previousAttempt->score }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-xs text-slate-400 font-bold uppercase mb-1" x-text="t('status')"></div>
                                    <div class="text-2xl font-black {{ $previousAttempt->status == 'passed' ? 'text-emerald-400' : 'text-red-400' }}">
                                        <span x-text="t('{{ $previousAttempt->status == 'passed' ? 'passed' : 'failed' }}')"></span>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('student.exam.results', $currentLesson->exam_id) }}" 
                               class="inline-block bg-slate-700 hover:bg-slate-600 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg"
                               x-text="t('review_answers')">
                            </a>
                        </div>
                    @endif

                @else
                    <!-- Start Exam Card -->
                    <div class="activity-card">
                        <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-orange-500/20">
                            <i class="fa-solid fa-trophy text-4xl text-white"></i>
                        </div>
                        
                        <h2 class="text-3xl font-black text-white mb-4">{{ $currentLesson->title }}</h2>
                        <p class="text-slate-400 mb-8 leading-relaxed">
                            <span x-text="t('exam_intro')"></span>
                            @if($currentLesson->required_to_pass)
                                <span class="text-red-400 font-bold block mt-2">
                                    <i class="fa-solid fa-lock"></i> <span x-text="t('pass_required')"></span>
                                </span>
                            @endif
                        </p>
                        
                        <div class="grid grid-cols-3 gap-4 mb-8">
                            <div class="bg-slate-800/50 p-3 rounded-xl border border-slate-700">
                                <span class="block text-slate-500 text-[10px] font-bold" x-text="t('time')"></span>
                                <span class="font-black text-white" x-text="{{ (int)($currentLesson->exam->duration_minutes ?? 0) }} > 0 ? '{{ $currentLesson->exam->duration_minutes }} ' + t('min') : t('open')"></span>
                            </div>
                            <div class="bg-slate-800/50 p-3 rounded-xl border border-slate-700">
                                <span class="block text-slate-500 text-[10px] font-bold" x-text="t('passing_score')"></span>
                                <span class="font-black text-white">{{ $currentLesson->exam->pass_percentage }}%</span>
                            </div>
                            <div class="bg-slate-800/50 p-3 rounded-xl border border-slate-700">
                                <span class="block text-slate-500 text-[10px] font-bold" x-text="t('questions')"></span>
                                <span class="font-black text-white">{{ $currentLesson->exam->questions_count ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <a href="{{ route('student.exam.take', $currentLesson->exam_id) }}" 
                           class="block w-full bg-indigo-600 hover:bg-indigo-500 text-white py-4 rounded-xl font-black text-lg shadow-lg shadow-indigo-500/30 transition-transform active:scale-95"
                           x-text="t('start_challenge')">
                        </a>
                    </div>
                @endif

            {{-- 3. PDF VIEWER (Secure Mode) --}}
            @elseif($currentLesson->type === 'pdf')
                <div class="pdf-viewer-container animate-fade-in-up" oncontextmenu="return false;">
                    <!-- PDF Toolbar (Secure - No Buttons) -->
                    <div class="bg-slate-800 p-4 border-b border-white/5 flex justify-between items-center text-slate-200 select-none">
                        <div class="flex items-center gap-3">
                             <div class="w-10 h-10 rounded-lg bg-red-500/10 flex items-center justify-center text-red-500 border border-red-500/20">
                                <i class="fa-solid fa-file-pdf text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-white">{{ $currentLesson->title }}</h3>
                                <p class="text-[10px] text-slate-400" x-text="t('educational_doc')"></p>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 font-bold">
                            <i class="fa-solid fa-shield-halved"></i> <span x-text="t('protected')"></span>
                        </div>
                    </div>
                    
                    <!-- PDF Iframe with toolbar disabled -->
                    <div class="flex-1 bg-slate-100 relative">
                        <iframe src="{{ asset($currentLesson->attachment_url) }}#toolbar=0&navpanes=0&scrollbar=0" class="absolute inset-0 w-full h-full" frameborder="0"></iframe>
                    </div>
                </div>
            @endif

        @else
            <div class="text-center text-slate-500 opacity-50 mt-20">
                <i class="fa-solid fa-ghost text-6xl mb-4"></i>
                <p x-text="t('no_content')"></p>
            </div>
        @endif

    </main>
</div>

<!-- Plyr JS -->
<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('playerPage', (isCompleted) => ({
            completed: isCompleted,
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    map: { ar: 'الخريطة', en: 'Map' },
                    completed_btn: { ar: 'مكتمل ✅', en: 'Completed ✅' },
                    finish_lesson: { ar: 'إنهاء الدرس +15 🏆', en: 'Finish Lesson +15 🏆' },
                    video_hint: { ar: '💡 شاهد الفيديو بالكامل، استخدم أدوات التحكم (السرعة، الجودة) لتناسب تعلمك.', en: '💡 Watch the full video. Use controls (speed, quality) to suit your learning.' },
                    exam_passed: { ar: 'ممتاز! لقد اجتزت الاختبار', en: 'Excellent! You passed the exam' },
                    try_again: { ar: 'حاول مرة أخرى', en: 'Try Again' },
                    score: { ar: 'الدرجة', en: 'Score' },
                    status: { ar: 'الحالة', en: 'Status' },
                    passed: { ar: 'ناجح', en: 'Passed' },
                    failed: { ar: 'راسب', en: 'Failed' },
                    review_answers: { ar: 'مراجعة الإجابات', en: 'Review Answers' },
                    exam_intro: { ar: 'هذا اختبار لتقييم مستواك.', en: 'This is an exam to evaluate your level.' },
                    pass_required: { ar: 'النجاح مطلوب لفتح المرحلة التالية.', en: 'Passing is required to unlock the next stage.' },
                    time: { ar: 'الوقت', en: 'Time' },
                    min: { ar: 'د', en: 'm' },
                    open: { ar: 'مفتوح', en: 'Open' },
                    passing_score: { ar: 'النجاح', en: 'Pass Score' },
                    questions: { ar: 'الأسئلة', en: 'Questions' },
                    start_challenge: { ar: 'ابدأ التحدي الآن', en: 'Start Challenge Now' },
                    educational_doc: { ar: 'مستند تعليمي (للقراءة فقط)', en: 'Educational Document (Read Only)' },
                    protected: { ar: 'محمي', en: 'Protected' },
                    no_content: { ar: 'لا يوجد محتوى لعرضه', en: 'No content to display' },
                    // Retake Translations
                    retake_available: { ar: 'إعادة الامتحان متاحة!', en: 'Retake Available!' },
                    retake_msg: { ar: 'قام المعلم بفتح المجال لك لإعادة هذا الامتحان.', en: 'The teacher has allowed you to retake this exam.' },
                    retake_btn: { ar: 'إعادة الامتحان الآن', en: 'Retake Exam Now' },
                    review_prev_results: { ar: 'مراجعة النتيجة السابقة', en: 'Review Previous Result' },
                };
                if (!dict[key]) return key;
                return dict[key][this.locale] || dict[key]['ar'];
            },

            completeLesson(lessonId) {
                // FIX: Use native Fetch API to submit the form data including the CSRF token manually
                fetch(`/student/lesson/${lessonId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Ensure CSRF token is sent
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                     if (!response.ok) {
                        // Handle server errors (e.g., 500) that return HTML instead of JSON
                        console.error('Server responded with an error status:', response.status);
                        return response.text().then(text => {
                            // The error is often related to the backend not finding the table, which we fixed
                            // The failure to parse JSON is because it got HTML error page content
                            throw new Error('Completion failed. Server returned non-JSON response.');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if(data.success) {
                        this.completed = true;
                        console.log(data.message);
                        // Optional: Reload the page to refresh navigation/locks based on completion
                        // window.location.reload(); 
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Completion Error:', error);
                    alert('Error completing lesson. Check console.');
                });
            }
        }));
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Plyr on #player element
        const playerElement = document.getElementById('player');
        if (playerElement) {
            // Determine locale for Plyr
            const locale = localStorage.getItem('app_locale') || 'ar';
            
            // Translations for Plyr
            const i18n = locale === 'ar' ? {
                restart: 'إعادة',
                rewind: 'إرجاع {seektime}ث',
                play: 'تشغيل',
                pause: 'إيقاف',
                fastForward: 'تقديم {seektime}ث',
                seek: 'بحث',
                seekLabel: '{currentTime} من {duration}',
                played: 'تم التشغيل',
                buffered: 'تم التخزين المؤقت',
                currentTime: 'الوقت الحالي',
                duration: 'المدة',
                volume: 'الصوت',
                mute: 'كتم',
                unmute: 'إلغاء الكتم',
                enableCaptions: 'تفعيل الترجمة',
                disableCaptions: 'تعطيل الترجمة',
                download: 'تحميل',
                enterFullscreen: 'ملء الشاشة',
                exitFullscreen: 'خروج من ملء الشاشة',
                frameTitle: 'مشغل الفيديو لـ {title}',
                captions: 'الترجمة',
                settings: 'الإعدادات',
                pip: 'صورة داخل صورة',
                menuBack: 'العودة للقائمة السابقة',
                speed: 'السرعة',
                normal: 'عادي',
                quality: 'الجودة',
                loop: 'تكرار',
                start: 'البداية',
                end: 'النهاية',
                all: 'الكل',
                reset: 'إعادة تعيين',
                disabled: 'معطل',
                enabled: 'مفعل',
                advertisement: 'إعلان',
            } : null; // null uses default English

            const player = new Plyr('#player', {
                controls: [
                    'play-large', 'play', 'progress', 'current-time', 'duration', 
                    'mute', 'volume', 'captions', 'settings', 'pip', 'fullscreen'
                ],
                settings: ['captions', 'quality', 'speed'],
                speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] },
                keyboard: { focused: true, global: true },
                tooltips: { controls: true, seek: true },
                i18n: i18n,
                // Security Overrides
                youtube: { noCookie: true, rel: 0, showinfo: 0, iv_load_policy: 3, modestbranding: 1 },
                vimeo: { byline: false, portrait: false, title: false, speed: true, transparent: false }
            });
        }
    });
</script>
@endsection