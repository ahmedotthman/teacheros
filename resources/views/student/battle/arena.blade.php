@extends('layouts.admin')
@section('title', 'TITAN OMEGA: ARENA')

@section('content')
<!-- 
    TITAN OMEGA: ARENA (Unboxed / Fullscreen Mode)
    Responsive Optimized & Race-Condition Fixed
    RTL Enabled: Player Right, Enemy Left
-->
<style>
    /* COMPACT LAYOUT OVERRIDES */
    header:not(aside), nav.navbar, .top-bar, .main-header { display: none !important; }
    
    .container, .container-fluid, .content-wrapper, main { 
        padding: 0 !important; 
        margin: 0 !important; 
        max-width: 100% !important; 
        width: 100% !important;
    }
    
    /* Hide sidebar on mobile in battle mode if possible, or ensure z-index of battle is higher */
    aside { z-index: 0 !important; }
</style>

<div class="w-full h-[100vh] p-0 overflow-hidden relative bg-[#020204]">
    
    <!-- GAME CONTAINER (RTL Set) -->
    <div id="titan-root" class="relative w-full h-full overflow-hidden select-none font-sans text-white" 
         dir="rtl"
         x-data="TitanLive()" x-init="initConnection()">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- 1. ASSETS & CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Black+Ops+One&family=Cairo:wght@600;800&display=swap');

            :root { --c-p1: #00f3ff; --c-p2: #ff0055; --glass: rgba(5, 10, 15, 0.65); }
            [x-cloak] { display: none !important; }

            /* Font Overrides */
            body, .btn-titan, .font-sans { font-family: 'Cairo', 'Rajdhani', sans-serif; }
            .font-mono { font-family: 'Rajdhani', monospace; } 

            /* --- COMPONENTS --- */
            .glass-panel { background: var(--glass); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.6); }
            
            .btn-titan { background: linear-gradient(180deg, #1a1a1a, #0a0a0a); border: 1px solid #444; color: #aaa; font-weight: 700; transition: 0.2s; position: relative; overflow: hidden; }
            .btn-titan:hover:not(:disabled) { border-color: var(--hover); color: #fff; background: #222; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
            .btn-titan:disabled { opacity: 0.3; filter: grayscale(1); cursor: not-allowed; }
            .btn-titan:disabled.showing-result { opacity: 1 !important; filter: none !important; cursor: default; }

            /* --- BARS & FX --- */
            .hp-track { width: 100%; height: 24px; background: #111; border: 1px solid #444; overflow: hidden; position: relative; }
            .hp-fill { height: 100%; transition: width 0.3s ease-out; position: absolute; top: 0; bottom: 0; }
            
            /* Responsive Text Sizes */
            .dmg-popup { position: absolute; font-family: 'Black Ops One'; font-size: 3rem; text-shadow: 0 0 10px black; pointer-events: none; z-index: 100; animation: floatUp 1.2s forwards; }
            @media (min-width: 768px) { .dmg-popup { font-size: 5rem; } }
            
            @keyframes floatUp { 0% { transform: translate(-50%, 0) scale(0.5); opacity: 0; } 20% { transform: translate(-50%, -50px) scale(1.2); opacity: 1; } 100% { transform: translate(-50%, -150px) scale(1); opacity: 0; } }
            
            .scanlines { position: absolute; inset: 0; pointer-events: none; z-index: 40; background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06)); background-size: 100% 4px, 6px 100%; opacity: 0.3; }
        </style>

        <div class="scanlines"></div>
        
        <!-- ATMOSPHERE -->
        <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#020204] via-transparent to-[#020204]/80 pointer-events-none"></div>
        <div class="absolute inset-0 z-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-transparent via-[#020204]/40 to-[#020204] pointer-events-none"></div>


        <!-- 2. UI LAYER -->
        <div class="absolute inset-0 z-50 pointer-events-none">
            
            <!-- MUTE BUTTON -->
            <div class="absolute top-2 left-2 md:top-5 md:left-5 pointer-events-auto z-[60]">
                <button @click="toggleSound()" class="btn-titan w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center border border-gray-600 bg-black/50 hover:bg-white/10" :class="{'text-red-500': muted, 'text-cyan-400': !muted}">
                    <i class="fa-solid" :class="muted ? 'fa-volume-xmark' : 'fa-volume-high'"></i>
                </button>
            </div>

            <!-- TOP HUD (Responsive) -->
            <div class="absolute top-2 md:top-5 w-full px-2 md:px-10 pointer-events-auto flex justify-between items-start" x-show="phase !== 'loading'" x-cloak>
                
                <!-- RIGHT HUD (ME - Player 1) -->
                <!-- Since dir=rtl, the first item in flex is the Right item -->
                <div class="w-[42%] md:w-[350px] text-right relative z-20">
                    <div class="flex flex-wrap justify-between items-end mb-1 text-cyan-400">
                        <div class="flex items-center gap-1 md:gap-2 overflow-hidden">
                            <span class="text-sm md:text-xl font-bold font-mono truncate" x-text="me.name"></span>
                            <span class="text-[10px] md:text-[12px] bg-cyan-900 text-cyan-200 px-1 md:px-2 rounded border border-cyan-500 font-bold shrink-0">أنت</span>
                        </div>
                        <span class="font-mono text-[10px] md:text-xs shrink-0"><span x-text="Math.max(0, Math.round(me.hp))"></span>%</span>
                    </div>
                    <div class="hp-track h-4 md:h-6" style="transform: skewX(20deg)">
                        <div class="hp-fill right-0" :style="`width: ${me.hp}%; background: linear-gradient(-90deg, #004444, ${me.hex})`"></div>
                    </div>
                    <div class="flex gap-1 mt-1 md:mt-2">
                        <div x-show="me.buffs.shield" class="px-1 md:px-2 py-0.5 bg-black border border-cyan-500 text-cyan-500 text-[9px] md:text-[10px] font-bold rounded animate-pulse">SHIELD</div>
                        <div x-show="me.buffs.amp" class="px-1 md:px-2 py-0.5 bg-black border border-purple-500 text-purple-500 text-[9px] md:text-[10px] font-bold rounded animate-pulse">AMP</div>
                    </div>
                </div>

                <!-- CENTER STATUS -->
                <div class="absolute left-1/2 translate-x-1/2 top-0 text-center w-20 md:w-auto z-10 pt-1 md:pt-2">
                    <div class="text-3xl md:text-5xl font-['Black_Ops_One'] text-yellow-500 drop-shadow-[0_0_10px_orange]">
                        <span class="text-lg md:text-2xl align-top opacity-50">R</span><span x-text="round"></span>
                    </div>
                    
                    <div x-show="!isProcessing && !isSubmitting && !gameEnded && !pendingGameOver">
                        <div class="text-cyan-500 font-bold text-[10px] md:text-xs animate-pulse tracking-widest bg-black/50 px-2 rounded mt-1 inline-block whitespace-nowrap">
                            جاوب بسرعة!
                        </div>
                    </div>
                    <div x-show="isSubmitting" class="text-cyan-500 font-bold text-[10px] md:text-xs animate-pulse tracking-widest bg-black/50 px-2 rounded mt-1 inline-block whitespace-nowrap">
                        بيضرب...
                    </div>
                    <div x-show="pendingGameOver" class="text-yellow-500 font-bold text-[10px] md:text-xs tracking-widest bg-black/50 px-2 rounded mt-1 animate-pulse inline-block whitespace-nowrap">
                        بيفنّش...
                    </div>
                </div>

                <!-- LEFT HUD (ENEMY - Player 2) -->
                <div class="w-[42%] md:w-[350px] text-left relative z-20">
                    <div class="flex flex-wrap justify-between items-end mb-1 text-red-500">
                        <span class="font-mono text-[10px] md:text-xs shrink-0"><span x-text="Math.max(0, Math.round(enemy.hp))"></span>%</span>
                        <div class="flex items-center gap-1 md:gap-2 justify-end overflow-hidden" style="flex-direction: row-reverse;">
                            <span class="text-[10px] md:text-[12px] bg-red-900 text-red-200 px-1 md:px-2 rounded border border-red-500 font-bold shrink-0">الخصم</span>
                            <span class="text-sm md:text-xl font-bold font-mono truncate" x-text="enemy.name"></span>
                        </div>
                    </div>
                    <div class="hp-track h-4 md:h-6" style="transform: skewX(-20deg)">
                        <div class="hp-fill left-0" :style="`width: ${enemy.hp}%; background: linear-gradient(90deg, #440000, ${enemy.hex})`"></div>
                    </div>
                    
                    <!-- AI TIMER BAR -->
                    <div x-show="enemy.is_ai && !gameEnded && phase==='battle'" class="w-full h-1 bg-gray-900 mt-1 relative">
                        <div class="absolute left-0 top-0 bottom-0 bg-red-600 transition-all duration-100 ease-linear"
                             :style="`width: ${Math.max(0, aiTimerPct)}%`"></div>
                        <div x-show="aiTimerPct >= 100" class="absolute top-2 left-0 text-[9px] text-red-500 font-bold animate-ping whitespace-nowrap">رصد الهدف</div>
                    </div>

                    <div class="flex gap-1 mt-1 md:mt-2 justify-end">
                        <div x-show="enemy.buffs.shield" class="px-1 md:px-2 py-0.5 bg-black border border-cyan-500 text-cyan-500 text-[9px] md:text-[10px] font-bold rounded animate-pulse">SHIELD</div>
                        <div x-show="enemy.buffs.amp" class="px-1 md:px-2 py-0.5 bg-black border border-purple-500 text-purple-500 text-[9px] md:text-[10px] font-bold rounded animate-pulse">AMP</div>
                    </div>
                </div>
            </div>

            <!-- ACTION DECK (Responsive) -->
            <div x-show="phase === 'battle'" 
                 class="absolute bottom-[50px] md:bottom-[20px] left-1/2 w-[95%] max-w-[600px] z-50 pointer-events-auto transition-all duration-500"
                 style="transform: translateX(-50%)"
                 :class="(!isProcessing && !pendingGameOver) || isShowingResult ? 'translate-y-0 opacity-100' : 'translate-y-full opacity-50 grayscale'">
                
                <div class="glass-panel p-2 md:p-4 relative" dir="rtl">
                    <!-- POWERUPS -->
                    <div class="absolute -top-10 md:-top-12 left-1/2 -translate-x-1/2 flex gap-2" dir="ltr">
                        <button @click="submitMove('powerup', null, 'heal')" :disabled="inv.heal<=0 || isProcessing || isSubmitting" class="btn-titan w-8 h-8 md:w-10 md:h-10 rounded flex items-center justify-center bg-black" style="--hover: #0f0">
                            <i class="fa-solid fa-plus text-green-500 text-sm md:text-lg"></i><span class="absolute top-0 right-1 text-[8px] md:text-[9px]" x-text="inv.heal"></span>
                        </button>
                        <button @click="submitMove('powerup', null, 'shield')" :disabled="inv.shield<=0 || isProcessing || isSubmitting" class="btn-titan w-8 h-8 md:w-10 md:h-10 rounded flex items-center justify-center bg-black" style="--hover: #0ff">
                            <i class="fa-solid fa-shield-halved text-cyan-500 text-sm md:text-lg"></i><span class="absolute top-0 right-1 text-[8px] md:text-[9px]" x-text="inv.shield"></span>
                        </button>
                        <button @click="submitMove('powerup', null, 'amp')" :disabled="inv.amp<=0 || isProcessing || isSubmitting" class="btn-titan w-8 h-8 md:w-10 md:h-10 rounded flex items-center justify-center bg-black" style="--hover: #d0f">
                            <i class="fa-solid fa-bolt text-purple-500 text-sm md:text-lg"></i><span class="absolute top-0 right-1 text-[8px] md:text-[9px]" x-text="inv.amp"></span>
                        </button>
                    </div>

                    <!-- QUESTIONS -->
                    <div class="flex flex-col gap-2">
                        <div class="text-center">
                            <div class="text-[8px] md:text-[9px] text-gray-400 tracking-[0.4em] mb-1">جاوب بسرعة</div>
                            <h2 class="text-sm md:text-xl font-bold text-white drop-shadow-md leading-tight min-h-[3rem] md:min-h-0 flex items-center justify-center" 
                                x-html="pendingGameOver ? 'حساب النتيجة...' : (currQ ? currQ.text : 'تحميل...')"></h2>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-1" x-show="currQ && currQ.options && !pendingGameOver">
                            <template x-for="(opt, idx) in (currQ ? currQ.options : [])" :key="idx">
                                <button class="btn-titan py-2 md:py-3 text-xs md:text-base rounded flex items-center px-2 md:px-4 gap-2 md:gap-3 group relative overflow-hidden text-right h-full"
                                        :class="{'showing-result': isShowingResult}"
                                        :disabled="isProcessing || isSubmitting"
                                        @click="submitMove('answer', idx)" 
                                        style="--hover: #00f3ff">
                                    
                                    <div class="absolute inset-0 opacity-70 transition-colors duration-300"
                                         :class="{
                                            'bg-green-600 border-2 border-green-400': lastMoveResult && lastMoveResult.correct_index == idx && isShowingResult,
                                            'bg-red-600 border-2 border-red-400': lastMoveResult && lastMoveResult.selected_index == idx && !lastMoveResult.correct && isShowingResult,
                                            'bg-cyan-500 border-2 border-cyan-400': lastMoveResult && lastMoveResult.selected_index == idx && lastMoveResult.correct && isShowingResult
                                         }"></div>

                                    <span class="font-mono text-[9px] md:text-[10px] text-gray-500 border border-gray-600 w-4 h-4 md:w-5 md:h-5 flex items-center justify-center rounded group-hover:text-cyan-400 transition z-10 shrink-0">
                                        <span x-text="['A','B','C','D'][idx]"></span>
                                    </span>
                                    <span class="truncate z-10 w-full" x-text="opt.text"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RESULT SCREEN -->
            <div x-show="phase === 'finished'" x-cloak class="absolute inset-0 z-[200] bg-black/95 flex flex-col items-center justify-center pointer-events-auto animate-fade-in">
                <h1 class="text-5xl md:text-[8rem] font-['Black_Ops_One'] leading-none italic transition-all duration-1000 scale-105 text-center"
                    :class="isWinner ? 'text-yellow-500 drop-shadow-[0_0_50px_orange]' : 'text-gray-700 drop-shadow-[0_0_20px_red]'"
                    x-text="isWinner ? 'انتصار' : 'هزيمة'">
                </h1>
                <div class="mt-4 text-center">
                    <p class="text-gray-400 tracking-widest text-xs md:text-sm mb-6">تمت المحاكاة بنجاح</p>
                    <a href="{{ route('student.battle.lobby') }}" class="btn-titan px-8 py-3 md:px-12 md:py-4 text-xl md:text-2xl text-white border-white/50 inline-block hover:text-white" style="--hover: #fff">
                        الرجوع للوبي
                    </a>
                </div>
            </div>

            <!-- LOADER -->
            <div x-show="phase === 'loading'" class="absolute inset-0 z-[100] bg-black flex flex-col items-center justify-center">
                <div class="text-3xl md:text-4xl font-['Black_Ops_One'] animate-pulse text-cyan-500 text-center">تحميل المعركة</div>
                <div class="text-[10px] md:text-xs font-mono text-gray-500 mt-2">مزامنة السيرفر...</div>
            </div>

        </div>

        <!-- 4. THREE.JS CANVAS -->
        <div id="webgl-stage" class="absolute inset-0 z-0 overflow-hidden" dir="ltr"></div>

    </div>
</div>

<!-- LOGIC -->
<script type="importmap">
    { "imports": { "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js", "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/" } }
</script>

<script>
    // --- SOUND ENGINE (Standard Script) ---
    class SoundManager {
        constructor() {
            this.muted = false;
            // Asset Registry
            this.assets = {
                'laser':        '/sounds/laser_pulse.mp3',        
                'hit':          '/sounds/explosion_cinematic.mp3', 
                'shield':       '/sounds/shield_deflect.mp3',    
                'powerup':      '/sounds/powerup_success.mp3',    
                'alarm':        '/sounds/lockon_alarm.mp3',       
                'ui_click':     '/sounds/ui_blip.mp3',            
                'correct':      '/sounds/ui_correct.mp3',
                'wrong':        '/sounds/ui_wrong.mp3',
                'battle_start': '/sounds/battle_start.mp3',
                'ko':           '/sounds/ko_sound.mp3',
                'victory':      '/sounds/victory_fanfare.mp3',
                'defeat':       '/sounds/defeat_somber.mp3',
                'heal':         '/sounds/heal_magic.mp3',
                'shield_up':    '/sounds/shield_deploy.mp3',
                'amp':          '/sounds/power_charge.mp3',
                'ost':          '/sounds/ost.mp3'
            };
            
            this.buffers = {};
            this.ostSource = null;
            this.ctx = new (window.AudioContext || window.webkitAudioContext)();
            
            // Load all sounds
            Object.keys(this.assets).forEach(key => this.loadSound(key, this.assets[key]));
        }

        async loadSound(key, url) {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                const audioBuffer = await this.ctx.decodeAudioData(arrayBuffer);
                this.buffers[key] = audioBuffer;
            } catch (e) {
                // console.warn(`Failed to load sound: ${key}`, e);
            }
        }

        play(type, vol = 0.6, loop = false) {
            if (this.muted || !this.buffers[type] || !this.ctx) return;
            if (this.ctx.state === 'suspended') this.ctx.resume();

            if (type === 'ost' && this.ostSource) return;

            const source = this.ctx.createBufferSource();
            source.buffer = this.buffers[type];
            source.loop = loop;
            
            const gainNode = this.ctx.createGain();
            gainNode.gain.value = vol; 
            
            source.connect(gainNode);
            gainNode.connect(this.ctx.destination);
            
            source.start(0);

            if (type === 'ost') this.ostSource = source;
        }
    }
    
    // Make available globally
    window.SoundManagerClass = SoundManager;

    const CHAR_CONFIG = {
        'physicist': { icon: 'fa-atom', hex: '#00f3ff' },
        'entropy':   { icon: 'fa-fire', hex: '#ff0055' },
        'tesla':     { icon: 'fa-bolt', hex: '#aa00ff' },
        'prism':     { icon: 'fa-gem',  hex: '#00ff00' }
    };

    document.addEventListener('alpine:init', () => {
        Alpine.data('TitanLive', () => ({
            userId: {{ Auth::id() }},
            battleId: {{ $battle->id }},
            phase: 'loading',
            isDbP1: {{ $isP1 ? 'true' : 'false' }}, 

            // STATE
            me: { name: '{{ Auth::user()->name }}', hp: 100, buffs: {}, char: '', hex: '#fff' },
            enemy: { name: '{{ $opponent->name }}', hp: 100, buffs: {}, char: '', hex: '#fff', is_ai: false },
            inv: { heal: 0, shield: 0, amp: 0 },
            
            round: 1, currQ: null, winner: null, isWinner: false,
            
            isProcessing: false,
            isSubmitting: false,
            isShowingResult: false, 
            lastProcessedTurn: 0,
            pendingGameOver: false,
            gameEnded: false,
            moveQueue: [], 
            lastMoveResult: null,
            aiTimerPct: 0,
            serverTurnStartAt: null, 
            muted: false,

            initConnection() {
                const p1Char = '{{ $battle->player1_char }}';
                const p2Char = '{{ $battle->player2_char }}';
                const myHex = this.isDbP1 ? CHAR_CONFIG[p1Char].hex : CHAR_CONFIG[p2Char].hex;
                const enHex = this.isDbP1 ? CHAR_CONFIG[p2Char].hex : CHAR_CONFIG[p1Char].hex;

                const myCharType = this.isDbP1 ? p1Char : p2Char;
                const enCharType = this.isDbP1 ? p2Char : p1Char;

                this.me.hex = myHex;
                this.enemy.hex = enHex;
                this.enemy.is_ai = {{ ($battle->game_state['is_ai_match'] ?? false) ? 'true' : 'false' }};

                // RACE CONDITION FIX: Wait for Three.js module to load TitanRenderer
                const waitForModules = setInterval(() => {
                    if (window.TitanRenderer && window.SoundManagerClass) {
                        clearInterval(waitForModules);
                        this.startEngine(myCharType, enCharType);
                    }
                }, 100);
            },

            startEngine(myCharType, enCharType) {
                window.Visuals = new TitanRenderer();
                window.Visuals.spawnFighters(myCharType, this.me.hex, enCharType, this.enemy.hex);
                window.Audio = new SoundManagerClass(); 
                
                // --- AUTOPLAY & UNLOCK LOGIC ---
                let attempts = 0;
                const autoStart = setInterval(() => {
                    if (window.Audio && window.Audio.buffers['ost']) {
                        window.Audio.play('ost', 0.3, true);
                        clearInterval(autoStart);
                    }
                    attempts++;
                    if(attempts > 50) clearInterval(autoStart);
                }, 200);

                // Global interaction unlock
                const unlock = () => {
                    if(window.Audio && window.Audio.ctx.state === 'suspended') {
                        window.Audio.ctx.resume().then(() => {
                            if(!window.Audio.ostSource && window.Audio.buffers['ost']) {
                                window.Audio.play('ost', 0.3, true);
                            }
                        });
                    }
                };
                ['click', 'keydown', 'touchstart'].forEach(event => {
                    document.addEventListener(event, unlock, { once: true });
                });
                
                window.Audio.play('battle_start');
                this.pollState();
                this.processQueue(); 
                if(this.enemy.is_ai) this.startAiTimer();
            },

            toggleSound() {
                this.muted = !this.muted;
                if(window.Audio) window.Audio.muted = this.muted;
            },

            startAiTimer() {
                const duration = 20000; // 20s
                const timerLoop = () => {
                    if (this.phase !== 'battle' || !this.enemy.is_ai || !this.serverTurnStartAt) {
                        requestAnimationFrame(timerLoop);
                        return;
                    }
                    
                    if (this.isProcessing || this.isSubmitting) {
                        this.aiTimerPct = 0;
                        requestAnimationFrame(timerLoop);
                        return;
                    }

                    const elapsed = Date.now() - new Date(this.serverTurnStartAt).getTime();
                    this.aiTimerPct = Math.max(0, Math.min(100, (elapsed / duration) * 100));

                    // Alarm Logic
                    if (this.aiTimerPct > 85 && Math.floor(elapsed / 500) % 2 === 0) {
                        window.Audio.play('alarm');
                    }

                    requestAnimationFrame(timerLoop);
                };
                requestAnimationFrame(timerLoop);
            },

            async pollState() {
                if (this.phase === 'finished') return;

                try {
                    const res = await fetch(`{{ route('student.battle.state', $battle) }}?t=${Date.now()}`);
                    if (!res.ok) throw new Error('Server Error');
                    const data = await res.json();

                    if(data.status === 'finished') {
                        this.winner = data.winner;
                        this.pendingGameOver = true; 
                    }

                    if(this.phase === 'loading') this.phase = 'battle';

                    if (data.state && data.state.turn_start_at) {
                        if(this.serverTurnStartAt !== data.state.turn_start_at) {
                             this.serverTurnStartAt = data.state.turn_start_at;
                             this.aiTimerPct = 0; 
                        }
                    }

                    if (data.state.last_move && data.turn > this.lastProcessedTurn) {
                        this.moveQueue.push(data.state.last_move);
                        this.lastProcessedTurn = data.turn;
                        this.aiTimerPct = 0; 
                    }

                    if (this.moveQueue.length === 0 && !this.isProcessing) {
                        this.round = data.turn;
                        this.currQ = data.current_question; 

                        const dbP1 = data.state.p1; 
                        const dbP2 = data.state.p2;
                        const myStats = this.isDbP1 ? dbP1 : dbP2;
                        const enemyStats = this.isDbP1 ? dbP2 : dbP1;

                        this.me.hp = myStats.hp; 
                        this.enemy.hp = enemyStats.hp;
                        this.me.buffs = myStats.buffs;
                        this.enemy.buffs = enemyStats.buffs;
                        this.inv = myStats.inventory;
                        
                        if (this.pendingGameOver) this.finishGame();
                    }

                } catch(e) { /* silent poll fail */ }

                const nextPoll = (this.aiTimerPct > 90) ? 200 : 1000;
                if (this.phase !== 'finished') setTimeout(() => this.pollState(), nextPoll);
            },

            async processQueue() {
                if (this.moveQueue.length > 0 && !this.isProcessing) {
                    const move = this.moveQueue.shift();
                    this.lastMoveResult = move; 
                    this.isProcessing = true; 
                    this.isShowingResult = true; 
                    
                    if(move.attacker !== (this.isDbP1 ? 'p1' : 'p2') && move.action !== 'powerup') {
                        window.Audio.play('alarm');
                        window.Audio.play('ui_click'); 
                    }

                    if(move.action !== 'powerup') {
                         if(move.correct) window.Audio.play('correct');
                         else window.Audio.play('wrong');
                    }

                    await new Promise(resolve => setTimeout(resolve, 2000));
                    
                    this.isShowingResult = false; 
                    await this.playMoveAnimation(move);
                    this.lastMoveResult = null;
                }
                requestAnimationFrame(() => this.processQueue());
            },

            playMoveAnimation(move) {
                return new Promise(resolve => {
                    const serverAttacker = move.attacker;
                    const iAmAttacker = (this.isDbP1 && serverAttacker === 'p1') || (!this.isDbP1 && serverAttacker === 'p2');
                    
                    // RTL Logic: P1/Me is on RIGHT (Source Group 1), P2/Enemy is on LEFT (Source Group 2)
                    // If I am attacking, source is Me (Right).
                    const isMyAttack = iAmAttacker; 
                    const color = isMyAttack ? this.me.hex : this.enemy.hex;

                    if (move.action === 'powerup') {
                        const type = move.powerup_type;
                        if (type === 'heal') {
                            window.Visuals.createHealEffect(isMyAttack);
                            window.Audio.play('heal');
                            window.Visuals.floatText("+HP", isMyAttack, '#0f0');
                        } else if (type === 'shield') {
                            window.Visuals.createShieldDeploy(isMyAttack);
                            window.Audio.play('shield_up');
                            window.Visuals.floatText("SHIELD", isMyAttack, '#0ff');
                        } else if (type === 'amp') {
                            window.Visuals.createAmpEffect(isMyAttack);
                            window.Audio.play('amp');
                            window.Visuals.floatText("POWER UP", isMyAttack, '#d0f');
                        }
                        this.finishAnimation(resolve);
                    } 
                    else if (move.action === 'attack') {
                        window.Visuals.chargeEffect(isMyAttack, color);
                        setTimeout(() => {
                            window.Visuals.fireProjectile(isMyAttack, move.is_crit, color);
                            window.Audio.play('laser');
                            setTimeout(() => {
                                if (move.damage > 0) {
                                    window.Visuals.createExplosion(!isMyAttack, move.is_crit ? '#fff' : color);
                                    window.Audio.play('hit');
                                    // Target is !isMyAttack. If I attack (Right source), Target is Left (Enemy).
                                    // floatText: 2nd arg is isTargetP1. If target is Enemy, isTargetP1 = false.
                                    // Wait, logic: iAmAttacker=true -> isMyAttack=true. Target is Enemy.
                                    // Pass !isMyAttack (false) to floatText.
                                    window.Visuals.floatText(move.damage, !isMyAttack, move.is_crit ? '#d946ef' : '#ff3333');
                                    
                                    if (iAmAttacker) this.enemy.hp = Math.max(0, this.enemy.hp - move.damage);
                                    else this.me.hp = Math.max(0, this.me.hp - move.damage);

                                    if (this.me.hp <= 0 || this.enemy.hp <= 0) this.playDeathSequence(iAmAttacker ? false : true); 
                                } else {
                                    window.Visuals.floatText("مصدود", !isMyAttack, '#00f3ff');
                                    window.Audio.play('shield');
                                }
                                this.finishAnimation(resolve);
                            }, 800); 
                        }, 600); 
                    } 
                    else if (move.action === 'blocked') {
                        window.Visuals.chargeEffect(isMyAttack, color);
                        setTimeout(() => {
                            window.Visuals.fireProjectile(isMyAttack, false, color);
                            window.Audio.play('laser');
                            setTimeout(() => {
                                window.Visuals.createReflectShield(!isMyAttack, '#0ff');
                                window.Audio.play('shield');
                                window.Visuals.floatText("BLOCKED", !isMyAttack, '#00f3ff');
                                this.finishAnimation(resolve);
                            }, 800);
                        }, 600);
                    }
                    else if (move.action === 'miss') {
                        const backfireColor = '#ff5500'; 
                        window.Visuals.chargeEffect(isMyAttack, color);
                        setTimeout(() => {
                            window.Visuals.fireProjectile(isMyAttack, false, color);
                            window.Audio.play('laser');
                            setTimeout(() => {
                                window.Visuals.createReflectShield(!isMyAttack, backfireColor);
                                window.Audio.play('shield');
                                window.Visuals.floatText("عكس الهجوم!", !isMyAttack, backfireColor);
                                window.Visuals.createExplosion(!isMyAttack, '#fff', true);
                                window.Visuals.timeScale = 0.2; 

                                setTimeout(() => {
                                    window.Visuals.timeScale = 1.0; 
                                    window.Visuals.fireProjectile(!isMyAttack, false, backfireColor);
                                    setTimeout(() => {
                                        window.Visuals.createExplosion(isMyAttack, backfireColor); 
                                        window.Audio.play('hit');
                                        window.Visuals.floatText("رتداد -١٠", isMyAttack, backfireColor);
                                        
                                        if (iAmAttacker) this.me.hp -= 10; else this.enemy.hp -= 10;
                                        if (this.me.hp <= 0 || this.enemy.hp <= 0) this.playDeathSequence(iAmAttacker); 
                                        this.finishAnimation(resolve);
                                    }, 800); 
                                }, 600); 
                            }, 800); 
                        }, 600); 
                    }
                    else {
                        window.Visuals.floatText("تخطى", isMyAttack, '#888');
                        this.finishAnimation(resolve);
                    }
                });
            },

            finishAnimation(resolve) {
                if(!(this.me.hp <= 0 || this.enemy.hp <= 0)) {
                    setTimeout(() => {
                        this.isProcessing = false;
                        resolve();
                    }, 500);
                }
            },

            playDeathSequence(leftDied) {
                // leftDied param is legacy. Logic:
                // if iAmAttacker (Me/Right) killed Enemy (Left) -> playDeathSequence(true) was legacy logic where Enemy was Right.
                // Re-evaluate: playDeathSequence(didPlayerDie)
                // If Enemy Died: visuals should shatter Enemy (Left/g2).
                // If Me Died: visuals should shatter Me (Right/g1).
                // shatterMesh(isPlayer1)
                
                // legacy param name was `leftDied`. Let's assume passed arg is `iAmAttacker`.
                // If I am attacker (True), I killed Enemy. So Enemy shatters. 
                // Enemy is P2 (g2).
                // If !iAmAttacker (False), Enemy killed Me. Me shatters.
                // Me is P1 (g1).
                
                // Let's pass `whoDiedIsP1` (boolean)
                // iAmAttacker? Enemy died (P2/False).
                // !iAmAttacker? Me died (P1/True).
                
                // In caller: 
                // if (iAmAttacker) ... playDeathSequence(false) // Enemy died
                // else ... playDeathSequence(true) // I died
                
                window.Visuals.shatterMesh(leftDied); // leftDied here essentially means isP1Died
                window.Audio.play('hit');
                window.Audio.play('ko'); 
                window.Visuals.shake = 4.0;
                setTimeout(() => { this.finishGame(); }, 3000);
            },

            finishGame() {
                if (this.winner === null) this.isWinner = false; 
                else this.isWinner = (Number(this.winner) === Number(this.userId));
                this.phase = 'finished';
                this.gameEnded = true;
                this.isProcessing = false;
                
                if (this.isWinner) window.Audio.play('victory');
                else window.Audio.play('defeat');
            },

            async submitMove(type, ansIdx = null, powerKey = null) {
                if(this.gameEnded || this.isProcessing || this.isSubmitting) return; 
                this.isSubmitting = true;
                window.Audio.play('ui_click');

                const payload = { type: type };
                if (type === 'answer') payload.answer = ansIdx;
                if (type === 'powerup') payload.powerup_key = powerKey;

                try {
                    await fetch(`{{ route('student.battle.move', $battle) }}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify(payload)
                    });
                } catch(e) {
                    this.isSubmitting = false;
                }
                setTimeout(() => { this.isSubmitting = false; }, 3000); 
            }
        }));
    });
</script>

<script type="module">
    import * as THREE from 'three';
    import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
    import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
    import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';

    window.TitanRenderer = class {
        constructor() {
            this.container = document.getElementById('titan-root');
            const canvasContainer = document.getElementById('webgl-stage');
            this.scene = new THREE.Scene();
            this.scene.fog = new THREE.FogExp2(0x050b14, 0.02); 
            
            this.camera = new THREE.PerspectiveCamera(45, this.container.clientWidth / this.container.clientHeight, 0.1, 1000);
            this.camera.position.set(0, 5, 30); 
            this.camera.lookAt(0, 2, 0);
            
            this.renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
            this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
            this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
            this.renderer.toneMapping = THREE.ReinhardToneMapping;
            canvasContainer.appendChild(this.renderer.domElement);
            
            this.composer = new EffectComposer(this.renderer);
            this.composer.addPass(new RenderPass(this.scene, this.camera));
            this.composer.addPass(new UnrealBloomPass(new THREE.Vector2(this.container.clientWidth, this.container.clientHeight), 1.5, 0.5, 0.85));
            
            this.initWorld();
            this.projectiles = []; 
            this.particles = []; 
            this.animatedMeshes = [];
            this.timeScale = 1.0;
            
            // RTL SETUP: g1 (Player 1/Me) on Right (+X), g2 (Player 2/Enemy) on Left (-X)
            this.g1 = new THREE.Group(); this.g1.position.set(10, 0, 0);
            this.g2 = new THREE.Group(); this.g2.position.set(-10, 0, 0);
            this.scene.add(this.g1, this.g2);
            
            this.animate = this.animate.bind(this);
            requestAnimationFrame(this.animate);
            
            new ResizeObserver(() => {
                this.camera.aspect = this.container.clientWidth / this.container.clientHeight;
                this.camera.updateProjectionMatrix();
                this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
                this.composer.setSize(this.container.clientWidth, this.container.clientHeight);
                
                // Adjust positions for mobile view
                if (this.container.clientWidth < 768) {
                    this.g1.position.set(5, 0, 0); // Right
                    this.g2.position.set(-5, 0, 0); // Left
                    this.camera.position.set(0, 4, 20);
                } else {
                    this.g1.position.set(10, 0, 0); // Right
                    this.g2.position.set(-10, 0, 0); // Left
                    this.camera.position.set(0, 5, 30);
                }
                
            }).observe(this.container);
        }

        initWorld() {
            // SPACE FABRIC
            const planeSize = 400;
            const segments = 60; 
            this.fabricGeo = new THREE.PlaneGeometry(planeSize, planeSize, segments, segments);
            this.fabricGeo.originalPositions = Float32Array.from(this.fabricGeo.attributes.position.array);
            
            const fabricMat = new THREE.MeshStandardMaterial({ 
                color: 0x00aaff, 
                emissive: 0x001133,
                wireframe: true, 
                transparent: true, 
                opacity: 0.15,
                side: THREE.DoubleSide
            });
            
            this.fabricMesh = new THREE.Mesh(this.fabricGeo, fabricMat);
            this.fabricMesh.rotation.x = -Math.PI / 2;
            this.fabricMesh.position.y = -8; 
            this.scene.add(this.fabricMesh);

            // LIGHTING
            const amb = new THREE.AmbientLight(0xffffff, 0.4); 
            this.scene.add(amb);
            
            // RTL LIGHTS: P1 (Right), P2 (Left)
            this.p1Light = new THREE.PointLight(0x00f3ff, 2, 60); 
            this.p1Light.position.set(15, 10, 5); // Right side
            this.scene.add(this.p1Light);
            
            this.p2Light = new THREE.PointLight(0xff0055, 2, 60); 
            this.p2Light.position.set(-15, 10, 5); // Left side
            this.scene.add(this.p2Light);

            // PARTICLES
            const pGeo = new THREE.BufferGeometry();
            const pCount = 2000;
            const pPos = new Float32Array(pCount * 3);
            for(let i=0; i<pCount*3; i+=3) {
                pPos[i] = (Math.random()-0.5) * 300;
                pPos[i+1] = (Math.random()-0.5) * 150;
                pPos[i+2] = (Math.random()-0.5) * 200;
            }
            pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
            const pMat = new THREE.PointsMaterial({ size: 0.2, color: 0xffffff, transparent: true, opacity: 0.4 });
            this.bgParticles = new THREE.Points(pGeo, pMat);
            this.scene.add(this.bgParticles);
        }

        spawnFighters(c1Name, color1, c2Name, color2) {
            this.g1.clear(); this.g2.clear(); this.animatedMeshes = [];
            
            const createHero = (type, color) => {
                const group = new THREE.Group();
                const mainMat = new THREE.MeshStandardMaterial({ color: color, roughness: 0.3, metalness: 0.7, emissive: color, emissiveIntensity: 0.2 });
                const whiteMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.9 });
                const skinMat = new THREE.MeshStandardMaterial({ color: 0xffccaa, roughness: 0.5 });
                
                if (type === 'physicist') { // EINSTEIN
                    const head = new THREE.Mesh(new THREE.SphereGeometry(1, 32, 32), skinMat);
                    head.position.y = 2; group.add(head);
                    const stache = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, 1, 8), whiteMat);
                    stache.rotation.z = Math.PI / 2; stache.position.set(0, 1.8, 0.8); stache.scale.set(1, 0.2, 0.2);
                    group.add(stache);
                    const hairGeo = new THREE.DodecahedronGeometry(0.4);
                    for(let i=0; i<12; i++) {
                        const h = new THREE.Mesh(hairGeo, whiteMat);
                        h.position.set((Math.random()-0.5)*2.2, 2.2 + Math.random(), (Math.random()-0.5)*1.5);
                        if (h.position.length() > 1.1) group.add(h);
                    }
                    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(2.5, 0.05, 8, 50), new THREE.MeshBasicMaterial({ color: color }));
                    ring1.rotation.x = Math.PI / 1.5; this.animatedMeshes.push({ mesh: ring1, speed: 0.05, axis: 'y' });
                    group.add(ring1);
                    const ring2 = ring1.clone(); ring2.rotation.x = -Math.PI / 1.5;
                    this.animatedMeshes.push({ mesh: ring2, speed: -0.05, axis: 'y' }); group.add(ring2);

                } else if (type === 'entropy') { // NEWTON
                    const body = new THREE.Mesh(new THREE.CylinderGeometry(0.8, 1.2, 2.5, 16), new THREE.MeshStandardMaterial({color: 0x222222}));
                    body.position.y = 1.25; group.add(body);
                    const head = new THREE.Mesh(new THREE.SphereGeometry(0.9, 32, 32), skinMat);
                    head.position.y = 3; group.add(head);
                    const wig = new THREE.Mesh(new THREE.SphereGeometry(1, 16, 16, 0, Math.PI * 2, 0, Math.PI/2.5), whiteMat);
                    wig.position.y = 3.1; wig.scale.set(1.1, 1, 1.2); group.add(wig);
                    const apple = new THREE.Mesh(new THREE.SphereGeometry(0.3), new THREE.MeshStandardMaterial({color: 0xff0000}));
                    apple.position.set(2, 3, 0); group.add(apple);
                    this.animatedMeshes.push({ mesh: apple, speed: 0.02, axis: 'orbit_y', parent: group });
                    const prism = new THREE.Mesh(new THREE.ConeGeometry(1.5, 1.5, 3), new THREE.MeshStandardMaterial({color: color, transparent:true, opacity:0.5}));
                    prism.position.y = 0.75; group.add(prism);

                } else if (type === 'tesla') { // TESLA
                    const coilGeo = new THREE.TorusGeometry(1, 0.2, 8, 32);
                    const coilMat = new THREE.MeshStandardMaterial({ color: 0xb87333 });
                    for(let i=0; i<4; i++) {
                        const coil = new THREE.Mesh(coilGeo, coilMat);
                        coil.position.y = 0.5 + (i * 0.6); coil.scale.setScalar(1 - (i * 0.15)); group.add(coil);
                    }
                    const term = new THREE.Mesh(new THREE.TorusGeometry(1.5, 0.4, 16, 50), mainMat);
                    term.position.y = 3.2; term.rotation.x = Math.PI / 2; group.add(term);
                    for(let i=0; i<3; i++) {
                        const spark = new THREE.Mesh(new THREE.OctahedronGeometry(0.2), new THREE.MeshBasicMaterial({color: 0xffffff}));
                        spark.position.set((Math.random()-0.5), 4, (Math.random()-0.5)); group.add(spark);
                        this.animatedMeshes.push({ mesh: spark, speed: 0.2, axis: 'jitter', basePos: spark.position.clone() });
                    }

                } else { // CURIE / PRISM
                    const geo = new THREE.OctahedronGeometry(1.5, 0);
                    const mat = new THREE.MeshPhysicalMaterial({ color: color, transmission: 0.9, opacity: 0.8, metalness: 0, roughness: 0, thickness: 2 });
                    const crystal = new THREE.Mesh(geo, mat);
                    crystal.position.y = 2; group.add(crystal);
                    this.animatedMeshes.push({ mesh: crystal, speed: 0.01, axis: 'xy' });
                    const core = new THREE.Mesh(new THREE.IcosahedronGeometry(0.6), new THREE.MeshBasicMaterial({color: 0xffffff}));
                    core.position.y = 2; group.add(core);
                    for(let i=0; i<6; i++) {
                        const bit = new THREE.Mesh(new THREE.TetrahedronGeometry(0.2), new THREE.MeshBasicMaterial({color: color}));
                        bit.position.set((Math.random()-0.5)*3, 1 + Math.random()*2, (Math.random()-0.5)*3); group.add(bit);
                        this.animatedMeshes.push({ mesh: bit, speed: 0.02, axis: 'y' });
                    }
                }
                return group;
            };

            this.p1Mesh = createHero(c1Name, color1);
            this.g1.add(this.p1Mesh);

            this.p2Mesh = createHero(c2Name, color2);
            this.g2.add(this.p2Mesh);
        }

        // --- NEW VISUAL EFFECTS ---

        createHealEffect(isP1) {
            const group = isP1 ? this.g1 : this.g2;
            for(let i=0; i<20; i++) {
                const geo = new THREE.BoxGeometry(0.2, 0.6, 0.1);
                const mat = new THREE.MeshBasicMaterial({ color: 0x00ff00 });
                const mesh = new THREE.Group();
                const v = new THREE.Mesh(geo, mat);
                const h = new THREE.Mesh(geo, mat); h.rotation.z = Math.PI/2;
                mesh.add(v, h);
                
                mesh.position.copy(group.position).add(new THREE.Vector3((Math.random()-0.5)*3, Math.random()*2, (Math.random()-0.5)*3));
                this.scene.add(mesh);
                this.particles.push({ mesh, type: 'float_up', life: 1.5, speed: 0.05 + Math.random()*0.1 });
            }
        }

        createShieldDeploy(isP1) {
            const group = isP1 ? this.g1 : this.g2;
            const shield = new THREE.Mesh(new THREE.SphereGeometry(3, 32, 32), new THREE.MeshBasicMaterial({ color: 0x00ffff, wireframe: true, transparent: true, opacity: 0 }));
            shield.position.copy(group.position).add(new THREE.Vector3(0, 2, 0));
            shield.scale.set(0.1, 0.1, 0.1);
            this.scene.add(shield);
            this.particles.push({ mesh: shield, type: 'expand_fade', life: 1.0 });
        }

        createAmpEffect(isP1) {
            const group = isP1 ? this.g1 : this.g2;
            const ring = new THREE.Mesh(new THREE.RingGeometry(0.1, 4, 32), new THREE.MeshBasicMaterial({ color: 0xd946ef, side: THREE.DoubleSide, transparent: true, opacity: 0.8 }));
            ring.rotation.x = -Math.PI / 2;
            ring.position.copy(group.position).add(new THREE.Vector3(0, 0.1, 0));
            this.scene.add(ring);
            this.particles.push({ mesh: ring, type: 'expand_ring', life: 1.0 });

            for(let i=0; i<8; i++) {
                 const h = (Math.random()*4)+1;
                 const geo = new THREE.CylinderGeometry(0.05, 0.05, h, 6);
                 const mat = new THREE.MeshBasicMaterial({ color: 0xff00ff });
                 const bolt = new THREE.Mesh(geo, mat);
                 bolt.position.copy(group.position).add(new THREE.Vector3((Math.random()-0.5)*3, h/2, (Math.random()-0.5)*3));
                 this.scene.add(bolt);
                 this.particles.push({ mesh: bolt, type: 'flash', life: 0.3 });
            }
        }

        // --- EXISTING EFFECTS ---

        chargeEffect(isP1, colorHex) {
            const group = isP1 ? this.g1 : this.g2;
            const color = new THREE.Color(colorHex);
            for(let i=0; i<15; i++) {
                const geo = new THREE.SphereGeometry(0.1);
                const mat = new THREE.MeshBasicMaterial({ color: color });
                const p = new THREE.Mesh(geo, mat);
                p.position.copy(group.position).add(new THREE.Vector3((Math.random()-0.5)*4, 1+(Math.random()-0.5)*4, (Math.random()-0.5)*4));
                const target = group.position.clone().add(new THREE.Vector3(0, 1, 0));
                const vel = target.sub(p.position).normalize().multiplyScalar(0.2); 
                this.scene.add(p);
                this.particles.push({ mesh: p, type: 'implode', vel: vel, life: 0.3 });
            }
        }

        fireProjectile(isP1Start, isCrit, colorHex) {
            const col = new THREE.Color(colorHex);
            const startVec = (isP1Start ? this.g1 : this.g2).position.clone().add(new THREE.Vector3(0, 1, 0));
            const endVec = (isP1Start ? this.g2 : this.g1).position.clone().add(new THREE.Vector3(0, 1, 0));
            const mesh = new THREE.Group();
            const core = new THREE.Mesh(new THREE.SphereGeometry(0.8, 16, 16), new THREE.MeshBasicMaterial({ color: 0xffffff }));
            mesh.add(core);
            const shell = new THREE.Mesh(new THREE.SphereGeometry(1.2, 16, 16), new THREE.MeshBasicMaterial({ color: col, transparent: true, opacity: 0.6, wireframe: true }));
            mesh.add(shell);
            const light = new THREE.PointLight(col, 5, 10);
            mesh.add(light);
            mesh.position.copy(startVec);
            this.scene.add(mesh);
            this.projectiles.push({ mesh, start: startVec, end: endVec, progress: 0, color: col });
        }

        createReflectShield(isP1Position, colorHex) {
            const targetGroup = isP1Position ? this.g1 : this.g2;
            const shield = new THREE.Mesh(new THREE.IcosahedronGeometry(3.5, 1), new THREE.MeshBasicMaterial({ color: colorHex, wireframe: true, transparent: true, opacity: 0 }));
            shield.position.copy(targetGroup.position).add(new THREE.Vector3(0,1,0));
            this.scene.add(shield);
            this.particles.push({ mesh: shield, type: 'shield_flash', life: 0.8 });
        }

        createExplosion(isP1Target, colorHex, isSmall = false) {
            const targetGroup = isP1Target ? this.g1 : this.g2; 
            const impactPos = targetGroup.position.clone().add(new THREE.Vector3(0, 1, 0)); 
            if(!isSmall) this.shake = 1.5; 
            const ring = new THREE.Mesh(new THREE.RingGeometry(0.5, 1, 32), new THREE.MeshBasicMaterial({ color: colorHex, side: THREE.DoubleSide, transparent: true }));
            ring.position.copy(impactPos);
            ring.lookAt(this.camera.position); 
            this.scene.add(ring);
            this.particles.push({ mesh: ring, type: 'shockwave', life: 0.5 });
        }

        shatterMesh(isP1) {
            const targetGroup = isP1 ? this.g1 : this.g2;
            const targetMesh = isP1 ? this.p1Mesh : this.p2Mesh;
            targetMesh.visible = false;
            for(let i=0; i<30; i++) {
                const chunk = new THREE.Mesh(new THREE.TetrahedronGeometry(Math.random()), new THREE.MeshBasicMaterial({ color: 0xffffff, wireframe: true }));
                chunk.position.copy(targetGroup.position).add(new THREE.Vector3(0, (Math.random()*3)-1.5, 0));
                const vel = new THREE.Vector3((Math.random()-0.5)*15, Math.random()*10, (Math.random()-0.5)*15);
                this.scene.add(chunk);
                this.particles.push({ mesh: chunk, type: 'phys_spark', vel: vel, life: 3.0 });
            }
        }

        floatText(txt, isTargetP1, color) {
            const el = document.createElement('div'); el.className = 'dmg-popup'; el.innerText = txt;
            el.style.background = `-webkit-linear-gradient(#fff, ${color})`; el.style.webkitBackgroundClip = 'text'; el.style.webkitTextFillColor = 'transparent';
            // RTL Logic: P1 (Me) is Right (75%), P2 (Enemy) is Left (25%)
            el.style.left = isTargetP1 ? '75%' : '25%'; 
            el.style.top = '40%';
            document.getElementById('titan-root').appendChild(el); setTimeout(() => el.remove(), 1500);
        }

        animate() {
            requestAnimationFrame(this.animate);
            const delta = 0.016 * this.timeScale;
            this.frame = (this.frame || 0) + 1;
            
            const time = Date.now() * 0.0005;

            // Animate Fabric
            if(this.fabricGeo && this.fabricGeo.originalPositions) {
                const positions = this.fabricGeo.attributes.position.array;
                const orig = this.fabricGeo.originalPositions;
                const t = Date.now() * 0.001; 
                
                for(let i=0; i < positions.length; i+=3) {
                    const x = orig[i];
                    const y = orig[i+1];
                    const wave1 = Math.sin(x * 0.05 + t) * 2;
                    const wave2 = Math.cos(y * 0.03 + t * 0.8) * 2;
                    const wave3 = Math.sin((x + y) * 0.02 + t * 0.5) * 3;
                    
                    positions[i+2] = wave1 + wave2 + wave3;
                }
                this.fabricGeo.attributes.position.needsUpdate = true;
            }
            
            if(this.bgParticles) {
                 this.bgParticles.rotation.y = time * 0.05;
                 this.bgParticles.position.y = Math.sin(time * 0.5) * 0.5;
            }

            if(this.p1Light) this.p1Light.intensity = 2 + Math.sin(Date.now() * 0.002) * 0.5;
            if(this.p2Light) this.p2Light.intensity = 2 + Math.cos(Date.now() * 0.002) * 0.5;

            this.animatedMeshes.forEach(item => {
                if(item.mesh.parent && item.mesh.parent.visible) {
                    if (item.axis === 'xy') { item.mesh.rotation.x += item.speed * this.timeScale; item.mesh.rotation.y += item.speed * this.timeScale; }
                    else if (item.axis === 'jitter') {
                        if(this.frame%5===0) item.mesh.position.copy(item.basePos).add(new THREE.Vector3((Math.random()-0.5)*0.5, (Math.random()-0.5)*0.5, (Math.random()-0.5)*0.5));
                    }
                    else if (item.axis === 'orbit_y') {
                        const t = Date.now() * 0.001;
                        item.mesh.position.x = Math.sin(t) * 2;
                        item.mesh.position.z = Math.cos(t) * 2;
                    }
                    else { item.mesh.rotation[item.axis] += item.speed * this.timeScale; }
                }
            });

            this.g1.position.y = Math.sin(Date.now()*0.002)*0.2;
            this.g2.position.y = Math.cos(Date.now()*0.002)*0.2;

            for(let i=this.projectiles.length-1; i>=0; i--) { 
                const p = this.projectiles[i]; p.progress += 0.05 * this.timeScale; 
                p.mesh.position.lerpVectors(p.start, p.end, p.progress); 
                p.mesh.rotation.z += 0.5; p.mesh.rotation.x += 0.5;
                if(p.progress >= 1) { this.scene.remove(p.mesh); this.projectiles.splice(i, 1); } 
            }
            
            for(let i=this.particles.length-1; i>=0; i--) { 
                const p = this.particles[i]; p.life -= 0.02 * this.timeScale; 
                
                if (p.type === 'implode') p.mesh.position.add(p.vel.clone().multiplyScalar(this.timeScale)); 
                else if (p.type === 'shockwave') { p.mesh.scale.multiplyScalar(1.15); p.mesh.material.opacity = p.life * 2; } 
                else if (p.type === 'phys_spark') { p.mesh.position.addScaledVector(p.vel, 0.016 * this.timeScale); p.vel.y -= 0.1 * this.timeScale; }
                else if (p.type === 'shield_flash') { p.mesh.rotation.y += 0.2 * this.timeScale; p.mesh.scale.multiplyScalar(1.02); p.mesh.material.opacity = Math.sin(p.life * Math.PI) * 0.8; }
                else if (p.type === 'float_up') { p.mesh.position.y += p.speed; p.mesh.rotation.y += 0.1; p.mesh.material.opacity = p.life; }
                else if (p.type === 'expand_fade') { p.mesh.scale.addScalar(0.1); p.mesh.material.opacity = p.life; }
                else if (p.type === 'expand_ring') { p.mesh.scale.multiplyScalar(1.05); p.mesh.material.opacity = p.life; }
                else if (p.type === 'flash') { p.mesh.material.opacity = p.life * 3; }
                
                if(p.mesh.material && p.type !== 'shield_flash') p.mesh.material.opacity = p.life;
                if(p.life <= 0) { this.scene.remove(p.mesh); this.particles.splice(i, 1); } 
            }

            if(this.shake > 0) { 
                this.camera.position.x = (Math.random()-0.5) * this.shake; 
                this.camera.position.y = 5 + (Math.random()-0.5) * this.shake; 
                this.shake -= 0.1; 
            } else { this.camera.position.lerp(new THREE.Vector3(0, 5, 30), 0.1); }
            this.composer.render();
        }
    }
</script>
@endsection