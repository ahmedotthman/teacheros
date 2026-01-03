@extends('layouts.admin')
@section('title', 'Physics Battles | معارك الفيزياء')

@section('content')
<!-- 
    PHYSICS BATTLES: LOBBY (Enhanced Mobile & Real-time)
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

    /* CUSTOM STYLES */
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@500;700;900&family=Rajdhani:wght@500;600;700&display=swap');
    
    body, .font-arabic { font-family: 'Cairo', sans-serif; }
    .font-tech { font-family: 'Rajdhani', sans-serif; }
    
    /* Dynamic Font based on Lang */
    [lang="en"] { font-family: 'Rajdhani', sans-serif; }
    [lang="ar"] { font-family: 'Cairo', sans-serif; }

    .char-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        clip-path: polygon(10% 0, 100% 0, 100% 90%, 90% 100%, 0 100%, 0 10%);
        /* Direction handled by parent dir attribute */
    }
    .char-card.selected {
        background: linear-gradient(135deg, rgba(var(--c-rgb), 0.15), rgba(0,0,0,0.4));
        border-color: var(--c-hex);
        box-shadow: 0 0 30px rgba(var(--c-rgb), 0.3), inset 0 0 10px rgba(var(--c-rgb), 0.1);
        transform: translateY(-5px) scale(1.02);
        z-index: 10;
    }
    .char-card:hover:not(.selected) {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255,255,255,0.3);
        transform: translateY(-2px);
    }
    
    .btn-action {
        background: linear-gradient(180deg, #1a1a1a, #0a0a0a);
        border: 1px solid #333;
        transition: all 0.3s ease;
        clip-path: polygon(15px 0, 100% 0, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0 100%, 0 15px);
    }
    .btn-action:hover:not(:disabled) {
        border-color: var(--theme-color);
        box-shadow: 0 0 25px var(--theme-glow), inset 0 0 10px var(--theme-glow);
        text-shadow: 0 0 8px var(--theme-color);
        color: #fff;
        transform: scale(1.02);
    }
    .btn-action:disabled { opacity: 0.4; filter: grayscale(1); cursor: not-allowed; }

    .scanlines { position: absolute; inset: 0; pointer-events: none; z-index: 5; background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06)); background-size: 100% 4px, 6px 100%; opacity: 0.3; }
    
    @keyframes radar { 
        0% { width: 0; height: 0; opacity: 0.8; }
        100% { width: 300px; height: 300px; opacity: 0; }
    }
</style>

