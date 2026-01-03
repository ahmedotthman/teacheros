@extends('layouts.admin') 
{{-- Change 'layouts.student' to 'layouts.app' or whatever your master layout is named --}}

@section('title', 'PhET Lab | المعمل ')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');

    /* --- Lab Specific Styles --- */
    .lab-card {
        background: rgba(30, 41, 59, 0.6); /* Slate-800 with opacity */
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    /* Green scanning line effect on hover */
    .lab-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 2px;
        background: linear-gradient(90deg, transparent, #10b981, transparent);
        transform: translateX(-100%);
        transition: transform 0.5s ease;
    }
    
    .lab-card:hover {
        border-color: rgba(16, 185, 129, 0.4);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
    }
    
    .lab-card:hover::before {
        transform: translateX(100%);
    }

    /* Simulation Frame Wrapper (16:9 Aspect Ratio) */
    .sim-frame-wrapper {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; 
        background: #000;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #334155;
    }
    
    .sim-frame-wrapper iframe {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        border: none;
        opacity: 0.8;
        transition: opacity 0.3s;
    }
    
    .lab-card:hover iframe { 
        opacity: 1; 
    }

    /* CRT/Scanline Effect overlay */
    .scanlines {
        background: linear-gradient(
            to bottom,
            rgba(255,255,255,0),
            rgba(255,255,255,0) 50%,
            rgba(0,0,0,0.1) 50%,
            rgba(0,0,0,0.1)
        );
        background-size: 100% 4px;
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        pointer-events: none;
        z-index: 10;
    }

    /* Status Dot */
    .status-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background-color: #ef4444; /* Offline/Standby */
        box-shadow: 0 0 5px #ef4444;
        transition: all 0.3s;
    }
    
    .lab-card:hover .status-dot {
        background-color: #10b981; /* Online/Active */
        box-shadow: 0 0 8px #10b981;
    }

    /* Tech Deco Line */
    .tech-line {
        height: 1px;
        background: linear-gradient(90deg, #10b981, transparent);
        margin-top: 4px;
        width: 50px;
    }

    /* Font for headings */
    .font-tech {
        font-family: 'Orbitron', sans-serif;
    }
</style>
@endsection

@section('content')
<div x-data="phetPage" :dir="dir" :lang="locale" class="p-8 h-full overflow-y-auto custom-scrollbar relative font-sans">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <!-- Background Grid Effect (Optional, depends on if Layout has it) -->
    <div class="absolute inset-0 pointer-events-none opacity-[0.03]" 
         style="background-image: linear-gradient(#6366f1 1px, transparent 1px), linear-gradient(90deg, #6366f1 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    <!-- Page Header / Intro -->
    <div class="mb-10 relative z-10 flex flex-col md:flex-row justify-between items-end gap-6">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 font-tech tracking-wide flex items-center gap-3">
                <span x-text="t('lab_title')"></span>
                <span class="text-xs bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-1 rounded font-sans">V 2.0</span>
            </h2>
            <p class="text-slate-400 font-medium max-w-2xl" x-text="t('lab_desc')"></p>
            <div class="h-1 w-24 bg-gradient-to-r from-emerald-500 to-transparent mt-4 rounded-full"></div>
        </div>
        
        <!-- Online Status Badge -->
        <div class="hidden md:flex items-center gap-3 bg-slate-800/50 px-4 py-2 rounded-xl border border-slate-700/50">
            <span class="text-xs font-bold text-slate-400" x-text="t('system_status')"></span>
            <span class="text-xs font-bold text-emerald-400 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span x-text="t('online')"></span>
            </span>
        </div>
    </div>

    <!-- Section 1: Electrical Circuits -->
    <div class="mb-12 relative z-10">
        <div class="flex items-center gap-3 mb-6 border-b border-slate-800 pb-4">
            <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400 border border-emerald-500/20">
                <i class="fa-solid fa-bolt text-lg"></i>
            </div>
            <h3 class="text-xl font-bold text-white" x-text="t('section_electricity')"></h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Card 1: Circuit Construction -->
            <div class="lab-card rounded-2xl p-4 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-200 text-sm" x-text="t('sim_dc')"></h4>
                        <div class="tech-line"></div>
                    </div>
                    <div class="status-dot"></div>
                </div>
                <div class="sim-frame-wrapper">
                    <div class="scanlines"></div>
                    <iframe src="https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_en.html" allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-[10px] text-slate-500 font-mono font-bold tracking-wider">CODE: CCK-DC</span>
                    <a href="https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_en.html" target="_blank" class="text-xs bg-slate-700 hover:bg-emerald-600 text-white px-3 py-1.5 rounded transition-colors font-bold flex items-center gap-2">
                        <span x-text="t('fullscreen')"></span> <i class="fa-solid fa-expand"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: Ohm's Law -->
            <div class="lab-card rounded-2xl p-4 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-200 text-sm" x-text="t('sim_ohms')"></h4>
                        <div class="tech-line"></div>
                    </div>
                    <div class="status-dot"></div>
                </div>
                <div class="sim-frame-wrapper">
                    <div class="scanlines"></div>
                    <iframe src="https://phet.colorado.edu/sims/html/ohms-law/latest/ohms-law_en.html" allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-[10px] text-slate-500 font-mono font-bold tracking-wider">CODE: OHM-01</span>
                    <a href="https://phet.colorado.edu/sims/html/ohms-law/latest/ohms-law_en.html" target="_blank" class="text-xs bg-slate-700 hover:bg-emerald-600 text-white px-3 py-1.5 rounded transition-colors font-bold flex items-center gap-2">
                        <span x-text="t('fullscreen')"></span> <i class="fa-solid fa-expand"></i>
                    </a>
                </div>
            </div>

            <!-- Card 3: Resistance -->
            <div class="lab-card rounded-2xl p-4 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-200 text-sm" x-text="t('sim_resistance')"></h4>
                        <div class="tech-line"></div>
                    </div>
                    <div class="status-dot"></div>
                </div>
                <div class="sim-frame-wrapper">
                    <div class="scanlines"></div>
                    <iframe src="https://phet.colorado.edu/sims/html/resistance-in-a-wire/latest/resistance-in-a-wire_en.html" allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-[10px] text-slate-500 font-mono font-bold tracking-wider">CODE: RES-W</span>
                    <a href="https://phet.colorado.edu/sims/html/resistance-in-a-wire/latest/resistance-in-a-wire_en.html" target="_blank" class="text-xs bg-slate-700 hover:bg-emerald-600 text-white px-3 py-1.5 rounded transition-colors font-bold flex items-center gap-2">
                        <span x-text="t('fullscreen')"></span> <i class="fa-solid fa-expand"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Section 2: Magnetism -->
    <div class="mb-12 relative z-10">
        <div class="flex items-center gap-3 mb-6 border-b border-slate-800 pb-4">
            <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20">
                <i class="fa-solid fa-magnet text-lg"></i>
            </div>
            <h3 class="text-xl font-bold text-white" x-text="t('section_magnetism')"></h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Card 4: Faraday -->
            <div class="lab-card rounded-2xl p-4 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-200 text-sm" x-text="t('sim_faraday')"></h4>
                        <div class="tech-line" style="background: linear-gradient(90deg, #3b82f6, transparent);"></div>
                    </div>
                    <div class="status-dot"></div>
                </div>
                <div class="sim-frame-wrapper">
                    <div class="scanlines"></div>
                    <iframe src="https://phet.colorado.edu/sims/html/faradays-law/latest/faradays-law_en.html" allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-[10px] text-slate-500 font-mono font-bold tracking-wider">CODE: FRD-LAW</span>
                    <a href="https://phet.colorado.edu/sims/html/faradays-law/latest/faradays-law_en.html" target="_blank" class="text-xs bg-slate-700 hover:bg-blue-600 text-white px-3 py-1.5 rounded transition-colors font-bold flex items-center gap-2">
                        <span x-text="t('fullscreen')"></span> <i class="fa-solid fa-expand"></i>
                    </a>
                </div>
            </div>

             <!-- Card 5: Generator -->
             <div class="lab-card rounded-2xl p-4 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-200 text-sm" x-text="t('sim_generator')"></h4>
                        <div class="tech-line" style="background: linear-gradient(90deg, #3b82f6, transparent);"></div>
                    </div>
                    <div class="status-dot"></div>
                </div>
                <div class="sim-frame-wrapper">
                    <div class="scanlines"></div>
                    <iframe src="https://phet.colorado.edu/sims/html/generator/latest/generator_en.html" allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-[10px] text-slate-500 font-mono font-bold tracking-wider">CODE: GEN-AC</span>
                    <a href="https://phet.colorado.edu/sims/html/generator/latest/generator_en.html" target="_blank" class="text-xs bg-slate-700 hover:bg-blue-600 text-white px-3 py-1.5 rounded transition-colors font-bold flex items-center gap-2">
                        <span x-text="t('fullscreen')"></span> <i class="fa-solid fa-expand"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('phetPage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    lab_title: { ar: 'المعمل الافتراضي', en: 'Virtual Lab' },
                    lab_desc: { ar: 'مرحباً بك في وحدة المحاكاة الفيزيائية المتقدمة. اختر الوحدة أدناه لبدء التجربة.', en: 'Welcome to the Advanced Physics Simulation Unit. Select a module below to begin.' },
                    system_status: { ar: 'حالة النظام:', en: 'System Status:' },
                    online: { ar: 'متصل', en: 'Online' },
                    section_electricity: { ar: 'الكهرباء والتيار (Electricity)', en: 'Electricity & Current' },
                    section_magnetism: { ar: 'المغناطيسية (Magnetism)', en: 'Magnetism' },
                    sim_dc: { ar: 'توصيل الدوائر (DC)', en: 'Circuit Construction (DC)' },
                    sim_ohms: { ar: 'قانون أوم (Ohm\'s Law)', en: 'Ohm\'s Law' },
                    sim_resistance: { ar: 'المقاومة النوعية', en: 'Resistance in a Wire' },
                    sim_faraday: { ar: 'قانون فاراداي', en: 'Faraday\'s Law' },
                    sim_generator: { ar: 'المولد الكهربي (Generator)', en: 'Generator' },
                    fullscreen: { ar: 'ملء الشاشة', en: 'Fullscreen' },
                };
                return dict[key][this.locale] || dict[key]['ar'];
            }
        }));
    });
</script>
@endsection