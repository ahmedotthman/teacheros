@extends('layouts.admin')
@section('title', 'My Courses | إدارة دوراتي')

@section('content')
<div class="p-8 font-sans" x-data="coursesPage" :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white" x-text="t('my_courses')"></h1>
            <p class="text-slate-400 text-sm mt-1" x-text="t('courses_desc')"></p>
        </div>
        
        <button @click="openCreateModal()" 
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> <span x-text="t('new_course')"></span>
        </button>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden group hover:border-emerald-500/50 transition-all hover:-translate-y-1">
            <!-- Thumbnail & Status -->
            <div class="aspect-video bg-slate-900 relative">
                @if($course->thumbnail)
                    <img src="{{ asset($course->thumbnail) }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-700">
                        <i class="fa-solid fa-image text-4xl"></i>
                    </div>
                @endif
                
                <div class="absolute top-3 flex gap-2" :class="dir === 'rtl' ? 'right-3' : 'left-3'">
                    @if($course->status === 'published')
                        <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg shadow-emerald-500/20" x-text="t('published')"></span>
                    @else
                        <span class="bg-amber-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg shadow-amber-500/20" x-text="t('draft')"></span>
                    @endif
                </div>
            </div>

            <!-- Content -->
            <div class="p-5">
                <h3 class="font-bold text-white text-lg mb-2 truncate" title="{{ $course->title }}">{{ $course->title }}</h3>
                <div class="flex items-center gap-4 text-xs text-slate-400 mb-4">
                    {{-- FIX: Accessed via alias 'enrollments_count' or relationship count --}}
                    <span><i class="fa-solid fa-layer-group text-indigo-400"></i> {{ $course->chapters_count }} <span x-text="t('units')"></span></span>
                    <span><i class="fa-solid fa-users text-emerald-400"></i> {{ $course->enrollments_count ?? 0 }} <span x-text="t('student')"></span></span>
                </div>
                
                <div class="flex items-center justify-between border-t border-slate-700 pt-4">
                    <!-- FIXED LINE BELOW: Mixed PHP Logic with Alpine Text -->
                    <div class="text-white font-mono font-bold">
                        @if($course->price > 0)
                            ${{ $course->price }}
                        @else
                            <span x-text="t('free')"></span>
                        @endif
                    </div>
                    
                    <div class="flex gap-2">
                        <!-- LINK TO TEACHER WIZARD -->
                        <a href="{{ route('teacher.courses.curriculum', $course) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-pen-to-square"></i> <span x-text="t('edit_curriculum')"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center">
            <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-600 text-3xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-white font-bold mb-2" x-text="t('no_courses')"></h3>
            <p class="text-slate-400 text-sm" x-text="t('start_creating')"></p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $courses->links() }}
    </div>

    <!-- Create Modal -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         x-transition.opacity
         style="display: none;">
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-full max-w-md animate-fade-in-up" @click.away="showCreateModal = false">
            <h2 class="text-xl font-bold text-white mb-4" x-text="t('create_new_course')"></h2>
            
            <form action="{{ route('teacher.courses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('course_title')"></label>
                    <input type="text" name="title" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" :placeholder="t('course_title_ph')" required>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('level')"></label>
                        <select name="level" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none">
                            <option value="beginner" x-text="t('beginner')"></option>
                            <option value="intermediate" x-text="t('intermediate')"></option>
                            <option value="advanced" x-text="t('advanced')"></option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('price')"></label>
                        <input type="number" name="price" value="0" min="0" step="1" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none">
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition-all" x-text="t('start_creating_btn')"></button>
                    <button type="button" @click="showCreateModal = false" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 rounded-xl font-bold transition-all" x-text="t('cancel')"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('coursesPage', () => ({
            showCreateModal: false,
            
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    my_courses: { ar: 'دوراتي التعليمية', en: 'My Courses' },
                    courses_desc: { ar: 'قم بإدارة المحتوى، الأسعار، وحالة النشر لدوراتك.', en: 'Manage content, pricing, and publishing status of your courses.' },
                    new_course: { ar: 'دورة جديدة', en: 'New Course' },
                    published: { ar: 'منشور', en: 'Published' },
                    draft: { ar: 'مسودة', en: 'Draft' },
                    units: { ar: 'وحدات', en: 'Units' },
                    student: { ar: 'طالب', en: 'Students' },
                    free: { ar: 'مجاني', en: 'Free' },
                    edit_curriculum: { ar: 'تعديل المنهج', en: 'Edit Curriculum' },
                    no_courses: { ar: 'لا توجد دورات بعد', en: 'No courses yet' },
                    start_creating: { ar: 'ابدأ بإنشاء دورتك الأولى وانشر المعرفة!', en: 'Start creating your first course and share knowledge!' },
                    create_new_course: { ar: 'إنشاء دورة جديدة', en: 'Create New Course' },
                    course_title: { ar: 'عنوان الدورة', en: 'Course Title' },
                    course_title_ph: { ar: 'مثال: مقدمة في الفيزياء...', en: 'Ex: Introduction to Physics...' },
                    level: { ar: 'المستوى', en: 'Level' },
                    beginner: { ar: 'مبتدئ', en: 'Beginner' },
                    intermediate: { ar: 'متوسط', en: 'Intermediate' },
                    advanced: { ar: 'متقدم', en: 'Advanced' },
                    price: { ar: 'السعر ($)', en: 'Price ($)' },
                    start_creating_btn: { ar: 'بدء الإنشاء', en: 'Start Creating' },
                    cancel: { ar: 'إلغاء', en: 'Cancel' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },

            openCreateModal() {
                this.showCreateModal = true;
            }
        }));
    });
</script>
@endsection