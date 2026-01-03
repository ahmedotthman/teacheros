<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} | خريطة الكون</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Cairo', sans-serif; background-color: #0f172a; overflow-x: hidden; }

        /* --- Physics Universe Theme --- */
        .stars-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;
            background: radial-gradient(ellipse at bottom, #1B2735 0%, #090A0F 100%);
            overflow: hidden;
        }
        .star {
            position: absolute; width: 2px; height: 2px; background: white; border-radius: 50%;
            animation: twinkle var(--duration) linear infinite; opacity: 0;
        }
        @keyframes twinkle {
            0% { transform: translateY(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(-100vh); opacity: 0; }
        }

        /* Zig-Zag Logic */
        .path-container {
            display: flex; flex-direction: column; align-items: center;
            padding-top: 5rem; padding-bottom: 10rem; position: relative;
        }
        .node-wrapper {
            position: relative; margin-bottom: 80px; width: 100%; display: flex; justify-content: center; z-index: 10;
        }
        /* Desktop ZigZag */
        @media (min-width: 768px) {
            .node-wrapper:nth-child(odd) { transform: translateX(-80px); }
            .node-wrapper:nth-child(even) { transform: translateX(80px); }
        }

        /* Planet Styles */
        .planet {
            width: 90px; height: 90px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            position: relative; cursor: pointer;
            background: #1e293b; border: 4px solid #334155;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .planet:hover { transform: scale(1.1); }
        .planet i { font-size: 2rem; color: white; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5)); }

        /* Active State */
        .planet.status-active {
            background: radial-gradient(circle at 30% 30%, #38bdf8, #0ea5e9);
            border-color: #bae6fd;
            box-shadow: 0 0 40px rgba(14, 165, 233, 0.6);
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1.15); }
            50% { transform: translateY(-10px) scale(1.15); }
        }

        /* Completed State */
        .planet.status-completed {
            background: radial-gradient(circle at 30% 30%, #fbbf24, #d97706);
            border-color: #fde68a;
            box-shadow: 0 0 20px rgba(217, 119, 6, 0.4);
        }

        /* Locked State */
        .planet.status-locked {
            filter: grayscale(1) brightness(0.7);
            cursor: not-allowed;
            opacity: 0.8;
        }

        /* Exam Special Style */
        .planet.type-exam {
            width: 110px; height: 110px; border-radius: 35%; /* Squircle */
        }
        .planet.type-exam.status-active {
            background: radial-gradient(circle at 30% 30%, #c084fc, #9333ea);
            box-shadow: 0 0 50px rgba(147, 51, 234, 0.6);
            border-color: #e9d5ff;
        }

        /* Connector Lines */
        .svg-layer {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0;
        }
        .connector-path {
            fill: none; stroke: #334155; stroke-width: 8; stroke-linecap: round; stroke-dasharray: 15 10;
        }
        .connector-path.lit {
            stroke: #38bdf8; stroke-dasharray: none;
            filter: drop-shadow(0 0 5px #0ea5e9);
            animation: drawLine 1s ease-out forwards;
        }
        @keyframes drawLine { from { stroke-dashoffset: 1000; stroke-dasharray: 1000; } to { stroke-dashoffset: 0; } }

        /* Tooltip */
        .planet-tooltip {
            position: absolute; bottom: -40px; left: 50%; transform: translateX(-50%) translateY(10px);
            background: white; color: #0f172a; padding: 6px 16px; border-radius: 20px;
            font-weight: 700; font-size: 0.9rem; white-space: nowrap; opacity: 0;
            transition: 0.3s; pointer-events: none; box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .planet:hover .planet-tooltip { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body class="text-right">

    <!-- Background Stars -->
    <div class="stars-container" id="starsBg"></div>

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-slate-900/80 backdrop-blur-md border-b border-slate-700/50 px-6 py-4 flex justify-between items-center shadow-2xl">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.dashboard') }}" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600 flex items-center justify-center text-slate-300 transition-all group">
                <i class="fa-solid fa-arrow-right group-hover:-translate-x-1 transition-transform"></i>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white leading-none">{{ $course->title }}</h1>
                <p class="text-xs text-cyan-400 font-bold mt-1 tracking-wider">الخريطة الكونية</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="hidden md:flex items-center gap-2 bg-slate-800 px-4 py-1.5 rounded-full border border-slate-600 shadow-inner">
                <i class="fa-solid fa-star text-yellow-400 text-sm animate-pulse"></i>
                <span class="text-sm font-bold text-yellow-100">المستوى {{ rand(1, 5) }}</span>
            </div>
        </div>
    </header>

    <!-- Main Map Area -->
    <main class="relative min-h-screen">
        
        <div class="path-container" id="pathContainer">
            <!-- SVG Layer -->
            <svg class="svg-layer" id="svgLayer"></svg>

            <!-- Nodes Loop -->
            @foreach($nodes as $index => $node)
                <div class="node-wrapper" id="node-{{ $index }}">
                    
                    <div onclick="handleClick('{{ $node->url }}', '{{ $node->status }}')" 
                         class="planet status-{{ $node->status }} type-{{ strtolower(class_basename($node->nodeable_type)) }}">
                        
                        <!-- Icon Logic -->
                        @if($node->nodeable_type === 'App\Models\Exam')
                            <i class="fa-solid fa-trophy"></i>
                        @else
                            @if($node->status === 'completed')
                                <i class="fa-solid fa-check text-2xl"></i>
                            @elseif($node->status === 'locked')
                                <i class="fa-solid fa-lock text-xl text-slate-500"></i>
                            @else
                                <i class="fa-solid fa-play ml-1"></i>
                            @endif
                        @endif

                        <!-- Active Ripples -->
                        @if($node->status === 'active')
                            <div class="absolute inset-0 rounded-full border-2 border-white/50 animate-ping"></div>
                            <div class="absolute -inset-4 rounded-full border border-cyan-500/30 animate-pulse"></div>
                        @endif

                        <!-- Tooltip -->
                        <div class="planet-tooltip">
                            {{ $node->nodeable->title }}
                        </div>
                    </div>

                    <!-- Progress Indicator for Active Node -->
                    @if($node->status === 'active')
                        <div class="absolute -right-24 top-1/2 -translate-y-1/2 hidden md:block">
                            <div class="bg-cyan-500 text-white text-xs font-bold px-3 py-1 rounded-l-lg shadow-lg relative animate-bounce">
                                أنت هنا!
                                <div class="absolute top-1/2 -right-1 w-2 h-2 bg-cyan-500 rotate-45 -translate-y-1/2"></div>
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach

            <!-- Finish Flag -->
            <div class="mt-10 opacity-50 flex flex-col items-center gap-2">
                <i class="fa-solid fa-flag-checkered text-6xl text-slate-600"></i>
                <span class="text-slate-600 font-bold tracking-widest text-sm">FINISH</span>
            </div>

        </div>
    </main>

    <script>
        // --- Star Generation ---
        const starsContainer = document.getElementById('starsBg');
        for (let i = 0; i < 50; i++) {
            const star = document.createElement('div');
            star.classList.add('star');
            star.style.left = `${Math.random() * 100}%`;
            star.style.top = `${Math.random() * 100}%`;
            star.style.setProperty('--duration', `${Math.random() * 3 + 2}s`);
            starsContainer.appendChild(star);
        }

        // --- Click Handler ---
        function handleClick(url, status) {
            if (status === 'locked') {
                // Shake effect
                const activeEl = document.activeElement; // Or find clicked element
                // Simple vibration/sound logic here
                return;
            }
            window.location.href = url;
        }

        // --- Connector Drawing Logic ---
        function drawConnectors() {
            const svg = document.getElementById('svgLayer');
            const nodes = document.querySelectorAll('.node-wrapper');
            const container = document.getElementById('pathContainer');
            const containerRect = container.getBoundingClientRect();
            
            let svgContent = '';

            for (let i = 0; i < nodes.length - 1; i++) {
                const currentWrap = nodes[i];
                const nextWrap = nodes[i+1];
                const currentPlanet = currentWrap.querySelector('.planet');
                const nextPlanet = nextWrap.querySelector('.planet');

                const rect1 = currentPlanet.getBoundingClientRect();
                const rect2 = nextPlanet.getBoundingClientRect();

                // Calculate center points relative to the SVG container
                // We use offsetLeft/Top logic relative to container for consistency across scrolls
                const x1 = (rect1.left + rect1.width/2) - containerRect.left;
                const y1 = (rect1.top + rect1.height/2) - containerRect.top;
                const x2 = (rect2.left + rect2.width/2) - containerRect.left;
                const y2 = (rect2.top + rect2.height/2) - containerRect.top;

                // Control Point for Bezier Curve
                const cpY = (y1 + y2) / 2;
                // If zig-zagging, pull the control point slightly outward
                const cpX = (x1 + x2) / 2;

                const d = `M ${x1} ${y1} C ${x1} ${cpY}, ${x2} ${cpY}, ${x2} ${y2}`;

                // Check if this specific connection should be "lit"
                // It is lit if the STARTING node is completed
                const isLit = currentPlanet.classList.contains('status-completed');
                const strokeClass = isLit ? 'lit' : '';

                svgContent += `<path d="${d}" class="connector-path ${strokeClass}" />`;
            }

            svg.innerHTML = svgContent;
        }

        // Initialize
        window.addEventListener('load', () => {
            setTimeout(drawConnectors, 100); // Slight delay to ensure layout is settled
        });
        window.addEventListener('resize', drawConnectors);

    </script>
</body>
</html>