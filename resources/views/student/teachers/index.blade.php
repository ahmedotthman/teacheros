@extends('layouts.admin')
@section('title', '')

@section('content')
<div class="min-h-screen relative overflow-hidden bg-[#020617]" x-data="{
    translations: {
        explore: { ar: 'استكشاف', en: 'Explore' },
        empty_arena: { ar: 'الساحة فارغة', en: 'Arena is Empty' },
        no_teachers: { ar: 'لم ينضم أي معلمين إلى الأكاديمية بعد.', en: 'No teachers have joined the academy yet.' },
        physics_master: { ar: 'أستاذ الفيزياء', en: 'PHYSICS MASTER' },
        chemistry_expert: { ar: 'خبير الكيمياء', en: 'CHEMISTRY EXPERT' }
    },
    t(key) { return this.translations[key][this.locale] || this.translations[key]['ar']; }
}">

    <!-- === SPLIT BACKGROUNDS === -->
    <!-- Right Half (Physics) -->
    <div class="absolute inset-0 rtl:left-1/2 rtl:right-0 ltr:right-1/2 ltr:left-0 bg-slate-900 overflow-hidden">
        <div class="absolute top-[-20%] right-[-20%] w-[80%] h-[80%] bg-indigo-500/10 rounded-full blur-[150px] animate-pulse"></div>
        <div class="absolute bottom-0 right-0 p-20 opacity-[0.03] text-white transform rotate-12 scale-150 pointer-events-none">
            <i class="fa-solid fa-atom text-9xl"></i>
        </div>
        <div class="absolute top-10 right-10 text-[20vw] md:text-[12vw] font-black text-white/5 pointer-events-none select-none leading-none">PHY</div>
    </div>

    <!-- Left Half (Chemistry) -->
    <div class="absolute inset-0 rtl:right-1/2 rtl:left-0 ltr:left-1/2 ltr:right-0 bg-emerald-950 overflow-hidden border-b-4 md:border-b-0 md:border-l-4 border-black/20">
        <div class="absolute bottom-[-20%] left-[-20%] w-[80%] h-[80%] bg-emerald-500/10 rounded-full blur-[150px] animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute top-0 left-0 p-20 opacity-[0.03] text-white transform -rotate-12 scale-150 pointer-events-none">
            <i class="fa-solid fa-flask text-9xl"></i>
        </div>
        <div class="absolute bottom-10 left-10 text-[20vw] md:text-[12vw] font-black text-white/5 pointer-events-none select-none leading-none">CHEM</div>
    </div>

    <!-- Center Divider -->
    <div class="absolute left-1/2 top-0 bottom-0 w-[2px] hidden md:block z-0">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/20 to-transparent"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-1 h-1/2 bg-white/50 blur-lg"></div>
    </div>

    <!-- === CONTENT GRID === -->
    <div class="relative z-10 w-full min-h-screen p-4 md:p-0 flex items-center justify-center">
        <div class="w-full max-w-[1800px] grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-0 h-full">
            @forelse($teachers as $index => $teacher)
                @php
                    $isPhysics = ($index % 2 == 0);
                    $themeColor = $isPhysics ? 'text-indigo-400' : 'text-emerald-400';
                    $borderColor = $isPhysics ? 'group-hover:border-indigo-500/50' : 'group-hover:border-emerald-500/50';
                    $shadowColor = $isPhysics ? 'group-hover:shadow-indigo-500/20' : 'group-hover:shadow-emerald-500/20';
                    $btnBg = $isPhysics ? 'bg-indigo-600 hover:bg-indigo-500' : 'bg-emerald-600 hover:bg-emerald-500';
                    $sidePadding = $isPhysics ? 'md:pr-12 lg:pr-24 md:pl-6' : 'md:pl-12 lg:pl-24 md:pr-6';
                @endphp

                <div class="w-full h-full flex items-center justify-center py-12 {{ $sidePadding }}">
                    <a href="{{ route('student.teachers.show', $teacher->id) }}" class="group relative w-full max-w-md h-[600px] perspective-1000 block">
                        <div class="relative w-full h-full transition-all duration-500 transform group-hover:-translate-y-4 group-hover:scale-[1.02]">
                            <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-xl rounded-[3rem] border border-white/10 overflow-hidden shadow-2xl transition-all duration-500 {{ $borderColor }} {{ $shadowColor }} group-hover:shadow-[0_20px_60px_rgba(0,0,0,0.5)]">
                                
                                <!-- Image Area -->
                                <div class="absolute top-0 left-0 w-full h-[70%]">
                                    @if($teacher->avatar)
                                        <img src="{{ asset($teacher->avatar) }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-all duration-700 grayscale group-hover:grayscale-0">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-slate-800">
                                            <span class="text-9xl font-black {{ $themeColor }} opacity-20">{{ substr($teacher->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/20 to-transparent"></div>
                                </div>

                                <!-- Info Content -->
                                <div class="absolute bottom-0 left-0 w-full h-[35%] p-8 flex flex-col justify-end text-center rtl:md:text-right ltr:md:text-left">
                                    <div class="mb-2 opacity-0 group-hover:opacity-100 transition-all duration-500 translate-y-4 group-hover:translate-y-0">
                                        <span class="inline-block px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold text-white tracking-widest uppercase" x-text="{{ $isPhysics ? 'true' : 'false' }} ? t('physics_master') : t('chemistry_expert')"></span>
                                    </div>
                                    
                                    <h2 class="text-4xl md:text-5xl font-black text-white mb-2 leading-none group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r {{ $isPhysics ? 'from-indigo-400 to-cyan-300' : 'from-emerald-400 to-teal-300' }} transition-all">
                                        {{ $teacher->name }}
                                    </h2>
                                    
                                    <div class="flex items-center justify-center gap-4 text-slate-400 text-sm font-bold mb-6" :class="dir === 'rtl' ? 'md:justify-start' : 'md:justify-start'">
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-users {{ $themeColor }}"></i> {{ $teacher->followers_count ?? 0 }}
                                        </span>
                                        <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-book-open text-white"></i> {{ $teacher->taught_courses_count ?? 0 }}
                                        </span>
                                    </div>
                                    
                                    <div class="w-full h-14 rounded-2xl flex items-center justify-center font-bold text-white text-lg shadow-lg transform translate-y-20 group-hover:translate-y-0 transition-transform duration-500 {{ $btnBg }}">
                                        <span x-text="t('explore')"></span>
                                        <i class="fa-solid fa-arrow-left transition-transform rtl:mr-2 ltr:ml-2 rtl:rotate-0 ltr:rotate-180"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full h-screen flex flex-col items-center justify-center text-center relative z-20">
                    <h3 class="text-3xl font-black text-white mb-4" x-text="t('empty_arena')"></h3>
                    <p class="text-slate-400 text-lg" x-text="t('no_teachers')"></p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection