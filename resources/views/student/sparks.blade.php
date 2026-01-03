@extends('layouts.admin')

@section('title', 'Sparks | سباركس ')

@section('content')
<div x-data="sparksLab" x-init="initLab()" class="h-full w-full relative font-sans text-slate-200 bg-[#020408]">

    {{-- 1. ADVANCED STYLES & SHADERS --}}
    <style>
        /* Font Support - Adding Cairo for Arabic */
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&family=Cairo:wght@400;600;700;900&display=swap');

        :root {
            --neon-cyan: #00f3ff;
            --neon-pink: #ff00ff;
            --neon-gold: #ffd700;
            --neon-red: #ff0055;
            --bg-void: #050505;
        }

        /* Use Cairo for Arabic, Fredoka for English numbers/text */
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        
        /* Force Cairo for Arabic text specifically if needed */
        [lang="ar"] { font-family: 'Cairo', sans-serif; }

        /* SVG Filters & Utilities */
        .glass-panel {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #020408; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; border: 2px solid #020408; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #38bdf8; }

        /* Animation Classes */
        .pulse-slow { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        
        .float-anim { animation: float 6s ease-in-out infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .wiggle { animation: wiggle 2s linear infinite; }
        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
    </style>

    {{-- 2. LOADING SCREEN --}}
    <div x-show="loading" 
         class="absolute inset-0 z-[100] flex flex-col items-center justify-center bg-[#020408] transition-opacity duration-700"
         x-transition:leave="opacity-0">
        <div class="relative w-32 h-32 mb-8">
            <div class="absolute inset-0 border-t-4 border-emerald-500 rounded-full animate-spin"></div>
            <div class="absolute inset-4 border-t-4 border-cyan-500 rounded-full animate-spin" style="animation-direction: reverse; animation-duration: 1.5s;"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <i class="fa-solid fa-rocket text-4xl text-white animate-bounce"></i>
            </div>
        </div>
        <div class="text-2xl font-bold tracking-widest text-emerald-400" x-text="t('loading_title')"></div>
        <div class="text-sm font-mono text-slate-500 mt-2" x-text="t('loading_desc')"></div>
    </div>

    {{-- 3. MAIN DASHBOARD (Grid View) --}}
    <div x-show="!activeSim" 
         x-transition:enter="transition ease-out duration-500 delay-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="p-8 h-full overflow-y-auto custom-scrollbar relative z-10">
        
        <header class="mb-12 flex flex-col md:flex-row justify-between items-end border-b border-slate-800 pb-8 gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-emerald-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-emerald-500/20 transform rotate-3 hover:rotate-0 transition-all duration-300 cursor-pointer group">
                    <i class="fa-solid fa-flask text-4xl text-white group-hover:animate-pulse"></i>
                </div>
                <div>
                    <h1 class="text-5xl font-black text-white tracking-tight mb-2" x-text="t('title_main')"><span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400"></span></h1>
                    <p class="text-slate-400 font-medium text-lg" x-text="t('subtitle')"></p>
                </div>
            </div>
            <div class="flex items-center gap-3 px-5 py-2 bg-slate-900/80 rounded-full border border-slate-700/50 backdrop-blur-sm">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                <span class="text-sm font-bold text-slate-300" x-text="locale === 'ar' ? 'نشط' : 'Online'"></span>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 pb-24">
            <template x-for="sim in sims" :key="sim.id">
                <div @click="startSim(sim.id)" 
                     class="group relative bg-[#0f1623] border border-slate-800 hover:border-emerald-500/50 rounded-3xl p-1 cursor-pointer overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10">
                    
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <div class="relative bg-[#0a0f1c] rounded-[22px] p-6 h-full flex flex-col">
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-slate-800/50 flex items-center justify-center text-slate-400 group-hover:text-white group-hover:bg-gradient-to-br from-emerald-500 to-cyan-500 transition-all duration-300 shadow-inner">
                                <i :class="'fa-solid ' + sim.icon + ' text-2xl'"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-slate-800 text-slate-400 text-xs font-bold uppercase tracking-wider group-hover:bg-slate-700 transition-colors" x-text="'Exp ' + sim.id"></span>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-emerald-300 transition-colors" x-text="t(sim.title)"></h3>
                        <p class="text-sm text-slate-500 font-medium line-clamp-2 mb-4" x-text="t(sim.desc)"></p>
                        
                        <div class="mt-auto flex items-center text-emerald-500 text-sm font-bold opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 gap-2">
                             <span x-text="t('start_exp')"></span> <i class="fa-solid" :class="locale === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 4. SIMULATION OVERLAY (The Lab) --}}
    <div x-show="activeSim" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-700"
         x-transition:enter-start="opacity-0 translate-y-20 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         class="absolute inset-0 z-50 bg-[#020408] flex flex-col">
        
        {{-- Top Bar --}}
        <div class="absolute top-0 left-0 w-full z-[60] p-6 flex justify-between items-center pointer-events-none">
            <button @click="exitSim()" class="pointer-events-auto bg-slate-900/80 backdrop-blur-xl hover:bg-slate-800 text-slate-200 hover:text-white px-5 py-2.5 rounded-full flex items-center gap-3 text-sm font-bold border border-slate-700/50 shadow-xl transition-all hover:scale-105 group">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center group-hover:bg-red-500/20 transition-colors">
                    <i class="fa-solid text-slate-400 group-hover:text-red-400" :class="locale === 'ar' ? 'fa-arrow-right' : 'fa-arrow-left'"></i>
                </div>
                <span x-text="t('back')"></span>
            </button>
            
            <div class="flex flex-col items-end">
                <h2 class="text-2xl font-black text-white tracking-tight" x-text="activeSim ? t(activeSim.title) : ''"></h2>
                <div class="text-emerald-400 text-xs font-bold tracking-widest uppercase" x-text="t('interactive_mode')"></div>
            </div>
        </div>

        {{-- Main Stage Area --}}
        <div class="flex-1 relative flex flex-col items-center justify-center overflow-hidden">
            <!-- Dynamic Grid Background -->
            <div class="absolute inset-0 opacity-[0.05] pointer-events-none transform scale-150 animate-[spin_120s_linear_infinite]" 
                 style="background-image: radial-gradient(#38bdf8 1px, transparent 1px); background-size: 40px 40px;">
            </div>
            
            <!-- THE SVG ENGINE -->
            <div class="w-full h-full max-w-7xl max-h-[80vh] relative z-10 flex items-center justify-center p-4">
                <svg viewBox="0 0 800 450" class="w-full h-full filter drop-shadow-2xl" preserveAspectRatio="xMidYMid meet">
                    <defs>
                        <!-- Glow Filters -->
                        <filter id="glow-blue" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                            <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                        <filter id="glow-gold" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                            <feFlood flood-color="#ffd700" flood-opacity="0.5" result="glowColor"/>
                            <feComposite in="glowColor" in2="coloredBlur" operator="in" result="coloredBlur"/>
                            <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                        <filter id="glow-red" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="5" result="coloredBlur"/>
                            <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>

                        <!-- Gradients -->
                        <linearGradient id="grad-metal" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#475569" />
                            <stop offset="50%" stop-color="#334155" />
                            <stop offset="100%" stop-color="#1e293b" />
                        </linearGradient>
                        <radialGradient id="grad-particle-blue">
                            <stop offset="0%" stop-color="#fff" />
                            <stop offset="40%" stop-color="#00f3ff" />
                            <stop offset="100%" stop-color="transparent" />
                        </radialGradient>

                        <!-- Patterns -->
                        <pattern id="grid-pattern" width="20" height="20" patternUnits="userSpaceOnUse">
                            <circle cx="2" cy="2" r="1.5" fill="#475569" />
                        </pattern>
                        <pattern id="lattice-pattern" width="30" height="30" patternUnits="userSpaceOnUse">
                            <circle cx="15" cy="15" r="6" fill="#1e293b" stroke="#475569" stroke-width="2" />
                        </pattern>
                    </defs>

                    <!-- SIM 1: STRETCHED WIRE (The Play-Doh Wire) -->
                    <g x-show="activeSim && activeSim.id === 1" style="display: none;">
                        <!-- Measurement Lines -->
                        <line x1="100" y1="100" x2="100" y2="350" stroke="#334155" stroke-dasharray="4" />
                        <line x1="700" y1="100" x2="700" y2="350" stroke="#334155" stroke-dasharray="4" />
                        
                        <!-- The Wire -->
                        <rect :x="400 - (step === 0 ? 150 : (step === 1 ? 180 : (step >= 2 ? 300 : 150)))" 
                              :y="225 - (step === 0 ? 50 : (step === 1 ? 40 : (step >= 2 ? 25 : 50)))" 
                              :width="step === 0 ? 300 : (step === 1 ? 360 : (step >= 2 ? 600 : 300))" 
                              :height="step === 0 ? 100 : (step === 1 ? 80 : (step >= 2 ? 50 : 100))" 
                              rx="8" fill="url(#grid-pattern)" 
                              :stroke="step === 0 ? '#38bdf8' : (step >= 3 ? '#f43f5e' : '#fbbf24')" 
                              stroke-width="3" class="transition-all duration-1000 ease-in-out" />

                        <!-- Electrons (Little Faces) -->
                        <g clip-path="inset(0 0 0 0)">
                            <template x-for="i in 10">
                                <g>
                                    <circle r="6" fill="#fff" filter="url(#glow-blue)">
                                            <animate attributeName="cx" 
                                                 :from="400 - (step === 0 ? 140 : 290)" 
                                                 :to="400 + (step === 0 ? 140 : 290)" 
                                                 :dur="(step === 0 ? 3 : (step === 4 ? 8 : 5)) + 's'" 
                                                 :begin="-(i * 0.5) + 's'" repeatCount="indefinite" />
                                            <animate attributeName="cy" 
                                                 :values="(225 - (step===0?30:10)) + ';' + (225 + (step===0?30:10)) + ';' + (225 - (step===0?30:10))" 
                                                 :dur="step >= 3 ? '0.2s' : '2s'" :begin="-(i * 0.3) + 's'" repeatCount="indefinite" />
                                    </circle>
                                    <!-- Angry Face when High Resistance -->
                                    <g x-show="step === 4">
                                        <path d="M -2,-2 L 2,2 M 2,-2 L -2,2" stroke="#f43f5e" stroke-width="1" transform="translate(0,0)">
                                            <animateMotion dur="8s" repeatCount="indefinite" :path="'M ' + (400-290) + ',225 L ' + (400+290) + ',225'" :begin="-(i*0.5)+'s'" />
                                        </path>
                                    </g>
                                </g>
                            </template>
                        </g>

                        <!-- Magnifier (Step 3) -->
                        <g x-show="step === 3" transform="translate(550, 100)">
                            <circle r="70" fill="#0f172a" stroke="#fff" stroke-width="4" />
                            <circle r="70" fill="url(#lattice-pattern)" opacity="0.3" />
                            <!-- Bumping Electron -->
                            <circle cx="-30" cy="0" r="8" fill="#38bdf8" filter="url(#glow-blue)">
                                <animate attributeName="cx" values="-30;0;-30" dur="0.5s" repeatCount="indefinite" />
                            </circle>
                            <circle cx="20" cy="0" r="10" fill="#475569" stroke="#fff" />
                            <text x="0" y="40" text-anchor="middle" fill="#f43f5e" font-size="10" font-weight="bold" x-text="t('ouch')"></text>
                        </g>

                        <!-- Dynamic Labels -->
                        <g font-family="monospace">
                            <text x="400" y="100" text-anchor="middle" fill="#94a3b8">
                                <tspan x-text="t('length_lbl') + ': '"></tspan> <tspan fill="#fff" font-weight="bold" x-text="step === 0 ? 'L' : (step >= 2 ? ('2L (' + t('longer') + ')') : t('stretching'))"></tspan>
                            </text>
                            <text x="400" y="125" text-anchor="middle" fill="#94a3b8">
                                <tspan x-text="t('area_lbl') + ': '"></tspan> <tspan fill="#fff" font-weight="bold" x-text="step === 0 ? 'A' : (step >= 2 ? ('0.5A (' + t('thinner') + ')') : t('shrinking'))"></tspan>
                            </text>
                            <text x="400" y="370" text-anchor="middle" font-size="24" font-weight="bold" :fill="step === 0 ? '#38bdf8' : (step >= 3 ? '#f43f5e' : '#fbbf24')">
                                R = <tspan x-text="step === 0 ? t('easy') : (step >= 3 ? t('harder') : t('increasing'))"></tspan>
                            </text>
                        </g>
                    </g>

                    <!-- SIM 2: CURRENT DIVIDER (The Lazy River) -->
                    <g x-show="activeSim && activeSim.id === 2" style="display: none;">
                        <!-- Paths -->
                        <path d="M 100,225 L 250,225" stroke="#334155" stroke-width="8" stroke-linecap="round"/>
                        <path d="M 250,225 L 250,125 L 350,125" stroke="#334155" stroke-width="8" stroke-linecap="round"/>
                        <path d="M 250,225 L 250,325 L 350,325" stroke="#334155" stroke-width="8" stroke-linecap="round"/>
                        <path d="M 450,125 L 550,125 L 550,225" stroke="#334155" stroke-width="8" stroke-linecap="round"/>
                        <path d="M 450,325 L 550,325 L 550,225" stroke="#334155" stroke-width="8" stroke-linecap="round"/>
                        <path d="M 550,225 L 700,225" stroke="#334155" stroke-width="8" stroke-linecap="round"/>

                        <!-- Step 1: Decision Time -->
                        <g x-show="step === 1">
                            <circle cx="250" cy="225" r="30" fill="none" stroke="#fbbf24" stroke-width="3" stroke-dasharray="5,5">
                                <animateTransform attributeName="transform" type="rotate" from="0 250 225" to="360 250 225" dur="4s" repeatCount="indefinite"/>
                            </circle>
                            <text x="180" y="200" fill="#fbbf24" font-weight="bold" font-size="12" x-text="t('which_way')"></text>
                        </g>

                        <!-- Step 2+: The Flow -->
                        <g x-show="step >= 2">
                            <!-- Inflow -->
                            <path d="M 100,225 L 250,225" stroke="#38bdf8" stroke-width="3" stroke-dasharray="10,10" class="animate-flow" />
                            
                            <!-- Top Path (Wide, Fast) -->
                            <path d="M 250,225 L 250,125 L 550,125 L 550,225" stroke="#38bdf8" stroke-width="5" stroke-dasharray="15,5" fill="none">
                                <animate attributeName="stroke-dashoffset" from="300" to="0" dur="0.6s" repeatCount="indefinite" />
                            </path>
                            <!-- Bottom Path (Narrow, Slow) -->
                            <path d="M 250,225 L 250,325 L 550,325 L 550,225" stroke="#38bdf8" stroke-width="2" stroke-dasharray="5,15" fill="none" opacity="0.6">
                                <animate attributeName="stroke-dashoffset" from="300" to="0" dur="2s" repeatCount="indefinite" />
                            </path>
                            
                            <!-- Outflow -->
                            <path d="M 550,225 L 700,225" stroke="#38bdf8" stroke-width="3" stroke-dasharray="10,10" class="animate-flow" />
                        </g>

                        <!-- Resistors -->
                        <g transform="translate(350, 105)">
                            <rect width="100" height="40" rx="8" fill="#1e293b" stroke="#38bdf8" stroke-width="3" filter="url(#glow-blue)"/>
                            <text x="50" y="25" text-anchor="middle" fill="#fff" font-weight="bold" font-size="14" x-text="t('res_easy')"></text>
                        </g>
                        <g transform="translate(350, 305)">
                            <rect width="100" height="40" rx="8" fill="#1e293b" stroke="#475569" stroke-width="2" opacity="0.8"/>
                            <text x="50" y="25" text-anchor="middle" fill="#94a3b8" font-weight="bold" font-size="14" x-text="t('res_hard')"></text>
                        </g>

                        <!-- Step 4: Summary -->
                        <g x-show="step === 4" transform="translate(400, 225)">
                            <rect x="-80" y="-40" width="160" height="80" rx="12" fill="#020408" stroke="#38bdf8" />
                            <text x="0" y="-15" text-anchor="middle" fill="#38bdf8" font-weight="bold" x-text="t('top_flow')"></text>
                            <text x="0" y="15" text-anchor="middle" fill="#64748b" font-weight="bold" x-text="t('bot_flow')"></text>
                            <text x="0" y="35" text-anchor="middle" fill="#fff" font-size="10" x-text="t('total_flow')"></text>
                        </g>
                    </g>

                    <!-- SIM 3: REAL BATTERY (The Tired Pump) -->
                    <g x-show="activeSim && activeSim.id === 3" style="display: none;">
                        <!-- Battery Box -->
                        <rect x="200" y="150" width="400" height="150" rx="16" fill="none" stroke="#64748b" stroke-width="2" stroke-dasharray="8,8" />
                        <text x="230" y="180" fill="#64748b" font-weight="bold" x-text="t('inside_batt')"></text>

                        <!-- Circuit -->
                        <path d="M 100,225 L 200,225" stroke="#334155" stroke-width="6" />
                        <path d="M 600,225 L 700,225" stroke="#334155" stroke-width="6" />
                        <line x1="200" y1="225" x2="600" y2="225" stroke="#334155" stroke-width="6" />

                        <!-- Internal Resistance "Gunk" -->
                        <g transform="translate(280, 215)">
                            <path d="M 0,10 L 10,0 L 20,20 L 30,0 L 40,20 L 50,10" fill="none" stroke="#ef4444" stroke-width="4" />
                            <text x="25" y="-15" text-anchor="middle" fill="#ef4444" font-weight="bold" x-text="t('friction')"></text>
                            <!-- Heat Loss (Step 3) -->
                            <g x-show="step >= 3">
                                <circle cx="25" cy="10" r="30" fill="url(#grad-particle-blue)" opacity="0.3">
                                    <animate attributeName="r" values="30;45;30" dur="1s" repeatCount="indefinite" />
                                    <animate attributeName="opacity" values="0.3;0;0.3" dur="1s" repeatCount="indefinite" />
                                </circle>
                                <text x="25" y="45" text-anchor="middle" fill="#ef4444" font-size="10" x-text="t('energy_lost')"></text>
                            </g>
                        </g>

                        <!-- Perfect Source -->
                        <g transform="translate(480, 225)">
                            <line x1="-15" y1="-20" x2="15" y2="-20" stroke="#fbbf24" stroke-width="6" />
                            <line x1="-30" y1="20" x2="30" y2="20" stroke="#fbbf24" stroke-width="6" />
                            <text x="0" y="-35" text-anchor="middle" fill="#fbbf24" font-weight="bold" font-size="14" x-text="t('perfect_12')"></text>
                        </g>

                        <!-- Load (Step 2) -->
                        <g x-show="step >= 2" transform="translate(400, 80)">
                             <rect x="-40" y="-20" width="80" height="40" rx="4" fill="#334155" stroke="#fff" />
                             <text x="0" y="5" text-anchor="middle" fill="#fff" font-weight="bold" x-text="t('bulb')"></text>
                             <path d="M -40,0 L -300,0 L -300,145" stroke="#fff" fill="none" stroke-dasharray="4,4" />
                             <path d="M 40,0 L 300,0 L 300,145" stroke="#fff" fill="none" stroke-dasharray="4,4" />
                        </g>

                        <!-- Result Reading -->
                        <g x-show="step >= 1" transform="translate(400, 380)">
                            <rect x="-80" y="-30" width="160" height="60" rx="12" fill="#0f172a" stroke="#38bdf8" stroke-width="2" filter="url(#glow-blue)" />
                            <text x="0" y="10" text-anchor="middle" fill="#38bdf8" font-family="monospace" font-size="24" font-weight="bold">
                                <tspan x-text="step < 2 ? '12.0 V' : '10.0 V'"></tspan>
                            </text>
                            <text x="0" y="-40" text-anchor="middle" fill="#64748b" font-weight="bold" x-text="t('output')"></text>
                        </g>
                    </g>

                    <!-- SIM 4: LOGIC GATE (The Two-Key Lock) -->
                    <g x-show="activeSim && activeSim.id === 4" style="display: none;">
                        <!-- Input Lines -->
                        <line x1="100" y1="150" x2="300" y2="150" :stroke="step >= 1 ? '#38bdf8' : '#334155'" stroke-width="10" stroke-linecap="round" />
                        <line x1="100" y1="300" x2="300" y2="300" :stroke="step >= 2 ? '#38bdf8' : '#334155'" stroke-width="10" stroke-linecap="round" />
                        
                        <!-- The Gate (Lock) -->
                        <path d="M 300,100 L 400,100 Q 550,225 400,350 L 300,350 Z" fill="#1e293b" stroke="#94a3b8" stroke-width="4" />
                        <text x="380" y="230" text-anchor="middle" fill="#fff" font-weight="bold" font-size="24">&</text>
                        
                        <!-- Locks Visual -->
                        <g transform="translate(340, 150)">
                            <circle r="15" :fill="step >= 1 ? '#10b981' : '#ef4444'" />
                            <text x="0" y="5" text-anchor="middle" fill="white" font-size="12" x-text="step >= 1 ? t('open') : t('locked')"></text>
                        </g>
                        <g transform="translate(340, 300)">
                            <circle r="15" :fill="step >= 2 ? '#10b981' : '#ef4444'" />
                            <text x="0" y="5" text-anchor="middle" fill="white" font-size="12" x-text="step >= 2 ? t('open') : t('locked')"></text>
                        </g>

                        <!-- Output -->
                        <line x1="500" y1="225" x2="700" y2="225" :stroke="step === 3 ? '#fbbf24' : '#334155'" stroke-width="10" stroke-linecap="round" />
                        <circle cx="700" cy="225" r="20" :fill="step === 3 ? '#fbbf24' : '#334155'" filter="url(#glow-gold)" />

                        <!-- Labels -->
                        <text x="80" y="155" fill="#fff" font-weight="bold" font-size="20" x-text="t('key_a')"></text>
                        <text x="80" y="305" fill="#fff" font-weight="bold" font-size="20" x-text="t('key_b')"></text>
                        <text x="740" y="230" fill="#fff" font-weight="bold" font-size="20" x-text="t('door')"></text>
                    </g>

                    <!-- SIM 5: MAGNETIC WIRE (The Electric Wind) -->
                    <g x-show="activeSim && activeSim.id === 5" style="display: none;">
                        <!-- Wire -->
                        <rect x="390" y="20" width="20" height="410" fill="url(#grad-metal)" />
                        
                        <!-- Step 1: Current -->
                        <g x-show="step >= 1">
                            <line x1="400" y1="20" x2="400" y2="430" stroke="#fbbf24" stroke-width="4" stroke-dasharray="20,20">
                                <animate attributeName="stroke-dashoffset" from="40" to="0" dur="0.5s" repeatCount="indefinite" />
                            </line>
                            <text x="430" y="400" fill="#fbbf24" font-weight="bold" x-text="t('current_up')"></text>
                        </g>

                        <!-- Step 2: The Swirls -->
                        <g x-show="step >= 2" transform="translate(400, 225)">
                            <template x-for="r in [60, 100, 140]">
                                <ellipse cx="0" cy="0" :rx="r" :ry="r/3" fill="none" stroke="#38bdf8" stroke-width="3" stroke-dasharray="10,10" opacity="0.8">
                                    <animate attributeName="stroke-dashoffset" from="0" :to="r*2" :dur="(r/30) + 's'" repeatCount="indefinite" />
                                </ellipse>
                            </template>
                        </g>

                        <!-- Step 3: Hand Rule -->
                        <g x-show="step >= 3" transform="translate(100, 100)">
                            <text x="0" y="0" fill="#fff" font-size="14" x-text="t('thumb')"></text>
                            <text x="0" y="20" fill="#fff" font-size="14" x-text="t('fingers')"></text>
                        </g>
                    </g>

                    <!-- SIM 6: LASER (The Clone Army) -->
                    <g x-show="activeSim && activeSim.id === 6" style="display: none;">
                        <!-- Box -->
                        <rect x="100" y="150" width="600" height="150" fill="#1e1b4b" stroke="#4338ca" stroke-width="4" rx="8" />
                        <rect x="90" y="150" width="10" height="150" fill="#94a3b8" />
                        <rect x="700" y="150" width="10" height="150" fill="#94a3b8" opacity="0.6" />

                        <!-- Atoms -->
                        <template x-for="i in 15">
                            <circle :cx="150 + (i*35) + Math.random()*20" :cy="180 + Math.random()*90" 
                                    :r="step >= 1 ? 8 : 5" 
                                    :fill="step >= 1 ? '#f43f5e' : '#475569'" 
                                    class="transition-all duration-1000">
                                <animate attributeName="opacity" values="0.8;1;0.8" dur="1s" repeatCount="indefinite" x-if="step >= 1"/>
                            </circle>
                        </template>

                        <!-- Step 2: The Spark -->
                        <circle cx="200" cy="225" r="4" fill="#f43f5e" filter="url(#glow-red)" x-show="step === 2">
                            <animate attributeName="cx" from="200" to="300" dur="0.5s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="1;0" dur="0.5s" repeatCount="indefinite" />
                        </circle>

                        <!-- Step 3: The Chain Reaction -->
                        <g x-show="step === 3">
                            <line x1="100" y1="200" x2="700" y2="200" stroke="#f43f5e" stroke-width="2" stroke-dasharray="10,10">
                                <animate attributeName="stroke-dashoffset" from="20" to="0" dur="0.2s" repeatCount="indefinite" />
                            </line>
                            <line x1="100" y1="250" x2="700" y2="250" stroke="#f43f5e" stroke-width="2" stroke-dasharray="10,10">
                                <animate attributeName="stroke-dashoffset" from="20" to="0" dur="0.2s" repeatCount="indefinite" />
                            </line>
                            <text x="400" y="130" text-anchor="middle" fill="#f43f5e" font-weight="bold" x-text="t('cloning')"></text>
                        </g>

                        <!-- Step 4: The Beam -->
                        <g x-show="step === 4">
                            <rect x="100" y="210" width="600" height="30" fill="#f43f5e" opacity="0.5" filter="url(#glow-red)">
                                <animate attributeName="opacity" values="0.5;0.8;0.5" dur="0.1s" repeatCount="indefinite" />
                            </rect>
                            <path d="M 700,225 L 850,225" stroke="#f43f5e" stroke-width="15" filter="url(#glow-red)" />
                        </g>
                    </g>

                    <!-- SIM 7: PHOTOELECTRIC (The Ball Pit) -->
                    <g x-show="activeSim && activeSim.id === 7" style="display: none;">
                        <rect x="100" y="350" width="600" height="40" fill="url(#grad-metal)" rx="4" />
                        
                        <!-- Electrons in the Pit -->
                        <template x-for="i in 12">
                            <circle :cx="130 + i*45" cy="360" r="6" fill="#38bdf8" />
                        </template>

                        <!-- Step 1-2: Red Balls (Weak) -->
                        <g x-show="step === 1 || step === 2">
                            <template x-for="i in 5">
                                <circle r="8" fill="#ef4444" opacity="0.8">
                                    <animate attributeName="cx" from="100" :to="150 + i*100" dur="1s" repeatCount="indefinite" />
                                    <animate attributeName="cy" from="0" to="350" dur="1s" repeatCount="indefinite" />
                                </circle>
                            </template>
                            <text x="400" y="100" text-anchor="middle" fill="#ef4444" font-weight="bold" font-size="20" x-show="step===2" x-text="t('weak')"></text>
                        </g>

                        <!-- Step 3-4: Violet Rocks (Strong) -->
                        <g x-show="step >= 3">
                            <template x-for="i in 5">
                                <rect width="10" height="10" fill="#a855f7" transform="rotate(45)">
                                    <animate attributeName="x" from="100" :to="150 + i*100" dur="0.5s" repeatCount="indefinite" />
                                    <animate attributeName="y" from="0" to="350" dur="0.5s" repeatCount="indefinite" />
                                </rect>
                            </template>
                        </g>

                        <!-- Step 4: Splash! -->
                        <g x-show="step === 4">
                            <template x-for="i in 5">
                                <circle r="6" fill="#fff" filter="url(#glow-blue)">
                                    <animate attributeName="cx" :from="150 + i*100" :to="200 + i*100" dur="0.5s" repeatCount="indefinite" />
                                    <animate attributeName="cy" from="350" to="50" dur="0.5s" repeatCount="indefinite" />
                                </circle>
                            </template>
                            <text x="400" y="100" text-anchor="middle" fill="#fff" font-weight="bold" font-size="24" x-text="t('ejected')"></text>
                        </g>
                    </g>

                    <!-- SIM 8: INDUCTION (The Shy Ghost) -->
                    <g x-show="activeSim && activeSim.id === 8" style="display: none;">
                        <!-- Coil -->
                        <g transform="translate(400, 225)">
                            <template x-for="i in 10">
                                <ellipse :cx="i*20" cy="0" rx="8" ry="40" fill="none" stroke="#94a3b8" stroke-width="2" />
                            </template>
                            <!-- Ghost Glow -->
                            <ellipse cx="100" cy="0" rx="120" ry="60" fill="url(#grad-particle-blue)" opacity="0" x-show="step===2 || step===4">
                                <animate attributeName="opacity" values="0;0.4;0" dur="0.5s" repeatCount="indefinite" />
                            </ellipse>
                        </g>

                        <!-- Magnet -->
                        <g :transform="'translate(' + (step === 0 ? 50 : (step === 1 ? 150 : (step === 2 ? 350 : (step === 3 ? 50 : 50)))) + ', 225)'" class="transition-transform duration-1000 ease-in-out">
                            <rect y="-25" width="100" height="50" fill="#ef4444" />
                            <rect x="100" y="-25" width="100" height="50" fill="#3b82f6" />
                            <text x="50" y="5" text-anchor="middle" fill="#fff" font-weight="bold">N</text>
                            <text x="150" y="5" text-anchor="middle" fill="#fff" font-weight="bold">S</text>
                        </g>

                        <!-- Ghost Text -->
                        <text x="400" y="100" text-anchor="middle" fill="#38bdf8" font-weight="bold" font-size="20" x-show="step===2" x-text="t('push_back')"></text>
                        <text x="400" y="100" text-anchor="middle" fill="#38bdf8" font-weight="bold" font-size="20" x-show="step===4" x-text="t('pull_in')"></text>
                    </g>

                    <!-- SIM 9: AC PHASE (The Laggy Follower) -->
                    <g x-show="activeSim && activeSim.id === 9" style="display: none;">
                        <line x1="50" y1="225" x2="750" y2="225" stroke="#334155" stroke-width="2" />
                        <line x1="50" y1="50" x2="50" y2="400" stroke="#334155" stroke-width="2" />
                        
                        <!-- Voltage (Leader) -->
                        <path d="M 50,225 Q 150,50 250,225 T 450,225 T 650,225" fill="none" stroke="#fbbf24" stroke-width="4" filter="url(#glow-gold)">
                            <animate attributeName="d" values="M 50,225 Q 150,50 250,225 T 450,225 T 650,225; M 50,225 Q 150,400 250,225 T 450,225 T 650,225; M 50,225 Q 150,50 250,225 T 450,225 T 650,225" dur="3s" repeatCount="indefinite" />
                        </path>
                        <text x="100" y="80" fill="#fbbf24" font-weight="bold" x-text="t('boss_v')"></text>

                        <!-- Current (Lazy Follower) -->
                        <g x-show="step >= 2">
                            <path d="M 100,225 Q 200,50 300,225 T 500,225 T 700,225" fill="none" stroke="#38bdf8" stroke-width="4" opacity="0.7" filter="url(#glow-blue)">
                                <animate attributeName="d" values="M 100,225 Q 200,50 300,225 T 500,225 T 700,225; M 100,225 Q 200,400 300,225 T 500,225 T 700,225; M 100,225 Q 200,50 300,225 T 500,225 T 700,225" dur="3s" repeatCount="indefinite" />
                            </path>
                            <text x="200" y="100" fill="#38bdf8" font-weight="bold" x-text="t('lazy_c')"></text>
                        </g>

                        <!-- Phasor Clock (Step 3) -->
                        <g x-show="step >= 3" transform="translate(650, 100)">
                            <circle r="40" fill="#020408" stroke="#fff" />
                            <line x1="0" y1="0" x2="0" y2="-30" stroke="#fbbf24" stroke-width="3">
                                <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="3s" repeatCount="indefinite" />
                            </line>
                            <line x1="0" y1="0" x2="30" y2="0" stroke="#38bdf8" stroke-width="3">
                                <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="3s" repeatCount="indefinite" />
                            </line>
                            <text x="0" y="60" text-anchor="middle" fill="#fff" font-size="10" x-text="t('late_90')"></text>
                        </g>
                    </g>

                    <!-- SIM 10: KIRCHHOFF (The Traffic Circle) -->
                    <g x-show="activeSim && activeSim.id === 10" style="display: none;">
                        <!-- Roads -->
                        <path d="M 50,150 L 350,225" stroke="#334155" stroke-width="20" stroke-linecap="round" />
                        <path d="M 50,300 L 350,225" stroke="#334155" stroke-width="20" stroke-linecap="round" />
                        <path d="M 350,225 L 750,225" stroke="#334155" stroke-width="30" stroke-linecap="round" />

                        <!-- Cars In -->
                        <g x-show="step >= 1">
                            <circle r="8" fill="#38bdf8">
                                <animateMotion path="M 50,150 L 350,225" dur="1s" repeatCount="indefinite" />
                            </circle>
                            <circle r="8" fill="#38bdf8" opacity="0.5">
                                <animateMotion path="M 50,150 L 350,225" dur="1s" begin="0.5s" repeatCount="indefinite" />
                            </circle>
                            <circle r="8" fill="#38bdf8">
                                <animateMotion path="M 50,300 L 350,225" dur="1.5s" repeatCount="indefinite" />
                            </circle>
                        </g>

                        <!-- The Intersection -->
                        <circle cx="350" cy="225" r="30" fill="#1e293b" stroke="#fff" stroke-width="2" />
                        <text x="350" y="230" text-anchor="middle" fill="#fff" font-weight="bold" font-size="10" x-text="t('node')"></text>

                        <!-- Cars Out (Step 3) -->
                        <g x-show="step >= 3">
                            <circle r="8" fill="#fbbf24">
                                <animateMotion path="M 350,225 L 750,225" dur="0.33s" repeatCount="indefinite" />
                            </circle>
                            <text x="550" y="180" text-anchor="middle" fill="#fbbf24" font-weight="bold" font-size="20" x-text="t('traffic_exit')"></text>
                        </g>
                    </g>

                </svg>
            </div>
        </div>

        {{-- Bottom Control HUD --}}
        <div class="absolute bottom-0 left-0 w-full z-50 p-6 pointer-events-none flex justify-center">
            <div class="glass-panel rounded-[32px] p-8 pointer-events-auto w-full max-w-4xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 shadow-2xl border-t border-slate-700/50">
                
                {{-- Info Text --}}
                <div class="flex-1 text-center md:text-left" :class="locale === 'ar' ? 'md:text-right' : 'md:text-left'">
                    <div class="flex items-center justify-center gap-3 text-emerald-400 mb-3" :class="locale === 'ar' ? 'md:justify-start' : 'md:justify-start'">
                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-500/20 text-sm font-black ring-2 ring-emerald-500/50 shadow-lg shadow-emerald-500/20" x-text="step + 1"></span>
                        <span class="text-sm font-black tracking-widest uppercase opacity-80" x-text="t('step') + ' ' + (step + 1)"></span>
                    </div>
                    <div class="text-2xl text-white font-medium leading-snug" x-text="activeSim ? t(activeSim.steps[step]) : ''"></div>
                </div>

                {{-- Controls --}}
                <div class="flex items-center gap-4 shrink-0">
                    <button @click="restart()" class="w-14 h-14 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition-all border border-slate-700 hover:border-slate-500 active:scale-95 shadow-lg">
                        <i class="fa-solid fa-rotate-left text-xl"></i>
                    </button>
                    
                    <div class="flex items-center bg-slate-800 rounded-2xl p-1 border border-slate-700 shadow-lg">
                        <button @click="prevStep()" :disabled="step === 0" class="w-14 h-14 rounded-xl hover:bg-slate-700 disabled:opacity-30 disabled:hover:bg-transparent text-white flex items-center justify-center transition-all active:scale-95">
                            <i class="fa-solid text-xl" :class="locale === 'ar' ? 'fa-chevron-right' : 'fa-chevron-left'"></i>
                        </button>
                        <div class="w-px h-8 bg-slate-600 mx-1"></div>
                        <button @click="nextStep()" :disabled="step === (activeSim ? activeSim.steps.length - 1 : 0)" class="h-14 px-8 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white rounded-xl font-bold text-lg flex items-center gap-3 shadow-lg transition-all hover:scale-105 active:scale-95 disabled:opacity-50 disabled:scale-100 disabled:hover:shadow-none disabled:cursor-not-allowed">
                            <span x-text="t('next')"></span> <i class="fa-solid" :class="locale === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right'"></i>
                        </button>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="absolute bottom-0 left-0 w-full h-1.5 bg-slate-800/50">
                    <div class="h-full bg-gradient-to-r from-emerald-500 via-cyan-500 to-emerald-500 background-animate transition-all duration-500 ease-out shadow-[0_0_10px_rgba(16,185,129,0.5)]" 
                         :style="'width: ' + ((step + 1) / (activeSim ? activeSim.steps.length : 1) * 100) + '%'"></div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- 5. ALPINE LOGIC --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sparksLab', () => ({
            loading: true,
            activeSim: null,
            step: 0,
            
            // Access Locale from Parent Layout (assuming appData or localStorage)
            get locale() {
                 return localStorage.getItem('app_locale') || 'ar';
            },

            // Translation Helper
            t(key) {
                // If it's an object with locales, return the current locale or fallback
                if (typeof key === 'object' && key !== null) {
                    return key[this.locale] || key['ar'] || '';
                }

                // If it's a string key, look it up in the dictionary
                const dict = {
                    loading_title: { ar: 'جاري تحميل المختبر...', en: 'Loading Sparks...' },
                    loading_desc: { ar: 'تجهيز تجارب الفيزياء الممتعة 🧪', en: 'Preparing Cool Physics Sparks 🧪' },
                    title_main: { ar: 'المختبر الذكي', en: 'SPARKS' },
                    subtitle: { ar: 'مغامرات فيزياء تفاعلية', en: 'Interactive Physics Adventures' },
                    start_exp: { ar: 'ابدأ التجربة', en: 'Start Experiment' },
                    back: { ar: 'العودة للمختبر', en: 'Back to Sparks' },
                    interactive_mode: { ar: 'الوضع التفاعلي', en: 'Interactive Mode' },
                    step: { ar: 'خطوة', en: 'STEP' },
                    next: { ar: 'التالي', en: 'Next' },
                    
                    // Wire
                    length_lbl: { ar: 'الطول', en: 'Length' },
                    area_lbl: { ar: 'المساحة', en: 'Area' },
                    longer: { ar: 'أطول!', en: 'Longer!' },
                    stretching: { ar: 'تمدد...', en: 'Stretching...' },
                    thinner: { ar: 'أرق!', en: 'Thinner!' },
                    shrinking: { ar: 'تقلص...', en: 'Shrinking...' },
                    harder: { ar: 'أصعب 4 مرات!', en: '4x Harder!' },
                    increasing: { ar: 'تزداد...', en: 'Increasing...' },
                    easy: { ar: 'سهل', en: 'Easy' },
                    ouch: { ar: 'آي!', en: 'OUCH!' },

                    // Divider
                    which_way: { ar: 'أي طريق؟', en: '"Which way?"' },
                    res_easy: { ar: '3Ω (سهل)', en: '3Ω (Easy)' },
                    res_hard: { ar: '6Ω (صعب)', en: '6Ω (Hard)' },
                    top_flow: { ar: 'الأغلب للأعلى (2/3)', en: 'Most go TOP (2/3)' },
                    bot_flow: { ar: 'الأقل للأسفل (1/3)', en: 'Few go BOT (1/3)' },
                    total_flow: { ar: 'المجموع = 100%', en: 'TOTAL = 100%' },

                    // Battery
                    inside_batt: { ar: 'داخل البطارية', en: 'INSIDE THE BATTERY' },
                    friction: { ar: 'احتكاك داخلي (r)', en: 'Internal Friction (r)' },
                    energy_lost: { ar: 'طاقة مفقودة!', en: 'ENERGY LOST!' },
                    perfect_12: { ar: 'مثالية 12V', en: 'Perfect 12V' },
                    bulb: { ar: 'مصباح', en: 'Lightbulb' },
                    output: { ar: 'الخرج', en: 'OUTPUT' },

                    // Logic
                    open: { ar: 'مفتوح', en: 'OPEN' },
                    locked: { ar: 'مغلق', en: 'LOCKED' },
                    key_a: { ar: 'مفتاح A', en: 'KEY A' },
                    key_b: { ar: 'مفتاح B', en: 'KEY B' },
                    door: { ar: 'البوابة', en: 'DOOR' },

                    // Magnet
                    current_up: { ar: 'تيار للأعلى!', en: 'CURRENT UP!' },
                    thumb: { ar: '👍 الإبهام = التيار', en: '👍 Thumb = Current' },
                    fingers: { ar: '🖐 الأصابع = الدوران', en: '🖐 Fingers = Swirls' },

                    // Laser
                    cloning: { ar: 'استنساخ الفوتونات!', en: 'CLONING PHOTONS!' },

                    // Photoelectric
                    weak: { ar: 'ارتداد! ضعيف جداً.', en: 'BOING! Too Weak.' },
                    ejected: { ar: 'انطلاق! إلكترون حر!', en: 'SPLASH! EJECTED!' },

                    // Induction
                    push_back: { ar: '"آه! تحركت! ادفع للخلف!"', en: '"AAH! You moved! Push back!"' },
                    pull_in: { ar: '"انتظر! عد! اسحب للداخل!"', en: '"Wait! Come back! Pull in!"' },

                    // AC
                    boss_v: { ar: 'القائد (الجهد)', en: 'BOSS (Voltage)' },
                    lazy_c: { ar: 'الكسول (التيار)', en: 'LAZY (Current)' },
                    late_90: { ar: 'تأخير 90°', en: '90° LATE' },

                    // Kirchhoff
                    node: { ar: 'عقدة', en: 'NODE' },
                    traffic_exit: { ar: 'كل المرور يخرج!', en: 'ALL TRAFFIC EXITS!' }
                };

                return (dict[key] && dict[key][this.locale]) ? dict[key][this.locale] : (dict[key] ? dict[key]['ar'] : key);
            },

            sims: [
                { 
                    id: 1, 
                    title: { ar: 'مقاومة السلك', en: 'Stretched Wire' },
                    desc: { ar: 'لماذا تزداد المقاومة بزيادة الطول؟ لنرى الذرات.', en: "Why does a longer wire have more resistance? Let's zoom into the atoms." },
                    icon: "fa-text-width",
                    steps: [
                        { ar: "تخيل ممراً (السلك). إنه واسع وقصير. الإلكترونات تمر بسهولة.", en: "Imagine a hallway (Wire). It's wide and short. Electrons run through easily." },
                        { ar: "الآن نقوم بمد السلك! يصبح أطول...", en: "Now we STRETCH it! It gets longer..." },
                        { ar: "لكن انتظر! يصبح أضيق أيضاً. مثل المعجون.", en: "But wait! It also gets NARROWER. Think of stretching play-doh." },
                        { ar: "لنقترب! الطريق ضيق. الإلكترونات تصطدم بالذرات باستمرار. آي!", en: "Zoom in! The path is tight. Electrons bump into atoms constantly. Ouch!" },
                        { ar: "النتيجة: طول مضاعف + نصف المساحة = صعوبة 4 أضعاف (مقاومة 4x).", en: "Result: 2x Length + Half Width = 4x harder to get through (4x Resistance)." }
                    ] 
                },
                { 
                    id: 2, 
                    title: { ar: 'مجزئ التيار', en: 'Current Divider' },
                    desc: { ar: 'كيف يختار التيار طريقه؟ هل هو ذكي؟', en: 'How does electricity decide which path to take? Is it smart?' },
                    icon: "fa-code-branch",
                    steps: [
                        { ar: "تخيل نهراً ينقسم إلى قسمين. التيار يصل إلى المفترق.", en: "Imagine a river splitting in two. Current arrives at the fork." },
                        { ar: "الإلكترونات 'تشعر' بالطريق أمامها. تبحث عن الأسهل.", en: "The electrons 'sense' the path ahead. They look for the easiest way." },
                        { ar: "الطريق العلوي واسع (مقاومة منخفضة). السفلي وعر (مقاومة عالية).", en: "Top path is Wide (Low Resistance). Bottom path is Rocky (High Resistance)." },
                        { ar: "الأغلبية تذهب للطريق السهل! قلة شجاعة تسلك الطريق الصعب.", en: "Most go the easy way! Only a few brave ones take the hard rocky path." },
                        { ar: "حسابياً: مجموع التيار العلوي + السفلي = النهر الأصلي كاملاً!", en: "Math Check: If you add the top flow + bottom flow, you get the total river back!" }
                    ] 
                },
                { 
                    id: 3, 
                    title: { ar: 'البطارية الحقيقية', en: 'Real Battery' },
                    desc: { ar: 'لماذا تسخن البطاريات؟ المقاومة الداخلية.', en: 'Why do batteries get hot? Why isn\'t a 12V battery always 12V?' },
                    icon: "fa-car-battery",
                    steps: [
                        { ar: "هذه هي البطارية. مثالياً، هي مضخة بقوة 12V.", en: "Meet the Battery. Ideally, it's a perfect 12V pump." },
                        { ar: "لكن في الواقع: بداخلها مواد كيميائية تسبب 'احتكاكاً' (مقاومة داخلية).", en: "But reality check: Inside, it's filled with chemical 'gunk' (Internal Resistance)." },
                        { ar: "نوصّل مصباحاً. التيار يبدأ بالمحاولة للمرور.", en: "We connect a lightbulb. Current starts trying to flow." },
                        { ar: "المرور عبر المقاومة الداخلية يضيع الطاقة! تتحول لحرارة.", en: "Pushing through that internal gunk wastes energy! It turns into heat." },
                        { ar: "لذا، عندما تخرج الطاقة، تكون 10V فقط. الباقي ضاع بالداخل.", en: "So, by the time the energy gets out, it's only 10V. The rest was lost inside." }
                    ] 
                },
                { 
                    id: 4, 
                    title: { ar: 'البوابات المنطقية', en: 'Logic Gate' },
                    desc: { ar: 'كيف تفكر الحواسيب؟ بوابات AND.', en: 'How do computers think? With digital guards called Transistors.' },
                    icon: "fa-microchip",
                    steps: [
                        { ar: "هذه بوابة AND. تخيلها كباب بقفلين اثنين.", en: "This is an AND Gate. Think of it like a door with TWO locks." },
                        { ar: "أدرت المفتاح A؟ قفل واحد فتح... لكن الباب ما زال مغلقاً.", en: "Turn Key A? One lock opens... but the door is still shut." },
                        { ar: "أدرت المفتاح B؟ القفل الآخر فتح... لكن A مغلق.", en: "Turn Key B? The other lock opens... but Key A is shut." },
                        { ar: "أدرت المفتاحين A و B؟ الباب يفتح!", en: "Turn BOTH Key A and Key B? The door opens!" },
                        { ar: "التيار يمر. المخرج يعمل (1). هكذا يقرر الحاسوب 'AND'.", en: "Current flows through. The output is ON (1). That's how computers decide 'AND'." }
                    ] 
                },
                { 
                    id: 5, 
                    title: { ar: 'السلك المغناطيسي', en: 'Magnetic Wire' },
                    desc: { ar: 'الكهرباء المتحركة تخلق مجالاً مغناطيسياً.', en: 'Moving electricity creates invisible force fields. Magic? No, Physics!' },
                    icon: "fa-magnet",
                    steps: [
                        { ar: "هذا سلك نحاسي عادي. ممل. لا شيء يحدث.", en: "Here is a plain copper wire. Boring. Nothing happening." },
                        { ar: "شغّل المفتاح! التيار يندفع عبر السلك.", en: "Flip the switch! Current rushes up the wire." },
                        { ar: "فجأة، تظهر حلقات مغناطيسية غير مرئية حوله! مثل الإعصار.", en: "Suddenly, invisible magnetic rings appear around it! Like a tornado." },
                        { ar: "استخدم يدك اليمنى. اجعل إبهامك مع التيار.", en: "Use your Right Hand. Point your thumb with the current." },
                        { ar: "أصابعك تلتف مع اتجاه الرياح المغناطيسية. هذه هي القاعدة!", en: "Your fingers curl in the direction of the magnetic wind. That's the rule!" }
                    ] 
                },
                { 
                    id: 6, 
                    title: { ar: 'الليزر', en: 'Laser' },
                    desc: { ar: 'جيش المستنسخين من الفوتونات.', en: 'How do we make light march in perfect step? The Clone Army of Photons.' },
                    icon: "fa-jedi",
                    steps: [
                        { ar: "داخل الليزر، الذرات نائمة (الحالة الأرضية).", en: "Inside the Laser, atoms are sleeping (Ground State)." },
                        { ar: "استيقظوا! نضخ الطاقة. الآن الذرات مثارة ونشيطة.", en: "Wake up! We pump energy in. Now the atoms are excited and bouncy." },
                        { ar: "ذرة تطلق فوتوناً (جسيم ضوء). يصطدم بجارتها.", en: "One atom burps out a photon (light particle). It hits a neighbor." },
                        { ar: "استنساخ! الجارة تطلق فوتوناً مطابقاً. الآن يسيران معاً.", en: "CLONE! The neighbor releases an identical photon. Now they march together." },
                        { ar: "مليارات النسخ ترتد جيئة وذهاباً حتى... بيو! شعاع مثالي ينطلق.", en: "Billions of clones bounce back and forth until... PEW! A perfect beam shoots out." }
                    ] 
                },
                { 
                    id: 7, 
                    title: { ar: 'التأثير الكهروضوئي', en: 'Photoelectric' },
                    desc: { ar: 'هل يستطيع الضوء طرد الإلكترونات؟ فقط القوي.', en: 'Can light knock electrons off metal? Only if it punches hard enough.' },
                    icon: "fa-sun",
                    steps: [
                        { ar: "تخيل مسبح كرات. الكرات هي إلكترونات محبوسة في المعدن.", en: "Imagine a ball pit. The balls are electrons trapped in metal." },
                        { ar: "نرمي كرات حمراء ناعمة (ضوء طاقة منخفضة). ترتد. ممل.", en: "Throwing soft red balls (Low Energy Light). They bounce off. Boring." },
                        { ar: "نرمي المزيد منها؟ لا شيء يحدث. إنها ضعيفة جداً.", en: "Throwing MORE red balls? Still nothing. They are too weak." },
                        { ar: "الآن ارمِ صخرة بنفسجية (ضوء طاقة عالية).", en: "Now throw a heavy Violet Rock (High Energy Light)." },
                        { ar: "سبلاش! الصخرة تضرب بقوة وتطرد إلكتروناً خارج المسبح!", en: "SPLASH! The rock hits hard enough to knock an electron right out of the pit!" }
                    ] 
                },
                { 
                    id: 8, 
                    title: { ar: 'الحث الكهرومغناطيسي', en: 'Induction' },
                    desc: { ar: 'المغناطيس المتحرك يولد الكهرباء.', en: 'Moving magnets create electricity. This is how all power plants work.' },
                    icon: "fa-charging-station",
                    steps: [
                        { ar: "ملف سلكي ومغناطيس. ساكنان. لا شيء يحدث.", en: "A coil of wire and a magnet. Just sitting there. Nothing happening." },
                        { ar: "ادفع المغناطيس لتقريبه! الملف يخاف من التغيير.", en: "PUSH the magnet closer! The coil gets scared of the change." },
                        { ar: "الملف يقاوم! يولد كهرباء ليدفع المغناطيس بعيداً.", en: "The coil pushes back! It creates electricity to fight your motion." },
                        { ar: "الآن توقف. لا حركة = لا خوف = لا كهرباء.", en: "Now STOP. No motion = No fear = No electricity." },
                        { ar: "اسحب المغناطيس بعيداً! الملف يشتاق له ويجذبه. الكهرباء تتدفق مجدداً!", en: "PULL the magnet away! The coil misses you and pulls back. Electricity flows again!" }
                    ] 
                },
                { 
                    id: 9, 
                    title: { ar: 'طور المتردد AC', en: 'AC Phase' },
                    desc: { ar: 'الجهد والتيار لا يمشون معاً دائماً.', en: 'In AC circuits, voltage and current don\'t always hold hands.' },
                    icon: "fa-wave-square",
                    steps: [
                        { ar: "هذا هو قائد الجهد. يصعد ويهبط مثل الموجة.", en: "Meet the Voltage Boss. He goes Up and Down like a wave." },
                        { ar: "التيار يحاول اللحاق به، لكن الدائرة كسولة (حثية).", en: "The Current tries to follow, but the circuit is lazy (Inductor)." },
                        { ar: "الجهد يصعد... التيار ما زال يربط حذاءه.", en: "Voltage goes up... Current is still putting its shoes on." },
                        { ar: "إنه يتأخر! بالضبط 90 درجة متأخر.", en: "It lags behind! Exactly 90 degrees late." },
                        { ar: "شاهدهما يرقصان. يتبعان نفس المسار، لكن لا يتلامسان أبداً.", en: "Watch them dance. They follow the same path, but never touch." }
                    ] 
                },
                { 
                    id: 10, 
                    title: { ar: 'قانون كيرشوف', en: 'Kirchhoff Node' },
                    desc: { ar: 'قانون المرور: الداخل يجب أن يخرج.', en: 'The Law of Traffic: What goes in must come out.' },
                    icon: "fa-traffic-light",
                    steps: [
                        { ar: "تخيل تقاطعاً مزدحماً. طرق قادمة من اليسار والأسفل.", en: "Imagine a busy intersection. Roads coming from Left and Bottom." },
                        { ar: "السيارات (التيار) تصل. 3 من اليسار، 2 من الأسفل.", en: "Cars (Current) start arriving. 3 from left, 2 from bottom." },
                        { ar: "هل يمكنهم الوقوف في الوسط؟ لا! المكان ضيق.", en: "Can they park in the middle? NO! It's too small." },
                        { ar: "يجب أن يغادروا فوراً لليمين.", en: "They MUST leave immediately to the right." },
                        { ar: "3 + 2 = 5. المرور الخارج يساوي المرور الداخل. دائماً.", en: "3 + 2 = 5. The outgoing traffic equals the incoming traffic. Always." }
                    ] 
                },
            ],

            initLab() {
                setTimeout(() => {
                    this.loading = false;
                }, 1500);
            },

            startSim(id) {
                this.activeSim = this.sims.find(s => s.id === id);
                this.step = 0;
            },

            exitSim() {
                this.activeSim = null;
                this.step = 0;
            },

            nextStep() {
                if (this.activeSim && this.step < this.activeSim.steps.length - 1) {
                    this.step++;
                }
            },

            prevStep() {
                if (this.step > 0) {
                    this.step--;
                }
            },

            restart() {
                this.step = 0;
            }
        }));
    });
</script>
@endsection