<div class="w-full h-[100dvh] p-0 overflow-hidden relative bg-[#020204]">
    
    <!-- LOBBY CONTAINER -->
    <div id="lobby-root" class="relative w-full h-full overflow-hidden select-none text-white flex flex-col font-sans" 
         x-data="matchmaking()"
         x-init="initAudio()"
         :dir="dir" :lang="locale">
        
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Background & Overlay -->
        <div id="webgl-lobby" class="absolute inset-0 z-0"></div>
        <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#020204] via-[#020204]/40 to-[#020204]/90 pointer-events-none"></div>

        <div class="scanlines"></div>

        <!-- MUTE BUTTON (Top Left/Right based on Dir) -->
        <div class="absolute top-4 z-50 pointer-events-auto" :class="dir === 'rtl' ? 'left-4' : 'right-4'">
            <button @click="toggleSound()" class="btn-action w-10 h-10 rounded-full flex items-center justify-center border border-gray-600 bg-black/50 hover:bg-white/10 transition-colors text-lg" :class="{'text-red-500': muted, 'text-cyan-400': !muted}">
                <i class="fa-solid" :class="muted ? 'fa-volume-xmark' : 'fa-volume-high'"></i>
            </button>
        </div>

        <!-- MAIN CONTENT -->
        <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 flex flex-col h-full">
            
            <!-- HEADER -->
            <div class="text-center pt-6 sm:pt-10 flex-shrink-0">
                <div class="inline-flex items-center gap-2 mb-2 px-3 py-1 border border-cyan-500/30 rounded-full bg-cyan-900/20 backdrop-blur-md" dir="ltr">
                    <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></div>
                    <span class="text-cyan-400 text-xs font-bold tracking-widest" x-text="t('system_online')"></span>
                </div>
                <h1 class="text-4xl sm:text-6xl md:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-b from-white to-gray-400 drop-shadow-[0_0_15px_rgba(255,255,255,0.3)] mb-1 leading-tight" x-text="t('physics_battles')">
                </h1>
                <p class="text-gray-400 text-sm sm:text-lg tracking-[0.2em] uppercase opacity-80" x-text="t('choose_fighter')"></p>
            </div>

            <!-- CHARACTER SELECTOR (Flexible Center) -->
            <div class="flex-grow flex items-center justify-center w-full py-4 overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 w-full max-w-5xl">
                    <template x-for="(char, key) in chars" :key="key">
                        <button @click="selectChar(key)"
                                @mouseenter="playHover()"
                                class="char-card group relative flex flex-col items-center justify-center p-4 text-center h-48 sm:h-80"
                                :class="{'selected': selectedChar === key}"
                                :style="`--c-hex: ${char.colorHex}; --c-rgb: ${char.colorRgb}`">
                            
                            <!-- Glowing Background -->
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/60"></div>
                            
                            <!-- Icon -->
                            <div class="relative z-10 w-16 h-16 sm:w-24 sm:h-24 rounded-full flex items-center justify-center border-2 border-white/10 group-hover:border-white/30 transition-all duration-300 mb-3 sm:mb-6 bg-black/30"
                                 :class="{'scale-110': selectedChar === key}"
                                 :style="selectedChar === key ? `border-color: ${char.colorHex}; box-shadow: 0 0 25px ${char.colorHex}` : ''">
                                <i :class="char.icon" class="text-3xl sm:text-5xl transition-all duration-300"
                                   :style="`color: ${selectedChar === key ? '#fff' : char.colorHex}; filter: drop-shadow(0 0 10px ${char.colorHex})`"></i>
                            </div>

                            <h3 class="relative z-10 font-bold text-lg sm:text-2xl mb-1" 
                                :style="selectedChar === key ? `color: ${char.colorHex}` : 'color: #fff'" 
                                x-text="t(char.nameKey)"></h3>
                            
                            <div class="relative z-10 h-[1px] w-8 sm:w-12 bg-white/20 my-1 sm:my-2"></div>
                            
                            <p class="relative z-10 text-[10px] sm:text-sm text-gray-400 font-bold" x-text="t(char.typeKey)"></p>

                            <!-- Checkmark -->
                            <div x-show="selectedChar === key" x-transition.scale class="absolute top-2 text-lg sm:text-xl" 
                                 :class="dir === 'rtl' ? 'right-2' : 'left-2'"
                                 :style="`color: ${char.colorHex}`">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <!-- FOOTER CONTROLS -->
            <div class="flex-shrink-0 pb-6 sm:pb-10 pt-2 text-center relative z-30">
                
                <!-- IDLE STATE -->
                <div x-show="status === 'idle'" class="flex flex-col sm:flex-row gap-4 justify-center items-center px-4">
                    
                    <!-- PVP Button -->
                    <button @click="startMatchmaking('pvp')" 
                            @mouseenter="playHover()"
                            :disabled="!selectedChar"
                            class="btn-action w-full sm:w-72 h-16 sm:h-20 flex items-center justify-between px-6 group"
                            style="--theme-color: #00f3ff; --theme-glow: rgba(0, 243, 255, 0.4)">
                        <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <div class="font-bold text-xl sm:text-2xl text-white group-hover:text-cyan-400" x-text="t('challenge_player')"></div>
                            <div class="text-[10px] sm:text-xs text-gray-500 group-hover:text-gray-300" x-text="t('online_1v1')"></div>
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-cyan-900/30 flex items-center justify-center border border-cyan-500/30 group-hover:border-cyan-400">
                            <i class="fa-solid fa-globe text-lg sm:text-xl text-cyan-400"></i>
                        </div>
                    </button>

                    <!-- AI Button -->
                    <button @click="startMatchmaking('ai')" 
                            @mouseenter="playHover()"
                            :disabled="!selectedChar"
                            class="btn-action w-full sm:w-72 h-16 sm:h-20 flex items-center justify-between px-6 group"
                            style="--theme-color: #ff0055; --theme-glow: rgba(255, 0, 85, 0.4)">
                        <div :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                            <div class="font-bold text-xl sm:text-2xl text-white group-hover:text-pink-500" x-text="t('solo_training')"></div>
                            <div class="text-[10px] sm:text-xs text-gray-500 group-hover:text-gray-300" x-text="t('vs_ai')"></div>
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-pink-900/30 flex items-center justify-center border border-pink-500/30 group-hover:border-pink-400">
                            <i class="fa-solid fa-microchip text-lg sm:text-xl text-pink-500"></i>
                        </div>
                    </button>
                </div>

                <!-- MATCHMAKING STATE -->
                <div x-show="status !== 'idle'" x-cloak class="flex flex-col items-center justify-center">
                    
                    <!-- Radar Animation -->
                    <div class="relative w-32 h-32 sm:w-48 sm:h-48 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 border border-gray-700 rounded-full"></div>
                        <div class="absolute inset-0 border border-gray-700 rounded-full scale-75"></div>
                        <div class="absolute inset-0 border border-gray-700 rounded-full scale-50"></div>
                        
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full border border-current animate-[radar_2s_ease-out_infinite]"
                             :class="status.includes('pvp') ? 'text-cyan-500' : 'text-pink-500'"></div>
                        
                        <div class="relative z-10 text-3xl sm:text-5xl animate-pulse" :class="status.includes('pvp') ? 'text-cyan-400' : 'text-pink-500'">
                            <i class="fa-solid" :class="status.includes('pvp') ? 'fa-satellite-dish' : 'fa-robot'"></i>
                        </div>
                    </div>

                    <h3 class="font-bold text-2xl sm:text-3xl text-white mb-2" x-text="t(statusMessage)"></h3>
                    <p class="text-sm text-gray-400 animate-pulse mb-6" x-text="t(subMessage)"></p>
                    
                    <button @click="cancelMatchmaking()" 
                            x-show="status !== 'redirecting'"
                            class="px-8 py-2 rounded-full border border-red-500/50 text-red-400 hover:bg-red-500/10 hover:text-red-200 transition font-bold text-sm"
                            x-text="t('cancel_search')">
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script type="importmap">
    { "imports": { "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js" } }
