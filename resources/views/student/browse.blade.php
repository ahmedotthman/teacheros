@extends('layouts.admin')

@section('title', 'SchoolButCool')

@section('styles')
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Outfit:wght@300;400;700&family=Playfair+Display:ital,wght@1,400&display=swap" rel="stylesheet">
    
    <style>
        /* === DASHBOARD OVERRIDES === */
        /* Make the main container transparent so we can see the canvas */
        main {
            background: transparent !important;
            /* Hide X overflow strictly */
            overflow-x: hidden !important; 
        }

        :root {
            --color-physics: #3b82f6; /* Blue-500 to match Logo Book */
            --color-chem: #10b981;    /* Emerald-500 to match Logo Bolt */
            --bg-dark: #050505;
        }

        /* Scope fonts to this page content */
        .browse-scope {
            font-family: 'Outfit', sans-serif;
            color: white;
            position: relative;
        }

        /* Typography overrides */
        .browse-scope h1, .browse-scope h2, .browse-scope h3 {
            font-family: 'Orbitron', sans-serif;
        }

        .serif-accent {
            font-family: 'Playfair Display', serif;
        }

        /* Canvas Background */
        #canvas-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 0; /* Behind content, above dashboard background */
            opacity: 0; /* Fade in on load */
            transition: opacity 1.5s ease;
            pointer-events: none;
        }

        /* Custom Cursor */
        .cursor-dot,
        .cursor-outline {
            position: fixed;
            top: 0;
            left: 0;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            z-index: 9999;
            pointer-events: none;
            display: none;
        }
        
        /* Only show custom cursor on devices with fine pointers (mouse) */
        @media (pointer: fine) {
            .cursor-dot, .cursor-outline { display: block; }
            /* We target the main scrolling area for the cursor hide */
            main { cursor: none; }
        }

        .cursor-dot {
            width: 8px;
            height: 8px;
            background-color: white;
        }
        .cursor-outline {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: width 0.2s, height 0.2s, background-color 0.2s;
        }
        
        /* Interactive Hover States (applied to body via JS) */
        body.hover-physics .cursor-outline {
            border-color: var(--color-physics);
            background-color: rgba(59, 130, 246, 0.1);
            width: 60px;
            height: 60px;
        }
        body.hover-chem .cursor-outline {
            border-color: var(--color-chem);
            background-color: rgba(16, 185, 129, 0.1);
            width: 60px;
            height: 60px;
        }

        /* Glassmorphism Utilities */
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .gradient-text-physics {
            background: linear-gradient(135deg, #fff, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .gradient-text-chem {
            background: linear-gradient(135deg, #fff, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Scroll Progress Bar */
        .progress-bar {
            position: fixed;
            top: 0;
            right: 0;
            width: 2px;
            height: 0%;
            background: white;
            z-index: 50;
        }

        /* Layout Helpers */
        .section-h {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 10;
        }
    </style>
@endsection

@section('content')
<div class="browse-scope">
    
    <!-- Custom Cursor -->
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <!-- Scroll Progress -->
    <div class="progress-bar" id="progressBar"></div>

    <!-- 3D Background -->
    <div id="canvas-container"></div>

    <!-- Hero Section -->
    <section class="section-h px-6 md:px-20 pt-20">
        <div class="max-w-5xl z-10">
            <p class="text-sm md:text-base text-gray-400 mb-4 tracking-[0.2em] reveal-text">THE DUALITY OF KNOWLEDGE</p>
            <h1 class="text-5xl md:text-8xl font-black leading-tight mb-8 reveal-text">
                MASTER THE <br>
                <span class="serif-accent italic text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">UNIVERSE</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl leading-relaxed mb-10 reveal-text">
                Physics explains the forces that move us. Chemistry explains the matter that makes us. 
                Join <strong>SchoolButCool</strong> on a journey from the subatomic to the galactic.
            </p>
            
            <div class="flex gap-4 reveal-text">
                <div class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-500">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Physics
                </div>
                <div class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-500">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Chemistry
                </div>
            </div>
            
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-50 animate-bounce">
                <span class="text-[10px] uppercase tracking-widest">Explore</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            </div>
        </div>
    </section>

    <!-- Physics Section -->
    <section class="section-h px-6 md:px-20 relative">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/10 to-transparent pointer-events-none"></div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center z-10">
            <!-- Ensure this div is visible even if animation fails by setting default opacity in CSS if needed, or rely on correct ScrollTrigger -->
            <div class="glass-panel p-8 md:p-12 rounded-2xl border-l-4 border-blue-500 transform transition-transform hover:scale-[1.02] duration-500 physics-trigger" data-cursor="physics">
                <div class="text-blue-400 text-6xl mb-6">F<span class="text-2xl align-top text-gray-500">=ma</span></div>
                <h2 class="text-4xl md:text-6xl font-bold mb-2 gradient-text-physics">MR. ABDELWAHAB</h2>
                <h3 class="text-xl tracking-widest text-gray-400 mb-6">THE ARCHITECT OF MOTION</h3>
                <p class="text-gray-300 leading-relaxed mb-8">
                    Physics isn't just equations; it's the language of reality. Mr. Abdelwahab deconstructs the complex laws of thermodynamics, quantum mechanics, and electromagnetism into intuitive concepts. Visualize the invisible forces that bind the cosmos.
                </p>
                <ul class="space-y-3 mb-8 text-sm text-gray-400">
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-blue-500 rounded-full"></span>Interactive Mechanics Simulations</li>
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-blue-500 rounded-full"></span>Quantum Theory Simplified</li>
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-blue-500 rounded-full"></span>Real-world Engineering Applications</li>
                </ul>
            </div>
            <div class="hidden md:block"></div>
        </div>
    </section>

    <!-- Chemistry Section -->
    <section class="section-h px-6 md:px-20 relative justify-end">
        <div class="absolute inset-0 bg-gradient-to-l from-emerald-900/10 to-transparent pointer-events-none"></div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center z-10">
            <div class="hidden md:block"></div>
            
            <div class="glass-panel p-8 md:p-12 rounded-2xl border-r-4 border-emerald-500 transform transition-transform hover:scale-[1.02] duration-500 chem-trigger" data-cursor="chem">
                <div class="text-emerald-400 text-6xl mb-6 flex items-center gap-2">
                    <span>C</span>
                    <span class="text-2xl text-gray-500 mt-4">6</span>
                    <span>H</span>
                    <span class="text-2xl text-gray-500 mt-4">12</span>
                </div>
                <h2 class="text-4xl md:text-6xl font-bold mb-2 gradient-text-chem">MR. KHALED</h2>
                <h3 class="text-xl tracking-widest text-gray-400 mb-6">THE ALCHEMIST OF MATTER</h3>
                <p class="text-gray-300 leading-relaxed mb-8">
                    From the bonds that hold water together to the reactions that power stars. Mr. Khaled turns the periodic table into a playground. Experience chemistry through reaction visualization, organic synthesis, and molecular geometry.
                </p>
                <ul class="space-y-3 mb-8 text-sm text-gray-400">
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-emerald-500 rounded-full"></span>3D Molecular Visualization</li>
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-emerald-500 rounded-full"></span>Organic Synthesis Mastery</li>
                    <li class="flex items-center gap-3"><span class="w-1 h-1 bg-emerald-500 rounded-full"></span>Stoichiometry Made Simple</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Integration / Stats -->
    <section class="py-32 px-6 md:px-20 border-y border-white/5 bg-black/50 backdrop-blur-sm relative z-10">
        <div class="max-w-7xl mx-auto text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold mb-4">PROVEN RESULTS</h2>
            <p class="text-gray-400">Join the top achievers in the region.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6">
                <div class="text-5xl md:text-7xl font-bold text-white mb-2">500+</div>
                <div class="text-xs uppercase tracking-widest text-gray-500">Students Yearly</div>
            </div>
            <div class="p-6 border-x-0 md:border-x border-white/10">
                <div class="text-5xl md:text-7xl font-bold text-white mb-2">98%</div>
                <div class="text-xs uppercase tracking-widest text-gray-500">Pass Rate</div>
            </div>
            <div class="p-6">
                <div class="text-5xl md:text-7xl font-bold text-white mb-2">50+</div>
                <div class="text-xs uppercase tracking-widest text-gray-500">Medical School Admissions</div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-h px-6 md:px-20 relative">
        <div class="max-w-4xl mx-auto w-full z-10 text-center">
            <h2 class="text-5xl md:text-7xl font-bold mb-8">START YOUR <br><span class="serif-accent italic text-gray-500">EVOLUTION</span></h2>
            <p class="text-gray-300 mb-12 max-w-lg mx-auto">
                Limited spots available for the upcoming academic year. Reserve your seat for Physics, Chemistry, or the Combined Science Package.
            </p>

            <div class="glass-panel p-12 rounded-2xl max-w-lg mx-auto text-center transform hover:scale-105 transition-all duration-500 border border-white/10 shadow-2xl shadow-blue-500/10">
                
                <div class="mb-8">
                      <!-- Animated Atom Icon -->
                      <div class="inline-block relative">
                          <i class="fa-solid fa-atom text-6xl text-white/90 animate-[spin_10s_linear_infinite]"></i>
                          <div class="absolute inset-0 bg-white/20 blur-xl rounded-full"></div>
                      </div>
                </div>

                <h3 class="text-2xl font-bold mb-4 tracking-widest uppercase text-white">Join SchoolButCool</h3>
                <p class="text-gray-300 text-sm mb-8 leading-relaxed">
                    Unlock exclusive access to interactive simulations, quizzes, and live sessions with Mr. Abdelwahab & Mr. Khaled.
                </p>
                
                <!-- Call to Action Button connecting to Admin Popup -->
                <button @click="openAuthModal()" class="group relative w-full bg-white text-black font-black py-4 px-8 rounded-full overflow-hidden transition-all hover:scale-[1.02] hover:shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                    <span class="relative z-10 uppercase tracking-[0.2em] text-xs flex items-center justify-center gap-2">
                        Get Started Now <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 via-purple-500 to-emerald-500 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                </button>
            </div>
        </div>
        
        <footer class="absolute bottom-6 w-full text-center text-xs text-gray-600 uppercase tracking-widest left-0">
            &copy; {{ date('Y') }} SchoolButCool.
        </footer>
    </section>
</div>
@endsection

@section('scripts')
    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <!-- GSAP for smooth DOM animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <script>
        // --- Setup Scroll Container ---
        // CRITICAL FIX: Target the actual scrollable element inside the admin dashboard
        // In the admin layout, the scrollable div is the one with 'custom-scrollbar' class
        const scrollContainer = document.querySelector('.custom-scrollbar') || document.querySelector('main') || window;

        // --- Custom Cursor Logic ---
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');
        
        window.addEventListener('mousemove', (e) => {
            const posX = e.clientX;
            const posY = e.clientY;

            // Dot follows instantly
            if(cursorDot) {
                cursorDot.style.left = `${posX}px`;
                cursorDot.style.top = `${posY}px`;
            }

            // Outline follows with lag
            if(cursorOutline) {
                cursorOutline.animate({
                    left: `${posX}px`,
                    top: `${posY}px`
                }, { duration: 500, fill: "forwards" });
            }
        });

        // Hover effects for cursor
        document.querySelectorAll('[data-cursor]').forEach(el => {
            el.addEventListener('mouseenter', () => {
                const type = el.getAttribute('data-cursor');
                if (type === 'physics') document.body.classList.add('hover-physics');
                if (type === 'chem') document.body.classList.add('hover-chem');
            });
            el.addEventListener('mouseleave', () => {
                document.body.classList.remove('hover-physics', 'hover-chem');
            });
        });

        // --- Three.js Logic ---
        const initThreeJS = () => {
            const container = document.getElementById('canvas-container');
            if(!container) return;
            
            // Scene Setup
            const scene = new THREE.Scene();
            // Fog to blend particles into background
            scene.fog = new THREE.FogExp2(0x050505, 0.002);

            const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.z = 30;

            const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            container.appendChild(renderer.domElement);

            // Particles Setup
            const particlesGeometry = new THREE.BufferGeometry();
            const particlesCount = 2000; // Total particles

            const posArray = new Float32Array(particlesCount * 3);
            
            // We need to store target positions for morphing
            const state0 = [];
            const state1 = [];
            const state2 = [];

            // Helper for randomization
            const rand = (min, max) => Math.random() * (max - min) + min;

            for(let i = 0; i < particlesCount; i++) {
                // Initialize at State 0 (Random Sphere/Nebula)
                const phi = Math.acos(-1 + (2 * i) / particlesCount);
                const theta = Math.sqrt(particlesCount * Math.PI) * phi;
                const r = 40 + rand(-5, 5); // Radius

                const x = r * Math.cos(theta) * Math.sin(phi);
                const y = r * Math.sin(theta) * Math.sin(phi);
                const z = r * Math.cos(phi);

                posArray[i*3] = x;
                posArray[i*3+1] = y;
                posArray[i*3+2] = z;

                state0.push(x, y, z);

                // State 1: Physics (Sine Wave Tunnel) - Blue Theme
                const pX = (i / particlesCount) * 100 - 50; // Spread -50 to 50
                const pY = Math.sin(pX * 0.2) * 10 + rand(-2, 2);
                const pZ = Math.cos(pX * 0.2) * 10 + rand(-10, 10);
                
                // Add some orbital rings
                if(i % 20 === 0) {
                        const ringR = 15;
                        const ringAngle = (i / particlesCount) * Math.PI * 2 * 10;
                        state1.push(Math.cos(ringAngle)*ringR, Math.sin(ringAngle)*ringR, rand(-5,5));
                } else {
                    state1.push(pX, pY, pZ);
                }

                // State 2: Chemistry (Helix / Lattice) - Emerald Theme
                const t = (i / particlesCount) * Math.PI * 10;
                const hR = 8;
                const hX = Math.cos(t) * hR;
                const hZ = Math.sin(t) * hR;
                const hY = (i / particlesCount) * 60 - 30; // Height spread
                
                // Add noise for "electron cloud" feel
                if (i % 3 === 0) {
                        state2.push(hX + rand(-1,1), hY, hZ + rand(-1,1)); // Strand 1
                } else if (i % 3 === 1) {
                        state2.push(-hX + rand(-1,1), hY, -hZ + rand(-1,1)); // Strand 2 (opposite)
                } else {
                    // Random bonds connecting
                    state2.push(rand(-5, 5), hY, rand(-5,5));
                }
            }

            particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

            // Material
            const material = new THREE.PointsMaterial({
                size: 0.15,
                color: 0xffffff,
                transparent: true,
                opacity: 0.8,
                blending: THREE.AdditiveBlending
            });

            const particlesMesh = new THREE.Points(particlesGeometry, material);
            scene.add(particlesMesh);

            // Interaction Variables
            let mouseX = 0;
            let mouseY = 0;
            let targetX = 0;
            let targetY = 0;

            const windowHalfX = window.innerWidth / 2;
            const windowHalfY = window.innerHeight / 2;

            document.addEventListener('mousemove', (event) => {
                mouseX = (event.clientX - windowHalfX);
                mouseY = (event.clientY - windowHalfY);
            });

            // Scroll Logic for Morphing
            let scrollPercent = 0;
            
            const onScroll = () => {
                // Use scrollContainer instead of document.documentElement for height/scroll
                const docHeight = scrollContainer.scrollHeight - scrollContainer.clientHeight;
                // If scrollContainer is window, use window.scrollY, else use scrollTop
                const scrollTop = (scrollContainer === window) ? window.scrollY : scrollContainer.scrollTop;
                
                scrollPercent = docHeight > 0 ? scrollTop / docHeight : 0;
                
                // Update Progress Bar
                const pBar = document.getElementById('progressBar');
                if(pBar) pBar.style.height = `${scrollPercent * 100}%`;
                
                // Calculate colors based on section (Blue -> Emerald)
                if (scrollPercent < 0.2) {
                    material.color.setHex(0xffffff);
                } else if (scrollPercent >= 0.2 && scrollPercent < 0.6) {
                    material.color.lerp(new THREE.Color(0x3b82f6), 0.05); // Blue
                } else {
                    material.color.lerp(new THREE.Color(0x10b981), 0.05); // Emerald
                }
            };
            
            // Attach listener to the correct container
            scrollContainer.addEventListener('scroll', onScroll);

            // Animation Loop
            const clock = new THREE.Clock();

            const animate = () => {
                const elapsedTime = clock.getElapsedTime();

                targetX = mouseX * 0.001;
                targetY = mouseY * 0.001;

                // Gentle rotation
                particlesMesh.rotation.y += 0.001;
                particlesMesh.rotation.x += (targetY - particlesMesh.rotation.x) * 0.05;
                particlesMesh.rotation.y += (targetX - particlesMesh.rotation.y) * 0.05;

                // MORPHING LOGIC
                const positions = particlesGeometry.attributes.position.array;
                let targetState = state0;
                
                for(let i = 0; i < particlesCount; i++) {
                    const ix = i * 3;
                    const iy = i * 3 + 1;
                    const iz = i * 3 + 2;

                    let tx, ty, tz;

                    if (scrollPercent < 0.15) {
                        // Hero State
                        tx = state0[ix]; ty = state0[iy]; tz = state0[iz];
                        tx += Math.sin(elapsedTime + i) * 0.02;
                    } else if (scrollPercent >= 0.15 && scrollPercent < 0.55) {
                        // Physics State
                        tx = state1[ix]; ty = state1[iy]; tz = state1[iz];
                        ty += Math.sin(elapsedTime * 2 + (tx * 0.5)) * 0.1;
                    } else {
                        // Chemistry State
                        tx = state2[ix]; ty = state2[iy]; tz = state2[iz];
                    }

                    // Linear Interpolation (Lerp)
                    positions[ix] += (tx - positions[ix]) * 0.04;
                    positions[iy] += (ty - positions[iy]) * 0.04;
                    positions[iz] += (tz - positions[iz]) * 0.04;
                }

                particlesGeometry.attributes.position.needsUpdate = true;

                renderer.render(scene, camera);
                requestAnimationFrame(animate);
            };

            animate();

            // Reveal canvas
            container.style.opacity = 1;

            // Resize Handler
            window.addEventListener('resize', () => {
                camera.aspect = window.innerWidth / window.innerHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(window.innerWidth, window.innerHeight);
            });
        };

        // Initialize App
        document.addEventListener('DOMContentLoaded', () => {
            initThreeJS();

            // GSAP Reveal Animations - Attach to scrollContainer
            gsap.registerPlugin(ScrollTrigger);
            
            // CRITICAL: Tell ScrollTrigger to use the admin dashboard's scrollable div
            if (scrollContainer !== window) {
                ScrollTrigger.defaults({ scroller: scrollContainer });
            }
            
            // Hero Text Reveal
            gsap.from(".reveal-text", {
                y: 50,
                opacity: 0,
                duration: 1.5,
                stagger: 0.2,
                ease: "power3.out"
            });

            // Section Triggers
            gsap.from(".physics-trigger", {
                scrollTrigger: {
                    trigger: ".physics-trigger",
                    start: "top 90%", // Trigger slightly earlier to ensure visibility
                    toggleActions: "play none none reverse" // Ensure it plays
                },
                x: -100,
                opacity: 0,
                duration: 1,
                ease: "power2.out"
            });

            gsap.from(".chem-trigger", {
                scrollTrigger: {
                    trigger: ".chem-trigger",
                    start: "top 90%",
                    toggleActions: "play none none reverse"
                },
                x: 100,
                opacity: 0,
                duration: 1,
                ease: "power2.out"
            });
        });
    </script>
@endsection