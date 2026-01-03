@extends('layouts.admin')
@section('title', 'Leaderboard | ساحة الأساطير')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div x-data="leaderboardPage" :dir="dir" :lang="locale" class="arena-wrapper font-sans">
    
    <style>
        /* --- GODS ARENA THEME --- */
        :root {
            --gold: #fbbf24;
            --gold-glow: rgba(251, 191, 36, 0.6);
            --gold-shadow: rgba(251, 191, 36, 0.2);
            --silver: #e2e8f0;
            --silver-glow: rgba(226, 232, 240, 0.5);
            --bronze: #d97706;
            --bronze-glow: rgba(217, 119, 6, 0.5);
            --deep-space: #0f172a;
            --card-bg: #1e293b;
        }

        /* Dynamic Font Selection */
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }

        .arena-wrapper {
            min-height: 100vh;
            background-color: var(--deep-space);
            background-image: 
                radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 60%),
                radial-gradient(circle at 50% 100%, rgba(16, 185, 129, 0.1) 0%, transparent 60%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            color: white;
            overflow-x: hidden;
            padding-bottom: 4rem;
        }

        /* --- THE PODIUM (Left Column) --- */
        .podium-container {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 1.5rem;
            perspective: 1200px;
            height: 100%;
            min-height: 500px; /* Increased for grandeur */
            padding-top: 2rem;
        }

        .god-card {
            position: relative;
            width: 140px; 
            text-align: center;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 10;
            transform-style: preserve-3d;
        }
        
        /* Hover Effect: The "Godly" Lift */
        .god-card:hover {
            transform: translateY(-20px) scale(1.1) rotateX(5deg);
            z-index: 50;
        }

        .god-card.empty { opacity: 0.3; filter: grayscale(1); pointer-events: none; }

        /* Avatar Container with Glow Ring */
        .avatar-wrapper {
            position: relative;
            width: 100px; height: 100px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            padding: 4px; /* Space for gradient border */
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
            box-shadow: 0 0 0 1px rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .avatar-inner {
            width: 100%; height: 100%;
            border-radius: 50%;
            background: var(--card-bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 900;
            position: relative;
            z-index: 2;
            overflow: hidden;
            border: 4px solid var(--border-color);
            box-shadow: 0 0 20px var(--shadow-color);
        }

        /* Rank 1 Specifics */
        .rank-1 .avatar-wrapper { width: 130px; height: 130px; }
        .rank-1 .avatar-inner { 
            --border-color: var(--gold); --shadow-color: var(--gold-glow);
            background: radial-gradient(circle at 30% 30%, #fffbeb, #fbbf24);
            color: #78350f;
            text-shadow: 0 2px 0 rgba(255,255,255,0.5);
        }
        
        /* Rank 2 Specifics */
        .rank-2 .avatar-inner { 
            --border-color: var(--silver); --shadow-color: var(--silver-glow);
            background: radial-gradient(circle at 30% 30%, #f8fafc, #94a3b8);
            color: #334155;
        }

        /* Rank 3 Specifics */
        .rank-3 .avatar-inner { 
            --border-color: var(--bronze); --shadow-color: var(--bronze-glow);
            background: radial-gradient(circle at 30% 30%, #fff7ed, #d97706);
            color: #451a03;
        }

        /* Crown Animation */
        .crown-container {
            position: absolute; top: -50px; left: 50%; transform: translateX(-50%);
            z-index: 20;
            filter: drop-shadow(0 0 15px var(--gold));
            animation: float 4s ease-in-out infinite;
        }
        .crown-icon { font-size: 3.5rem; color: var(--gold); }

        /* Pedestal Base - Sci-Fi Pillar Style */
        .pedestal {
            width: 100%;
            position: relative;
            background: linear-gradient(180deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-top: 4px solid var(--rank-color);
            border-radius: 12px 12px 4px 4px;
            box-shadow: 
                0 10px 30px -10px rgba(0,0,0,0.5),
                0 -2px 20px var(--glow-color),
                inset 0 10px 20px rgba(255,255,255,0.05);
            display: flex; flex-direction: column; align-items: center;
            padding-top: 1.5rem;
            transition: box-shadow 0.3s ease;
        }

        .god-card:hover .pedestal {
            box-shadow: 
                0 20px 50px -10px rgba(0,0,0,0.6),
                0 -5px 40px var(--glow-color),
                inset 0 0 30px var(--glow-color);
        }

        /* Rank Number on Pedestal */
        .rank-number {
            font-size: 4rem; font-weight: 900; line-height: 1;
            background: linear-gradient(to bottom, #fff, rgba(255,255,255,0.1));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            opacity: 0.3; margin-bottom: 0.5rem;
        }

        /* Pedestal Heights */
        .rank-1 .pedestal { height: 280px; --rank-color: var(--gold); --glow-color: var(--gold-shadow); }
        .rank-2 .pedestal { height: 210px; --rank-color: var(--silver); --glow-color: rgba(148, 163, 184, 0.2); }
        .rank-3 .pedestal { height: 170px; --rank-color: var(--bronze); --glow-color: rgba(180, 83, 9, 0.2); }

        /* Particles Effect (Simple CSS) */
        .particles {
            position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity 0.3s;
        }
        .god-card:hover .particles { opacity: 1; }
        
        .particle {
            position: absolute; width: 4px; height: 4px; background: white; border-radius: 50%;
            animation: rise 2s infinite linear; bottom: 0;
        }
        .particle:nth-child(1) { left: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 50%; animation-delay: 0.5s; width: 6px; height: 6px; }
        .particle:nth-child(3) { left: 80%; animation-delay: 1s; }

        /* --- LIST ROWS (Right Column) --- */
        .ranking-list {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 1rem;
            direction: ltr; /* Keeps scrollbar on right always */
        }
        /* Fix row direction based on parent */
        [dir="rtl"] .ranking-list > * { direction: rtl; }
        [dir="ltr"] .ranking-list > * { direction: ltr; }

        .ranking-list::-webkit-scrollbar { width: 6px; }
        .ranking-list::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); border-radius: 10px; }
        .ranking-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
        .ranking-list::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }

        .hero-row {
            display: flex; align-items: center;
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 0.75rem; padding: 0.75rem 1rem;
            border-radius: 1rem; transition: all 0.2s ease;
            opacity: 0; transform: translateX(20px);
            animation: slideInRight 0.5s forwards;
        }
        .hero-row:hover {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(99, 102, 241, 0.5);
            transform: scale(1.02) !important;
        }
        .hero-row.is-me {
            background: linear-gradient(90deg, rgba(79, 70, 229, 0.15), rgba(30, 41, 59, 0.4));
            border-right: 4px solid #6366f1;
        }
        [dir="ltr"] .hero-row.is-me {
            border-right: none; border-left: 4px solid #6366f1;
        }

        .rank-badge {
            width: 28px; height: 28px;
            display: flex; alignItems: center; justify-content: center;
            font-weight: 900; color: #64748b; background: rgba(0,0,0,0.2);
            border-radius: 0.5rem; margin-left: 0.75rem; font-size: 0.9rem;
        }
        [dir="ltr"] .rank-badge { margin-left: 0; margin-right: 0.75rem; }

        @keyframes float { 0%, 100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, -10px); } }
        @keyframes slideInRight { to { opacity: 1; transform: translateX(0); } }
        @keyframes rise { 0% { transform: translateY(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-100px); opacity: 0; } }
        @keyframes shine { 0% { background-position: -200% center; } 100% { background-position: 200% center; } }

        .text-shine {
            background: linear-gradient(to right, #fbbf24 20%, #fef3c7 40%, #fbbf24 60%);
            background-size: 200% auto;
            color: #000;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 4s linear infinite;
        }
    </style>

    <!-- HEADER -->
    <div class="pt-12 pb-8 text-center relative z-10">
        <h2 class="text-5xl font-black mb-2 tracking-tight text-white drop-shadow-lg">
            <span x-text="t('arena_of')"></span> <span class="text-shine" x-text="t('legends')"></span>
        </h2>
    </div>

    <!-- MAIN CONTENT GRID -->
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

        <!-- LEFT COLUMN: THE PODIUM (TOP 3) -->
        <div class="order-1 lg:order-1 relative">
            
            <div class="podium-container">
                
                @if($leaders->isNotEmpty())
                    
                    <!-- 2ND PLACE -->
                    @if(isset($leaders[1]))
                        <div class="god-card rank-2">
                            <div class="avatar-wrapper">
                                <div class="avatar-inner">
                                    {{ substr($leaders[1]->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="pedestal">
                                <div class="rank-number">2</div>
                                <div class="font-bold text-white text-sm px-2 truncate w-full mb-1">{{ $leaders[1]->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-auto" x-text="t('warrior')"></div>
                                
                                <div class="mb-4 bg-slate-800/80 px-3 py-1 rounded-full text-xs text-slate-300 font-mono border border-slate-700 shadow-inner">
                                    {{ $leaders[1]->trophies }} 🏆
                                </div>
                                
                                <!-- Particles -->
                                <div class="particles">
                                    <div class="particle"></div><div class="particle"></div><div class="particle"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="god-card rank-2 empty opacity-20">
                            <div class="avatar-wrapper"><div class="avatar-inner border-dashed border-slate-600 bg-transparent text-slate-600">?</div></div>
                            <div class="pedestal bg-slate-800/30"></div>
                        </div>
                    @endif

                    <!-- 1ST PLACE -->
                    @if(isset($leaders[0]))
                        <div class="god-card rank-1">
                            <div class="crown-container">
                                <i class="fa-solid fa-crown crown-icon"></i>
                            </div>
                            <div class="avatar-wrapper">
                                <div class="avatar-inner">
                                    {{ substr($leaders[0]->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="pedestal">
                                <div class="rank-number">1</div>
                                <div class="font-black text-white text-lg px-2 truncate w-full mb-1">{{ $leaders[0]->name }}</div>
                                <div class="text-xs text-yellow-300 font-bold uppercase tracking-wider mb-auto" x-text="t('legend')"></div>
                                
                                <div class="mb-6 bg-gradient-to-r from-yellow-600/20 to-yellow-500/20 border border-yellow-500/50 px-4 py-1.5 rounded-full text-sm text-yellow-200 font-black shadow-[0_0_15px_rgba(234,179,8,0.2)]">
                                    {{ $leaders[0]->trophies }} 🏆
                                </div>

                                <!-- Particles -->
                                <div class="particles">
                                    <div class="particle" style="background: #fbbf24"></div>
                                    <div class="particle" style="background: #fbbf24; left: 60%"></div>
                                    <div class="particle" style="background: #fbbf24; left: 40%"></div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- 3RD PLACE -->
                    @if(isset($leaders[2]))
                        <div class="god-card rank-3">
                            <div class="avatar-wrapper">
                                <div class="avatar-inner">
                                    {{ substr($leaders[2]->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="pedestal">
                                <div class="rank-number">3</div>
                                <div class="font-bold text-white text-sm px-2 truncate w-full mb-1">{{ $leaders[2]->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-auto" x-text="t('hero')"></div>
                                
                                <div class="mb-4 bg-slate-800/80 px-3 py-1 rounded-full text-xs text-slate-300 font-mono border border-slate-700 shadow-inner">
                                    {{ $leaders[2]->trophies }} 🏆
                                </div>

                                <!-- Particles -->
                                <div class="particles">
                                    <div class="particle"></div><div class="particle"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="god-card rank-3 empty opacity-20">
                            <div class="avatar-wrapper"><div class="avatar-inner border-dashed border-slate-600 bg-transparent text-slate-600">?</div></div>
                            <div class="pedestal bg-slate-800/30"></div>
                        </div>
                    @endif
                @else
                    <div class="text-center text-slate-500 font-bold w-full pb-20" x-text="t('no_heroes')"></div>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN: THE LIST (RANK 4+) & MY STATS -->
        <div class="order-2 lg:order-2 flex flex-col gap-6 h-full min-h-[500px]">
            
            <!-- CURRENT USER STATS (Sticky Top) -->
            <div class="bg-indigo-900/80 backdrop-blur-xl border border-indigo-500/30 rounded-2xl p-5 flex items-center justify-between shadow-2xl transform hover:scale-[1.02] transition-transform duration-300 relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center font-black text-2xl shadow-lg text-white border-2 border-indigo-400/30">
                        #{{ $myRank }}
                    </div>
                    <div :class="locale === 'ar' ? 'text-right' : 'text-left'">
                        <div class="text-white font-bold text-lg" x-text="t('{{ $myRank === 1 ? 'you_hero' : 'you' }}')"></div>
                        <div class="text-xs text-indigo-300 font-medium" x-text="t('keep_climbing')"></div>
                    </div>
                </div>
                <div class="relative z-10" :class="locale === 'ar' ? 'text-left' : 'text-right'">
                    <div class="text-3xl font-black text-white leading-none drop-shadow-md">{{ $currentUser->trophies }}</div>
                    <div class="text-[10px] text-indigo-300 font-bold uppercase tracking-wider mt-1" x-text="t('total_trophies')"></div>
                </div>
            </div>

            <!-- SCROLLABLE LIST -->
            <div class="ranking-list flex-1" :class="locale === 'ar' ? 'pr-2' : 'pl-2'">
                @forelse($leaders->skip(3) as $index => $leader)
                    <div class="hero-row {{ $leader->id === $currentUser->id ? 'is-me' : '' }}" 
                         style="animation-delay: {{ $index * 0.05 }}s">
                        
                        <!-- 
                            FIXED: Laravel collections preserve keys when using skip().
                            The first item in skip(3) has key 3.
                            So we use $index + 1 to get rank 4.
                        -->
                        <div class="rank-badge">{{ $index + 1 }}</div>

                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-slate-300 font-bold border border-slate-600 flex-shrink-0"
                             :class="locale === 'ar' ? 'mr-4 ml-3' : 'ml-4 mr-3'">
                            {{ substr($leader->name, 0, 1) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-200 text-sm truncate">{{ $leader->name }}</span>
                                @if($leader->id === $currentUser->id)
                                    <span class="bg-indigo-500/20 text-indigo-300 text-[10px] px-2 py-0.5 rounded border border-indigo-500/30" x-text="t('you')"></span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1 text-[10px] text-slate-500 mt-0.5">
                                <i class="fa-solid fa-fire text-orange-500"></i> {{ $leader->streak }} <span x-text="t('days')"></span>
                            </div>
                        </div>

                        <div class="font-black text-white text-base flex items-center gap-1.5 flex-shrink-0 bg-black/20 px-3 py-1 rounded-lg border border-white/5">
                            {{ $leader->trophies }} 
                            <i class="fa-solid fa-trophy text-yellow-500 text-xs"></i>
                        </div>
                    </div>
                @empty
                    @if($leaders->count() > 3)
                    @elseif($leaders->count() <= 3 && $leaders->count() > 0)
                        <div class="text-center py-12 text-slate-500 text-sm border-2 border-dashed border-slate-700 rounded-xl">
                            <i class="fa-solid fa-user-astronaut text-4xl mb-3 opacity-50"></i>
                            <div x-text="t('rest_soon')"></div>
                        </div>
                    @endif
                @endforelse
            </div>

        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('leaderboardPage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    arena_of: { ar: 'ساحة', en: 'Arena of' },
                    legends: { ar: 'الأساطير', en: 'Legends' },
                    legend: { ar: 'الأسطورة', en: 'THE LEGEND' },
                    warrior: { ar: 'محارب', en: 'WARRIOR' },
                    hero: { ar: 'بطل', en: 'HERO' },
                    no_heroes: { ar: 'لا يوجد أبطال حتى الآن...', en: 'No heroes yet...' },
                    you_hero: { ar: 'أنت (البطل)', en: 'You (The Hero)' },
                    keep_climbing: { ar: 'استمر في الصعود نحو القمة!', en: 'Keep climbing to the top!' },
                    total_trophies: { ar: 'مجموع الكؤوس', en: 'TOTAL TROPHIES' },
                    you: { ar: 'أنت', en: 'You' },
                    days: { ar: 'يوم', en: 'Days' },
                    rest_soon: { ar: 'بقية الأبطال سيظهرون هنا قريباً...', en: 'More heroes will appear here soon...' }
                };
                return dict[key][this.locale] || dict[key]['ar'];
            }
        }));
    });
</script>
@endsection