</script>

<script>
    class SoundManager {
        constructor() {
            this.muted = false;
            this.assets = {
                'ui_click':      '/sounds/ui_blip.mp3',
                'ui_hover':      '/sounds/ui_hover.mp3',
                'shield_up':     '/sounds/shield_deploy.mp3', 
                'alarm':         '/sounds/lockon_alarm.mp3',  
                'ost':           '/sounds/ost.mp3',           
            };
            this.buffers = {};
            this.ostSource = null;
            this.ctx = new (window.AudioContext || window.webkitAudioContext)();
            Object.keys(this.assets).forEach(key => this.loadSound(key, this.assets[key]));
        }

        async loadSound(key, url) {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                const audioBuffer = await this.ctx.decodeAudioData(arrayBuffer);
                this.buffers[key] = audioBuffer;
            } catch (e) {
                // console.warn(`Failed to load sound: ${key}`);
            }
        }

        play(type, vol = 0.5, loop = false) {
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

    function matchmaking() {
        return {
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    system_online: { ar: 'النظام يعمل', en: 'SYSTEM ONLINE' },
                    physics_battles: { ar: 'معارك الفيزياء', en: 'Physics Battles' },
                    choose_fighter: { ar: 'اختر مقاتلك', en: 'Choose Your Fighter' },
                    
                    // Characters
                    einstein: { ar: 'أينشتاين', en: 'Einstein' },
                    relativity: { ar: 'النسبية', en: 'Relativity' },
                    newton: { ar: 'نيوتن', en: 'Newton' },
                    mechanics: { ar: 'الميكانيكا', en: 'Mechanics' },
                    tesla: { ar: 'تيسلا', en: 'Tesla' },
                    electricity: { ar: 'الكهرباء', en: 'Electricity' },
                    curie: { ar: 'كوري', en: 'Curie' },
                    radiation: { ar: 'الإشعاع', en: 'Radiation' },

                    // Buttons
                    challenge_player: { ar: 'تحدي لاعب', en: 'Challenge Player' },
                    online_1v1: { ar: 'أونلاين 1 ضد 1', en: 'Online 1 vs 1' },
                    solo_training: { ar: 'تدريب فردي', en: 'Solo Training' },
                    vs_ai: { ar: 'ضد الذكاء الاصطناعي', en: 'Vs AI' },
                    cancel_search: { ar: 'إلغاء البحث', en: 'Cancel Search' },

                    // Status
                    searching_pvp: { ar: 'جاري البحث', en: 'Searching' },
                    searching_ai: { ar: 'جاري التحميل', en: 'Loading' },
                    waiting: { ar: 'في انتظار الخصم', en: 'Waiting for Opponent' },
                    redirecting: { ar: 'تم الاتصال!', en: 'Connected!' },
                    
                    sub_searching_pvp: { ar: 'جاري مسح الشبكة بحثاً عن منافسين...', en: 'Scanning network for opponents...' },
                    sub_searching_ai: { ar: 'تجهيز المحاكاة الفيزيائية...', en: 'Initializing physics simulation...' },
                    sub_waiting: { ar: 'تم إنشاء الغرفة، في انتظار انضمام لاعب آخر...', en: 'Room created, waiting for player...' },
                    sub_redirecting: { ar: 'الانتقال إلى ساحة المعركة...', en: 'Teleporting to battle arena...' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },

            selectedChar: null,
            status: 'idle', 
            battleId: null,
            muted: false,
            pollTimeout: null,
            
            initAudio() {
                window.Audio = new SoundManager();
                // Autoplay OST logic remains same
                // ...
            },

            toggleSound() {
                this.muted = !this.muted;
                if(window.Audio) window.Audio.muted = this.muted;
            },
            
            playHover() {
                if(window.Audio && this.status === 'idle') window.Audio.play('ui_hover', 0.2);
            },

            get statusMessage() {
                if(this.status === 'searching_pvp') return 'searching_pvp';
                if(this.status === 'searching_ai') return 'searching_ai';
                if(this.status === 'waiting') return 'waiting';
                if(this.status === 'redirecting') return 'redirecting';
                return '';
            },
            
            get subMessage() {
                if(this.status === 'searching_pvp') return 'sub_searching_pvp';
                if(this.status === 'searching_ai') return 'sub_searching_ai';
                if(this.status === 'waiting') return 'sub_waiting';
                if(this.status === 'redirecting') return 'sub_redirecting';
                return '';
            },

            // Updated chars object to use keys
            chars: {
                physicist: { nameKey: "einstein", typeKey: 'relativity', colorHex: '#00f3ff', colorRgb: '0, 243, 255', icon: 'fa-solid fa-atom' },
                entropy:   { nameKey: "newton",   typeKey: 'mechanics',  colorHex: '#ff0055', colorRgb: '255, 0, 85',   icon: 'fa-solid fa-apple-whole' },
                tesla:     { nameKey: "tesla",    typeKey: 'electricity',colorHex: '#aa00ff', colorRgb: '170, 0, 255',  icon: 'fa-solid fa-bolt' },
                prism:     { nameKey: "curie",    typeKey: 'radiation',  colorHex: '#00ff00', colorRgb: '0, 255, 0',    icon: 'fa-solid fa-gem' }
            },

            selectChar(key) {
                if(this.status === 'idle') {
                    this.selectedChar = key;
                    if(window.Audio) window.Audio.play('ui_click', 0.6);
                }
            },

            async startMatchmaking(mode) {
                if (!this.selectedChar || this.status !== 'idle') return;
                if(window.Audio) window.Audio.play('shield_up', 0.7);
                this.status = mode === 'pvp' ? 'searching_pvp' : 'searching_ai';

                try {
                    const response = await fetch('{{ route("student.battle.matchmake") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify({ character: this.selectedChar, mode: mode })
                    });

                    const data = await response.json();
                    
                    if (data.status === 'joined') {
                        this.battleId = data.battle_id;
                        this.status = 'redirecting';
                        if(window.Audio) window.Audio.play('alarm', 0.6);
                        setTimeout(() => { window.location.href = "/student/battle/" + this.battleId; }, 1500);
                    } else if (data.status === 'waiting') {
                        this.battleId = data.battle_id;
                        this.status = 'waiting';
                        this.pollStatus();
                    }
                } catch (e) {
                    this.status = 'idle';
                }
            },
            
            async pollStatus() {
                if (this.status !== 'waiting') return;
                try {
                    const res = await fetch(`/student/battle/${this.battleId}/state`);
                    const data = await res.json();
                    if (data.status === 'started') {
                        this.status = 'redirecting';
                        if(window.Audio) window.Audio.play('alarm', 0.6);
                        window.location.href = "/student/battle/" + this.battleId;
                        return;
                    }
                    this.pollTimeout = setTimeout(() => this.pollStatus(), 1500); 
                } catch (e) {
                    this.pollTimeout = setTimeout(() => this.pollStatus(), 2000);
                }
            },

            async cancelMatchmaking() {
                if (this.pollTimeout) clearTimeout(this.pollTimeout);
                if (this.battleId) {
                    try {
                        await fetch('{{ route("student.battle.cancel") }}', { 
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                            body: JSON.stringify({ battle_id: this.battleId })
                        });
                    } catch(e) {}
                }
                this.status = 'idle';
                this.battleId = null;
            }
        }
    }
</script>

<script type="module">
    import * as THREE from 'three';

    // BACKGROUND (Responsive Bumpy Space Fabric)
    const container = document.getElementById('webgl-lobby');
    
    if (container) {
        const scene = new THREE.Scene();
        scene.fog = new THREE.FogExp2(0x050b14, 0.02);

        const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
        camera.position.set(0, 2, 8); 
        camera.lookAt(0, 0, 0);

        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
        container.appendChild(renderer.domElement);

        // FABRIC
        const planeSize = 100;
        const segments = 40;
        const fabricGeo = new THREE.PlaneGeometry(planeSize, planeSize, segments, segments);
        fabricGeo.originalPositions = Float32Array.from(fabricGeo.attributes.position.array);
        
        const fabricMat = new THREE.MeshStandardMaterial({ 
            color: 0x00aaff, 
            emissive: 0x001133,
            wireframe: true, 
            transparent: true, 
            opacity: 0.15,
            side: THREE.DoubleSide
        });
        
        const fabricMesh = new THREE.Mesh(fabricGeo, fabricMat);
        fabricMesh.rotation.x = -Math.PI / 2;
        fabricMesh.position.y = -3;
        scene.add(fabricMesh);

        // LIGHTS
        const amb = new THREE.AmbientLight(0xffffff, 0.5); scene.add(amb);
        const light1 = new THREE.PointLight(0x00f3ff, 2, 20); light1.position.set(-5, 5, 5); scene.add(light1);
        const light2 = new THREE.PointLight(0xff0055, 2, 20); light2.position.set(5, 5, 5); scene.add(light2);

        // PARTICLES
        const pGeo = new THREE.BufferGeometry();
        const pCount = 800;
        const pPos = new Float32Array(pCount * 3);
        for(let i=0; i<pCount*3; i+=3) {
            pPos[i] = (Math.random() - 0.5) * 50;
            pPos[i+1] = (Math.random() - 0.5) * 30;
            pPos[i+2] = (Math.random() - 0.5) * 30;
        }
        pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
        const pMat = new THREE.PointsMaterial({ size: 0.08, color: 0xffffff, transparent: true, opacity: 0.4 });
        const bgParticles = new THREE.Points(pGeo, pMat);
        scene.add(bgParticles);

        function animate() {
            requestAnimationFrame(animate);
            const time = Date.now() * 0.0005;

            // Wave
            const positions = fabricGeo.attributes.position.array;
            const orig = fabricGeo.originalPositions;
            for(let i=0; i < positions.length; i+=3) {
                const x = orig[i];
                const y = orig[i+1];
                const wave1 = Math.sin(x * 0.2 + time) * 0.5;
                const wave2 = Math.cos(y * 0.1 + time * 0.8) * 0.5;
                positions[i+2] = wave1 + wave2;
            }
            fabricGeo.attributes.position.needsUpdate = true;

            bgParticles.rotation.y = time * 0.05;
            bgParticles.position.y = Math.sin(time * 0.5) * 0.5;

            light1.intensity = 2 + Math.sin(time * 2) * 0.5;
            light2.intensity = 2 + Math.cos(time * 2) * 0.5;

            renderer.render(scene, camera);
        }
        animate();

        new ResizeObserver(() => {
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        }).observe(container);
    }
</script>
@endsection