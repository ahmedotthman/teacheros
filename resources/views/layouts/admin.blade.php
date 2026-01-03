<!DOCTYPE html>
<html x-data="appData" :lang="locale" :dir="dir">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SchoolButCool</title>
    
    <!-- === FAVICON === -->
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='grad' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%233b82f6;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%2310b981;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='%230f172a'/%3E%3Cpath d='M32 10 L 45 30 L 32 25 L 19 30 Z M 32 25 V 50' stroke='url(%23grad)' stroke-width='4' fill='none'/%3E%3C/svg%3E" type="image/svg+xml">

    <!-- CDNs -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" defer></script>
    
    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/babel-standalone@6/babel.min.js"></script>
    
    <!-- Lottie Player -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap');
        
        /* === GLOBAL SETTINGS === */
        [x-cloak] { display: none !important; }
        html, body {
            font-family: 'Cairo', sans-serif;
            background-color: #0f172a;
            color: #cbd5e1;
            overflow: hidden; /* Desktop default */
            height: 100%;
        }
        
        /* Allow body scroll on mobile if content overflows, but main handles it */
        @media (max-width: 768px) {
            html, body {
                overflow: hidden;
            }
        }

        /* LTR Overrides */
        html[dir="ltr"] body {
            font-family: 'Segoe UI', 'Cairo', sans-serif; 
        }

        /* === TRANSITIONS === */
        .sidebar-transition {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: width;
        }

        /* === DESKTOP SIDEBAR === */
        .hud-sidebar {
            background: rgba(15, 23, 42, 0.95);
            border-left: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: -10px 0 40px rgba(0, 0, 0, 0.5);
            overflow: visible; 
            z-index: 100;
            /* GPU Acceleration for blur */
            transform: translateZ(0); 
            -webkit-backdrop-filter: blur(12px); /* Safari fix */
        }
        
        html[dir="ltr"] .hud-sidebar {
            border-left: none;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 10px 0 40px rgba(0, 0, 0, 0.5);
        }

        .nav-item {
            position: relative;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.2s, box-shadow 0.2s;
            color: #94a3b8;
            border-radius: 14px;
            margin-bottom: 12px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            cursor: pointer;
            will-change: transform; /* Optimize hover movement */
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #f1f5f9;
            transform: translateX(-4px);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.05);
        }
        
        html[dir="ltr"] .nav-item:hover {
            transform: translateX(4px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15), inset 0 0 10px rgba(16, 185, 129, 0.05);
        }
        
        lottie-player {
            transform: scale(1.4); 
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            will-change: transform;
        }

        .sidebar-compact .nav-item lottie-player {
            transform: scale(1.1); 
        }
        
        .sidebar-compact .nav-item i {
            font-size: 1.1rem !important; 
        }

        .nav-item-battle {
            background: linear-gradient(135deg, #450a0a, #7f1d1d);
            border: 1px solid #ef4444;
            color: #fca5a5 !important;
            margin-top: 10px;
            animation: border-pulse 2s infinite;
            will-change: box-shadow, border-color;
        }
        
        .nav-item-battle:hover {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            color: white !important;
            box-shadow: 0 0 25px rgba(239, 68, 68, 0.6);
            transform: scale(1.05) translateX(-4px);
        }

        @keyframes border-pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); border-color: #ef4444; }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); border-color: #f87171; }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); border-color: #ef4444; }
        }

        .hud-tooltip {
            position: absolute;
            right: calc(100% + 12px);
            left: auto;
            top: 50%;
            transform: translateY(-50%) translateX(10px);
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            white-space: nowrap;
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            z-index: 1000;
            will-change: transform, opacity;
        }
        
        .hud-tooltip::after {
            content: ''; position: absolute; top: 50%; right: -6px; transform: translateY(-50%);
            border-width: 6px; border-style: solid;
            border-color: transparent transparent transparent rgba(15, 23, 42, 0.95);
        }

        html[dir="ltr"] .hud-tooltip {
            right: auto;
            left: calc(100% + 12px);
            transform: translateY(-50%) translateX(-10px);
        }
        
        html[dir="ltr"] .hud-tooltip::after {
            right: auto; left: -6px;
            border-color: transparent rgba(15, 23, 42, 0.95) transparent transparent;
        }

        /* Desktop Only Tooltip Logic */
        @media (min-width: 768px) {
            .nav-item:hover .hud-tooltip, 
            .logo-container:hover .hud-tooltip {
                opacity: 1;
                visibility: visible;
                transform: translateY(-50%) translateX(0);
            }
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }

        .font-tech { font-family: 'Orbitron', sans-serif; letter-spacing: 1px; }
        
        .morphing-header {
            background: transparent;
            background-image: linear-gradient(to bottom, rgba(15, 23, 42, 0.8) 0%, rgba(15, 23, 42, 0) 100%);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transform: translateZ(0); /* Optimize */
        }

        /* === NEW: THE ROCKET-BOOK LOGO === */
        .sbc-logo-container {
            width: 42px; /* Reduced from 60px */
            height: 68px; /* Reduced from 90px */
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateZ(0); /* Isolate layer */
        }

        /* The Main Ship Group (Bobbing Animation) */
        .sbc-ship-group {
            transform-origin: center;
            animation: sbc-launch 3s ease-in-out infinite;
            will-change: transform; /* High priority optimization */
        }

        /* 1. The Book Body (Fuselage) */
        .sbc-fuselage {
            fill: rgba(15, 23, 42, 0.95);
            stroke: #3b82f6; /* Blue-500 */
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            filter: drop-shadow(0 0 3px rgba(59, 130, 246, 0.5));
        }

        /* 2. The Wings (Open Pages) */
        .sbc-wings {
            fill: none;
            stroke: #60a5fa; /* Blue-400 */
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* 3. The Energy Core (Window) */
        .sbc-core {
            fill: #10b981; /* Emerald-500 */
            filter: drop-shadow(0 0 5px #10b981);
            animation: sbc-core-pulse 2s infinite;
            will-change: opacity;
        }

        /* 4. The Engine Flame (Emerald Plasma) */
        .sbc-flame {
            fill: #34d399; /* Emerald-400 */
            filter: drop-shadow(0 0 8px #10b981);
            transform-origin: 50% 75%; /* Pivot at nozzle */
            animation: sbc-burn 0.1s infinite alternate;
            will-change: transform;
        }

        /* 5. Speed Lines (Background Stars) */
        .sbc-speed-line {
            stroke: rgba(255, 255, 255, 0.2);
            stroke-width: 1.5;
            stroke-linecap: round;
            animation: sbc-warp-speed 1s linear infinite;
            will-change: transform, opacity; /* Critical for smooth looping */
        }
        .sbc-speed-line:nth-child(2) { animation-delay: 0.3s; animation-duration: 1.5s; stroke: rgba(16, 185, 129, 0.3); }
        .sbc-speed-line:nth-child(3) { animation-delay: 0.6s; animation-duration: 0.8s; stroke: rgba(59, 130, 246, 0.3); }

        /* 6. Text Elements (Stacked) */
        .sbc-logo-text {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 14px;
            text-anchor: middle;
            fill: rgba(255, 255, 255, 0); /* Start transparent fill */
            stroke: #ffffff;
            stroke-width: 0.5;
            stroke-dasharray: 60;
            stroke-dashoffset: 60;
            letter-spacing: 2px;
            will-change: stroke-dashoffset, fill;
        }
        
        .text-school { stroke: #3b82f6; animation: sbc-text-write 3s ease-out forwards 0.5s; }
        .text-but { stroke: #94a3b8; font-size: 10px; animation: sbc-text-write 3s ease-out forwards 1s; }
        .text-cool { stroke: #10b981; animation: sbc-text-write 3s ease-out forwards 1.5s; }

        /* Hover Interaction: Turbo Boost */
        .logo-container:hover .sbc-ship-group {
            animation: sbc-turbo-shake 0.2s infinite; /* Shaking from power */
        }
        
        .logo-container:hover .sbc-flame {
            fill: #fbbf24; /* Amber flame on boost */
            filter: drop-shadow(0 0 12px #f59e0b);
            animation: sbc-burn-boost 0.1s infinite alternate;
            transform: scale(1.5);
        }

        .logo-container:hover .sbc-fuselage {
            stroke: #ffffff; /* White hot */
            filter: drop-shadow(0 0 8px #3b82f6);
        }

        /* --- ANIMATIONS --- */
        
        @keyframes sbc-launch {
            /* Added scale(0.85) to make the rocket slightly smaller relative to container */
            0%, 100% { transform: translateY(0) scale(0.85); }
            50% { transform: translateY(-3px) scale(0.85); }
        }

        @keyframes sbc-burn {
            0% { transform: scaleY(1); opacity: 0.8; }
            100% { transform: scaleY(1.3); opacity: 1; }
        }
        
        @keyframes sbc-burn-boost {
            0% { transform: scale(1.2) translateY(2px); }
            100% { transform: scale(1.5) translateY(2px); }
        }

        @keyframes sbc-core-pulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; filter: drop-shadow(0 0 8px #34d399); }
        }

        @keyframes sbc-warp-speed {
            0% { transform: translateY(-50px); opacity: 0; }
            20% { opacity: 1; }
            100% { transform: translateY(50px); opacity: 0; }
        }
        
        @keyframes sbc-turbo-shake {
            0% { transform: translate(0, -4px) rotate(0deg) scale(0.85); }
            25% { transform: translate(-1px, -4px) rotate(-1deg) scale(0.85); }
            75% { transform: translate(1px, -4px) rotate(1deg) scale(0.85); }
            100% { transform: translate(0, -4px) rotate(0deg) scale(0.85); }
        }
        
        @keyframes sbc-text-write {
            to { stroke-dashoffset: 0; fill: rgba(255, 255, 255, 1); }
        }
        
        /* === MOBILE APP BOTTOM BAR STYLES === */
        .mobile-bottom-nav {
            box-shadow: 0 -4px 20px rgba(0,0,0,0.4);
            padding-bottom: env(safe-area-inset-bottom, 20px);
            transform: translateZ(0);
        }
        
        .b-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 65px;
            height: 100%;
            position: relative;
            color: #64748b;
            transition: color 0.3s ease;
        }
        
        .b-nav-item.active {
            color: #34d399;
        }
        
        .b-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            width: 40%;
            height: 3px;
            background: #34d399;
            border-radius: 0 0 4px 4px;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.6);
        }
        
        .b-nav-item i {
            font-size: 1.25rem;
            margin-bottom: 4px;
            transition: transform 0.2s ease;
        }
        
        .b-nav-item.active i {
            transform: translateY(-2px);
        }
        
        .b-nav-item span {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        /* Hide scrollbar for mobile nav */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    </style>
    @yield('styles')
    
    <!-- Alpine Data Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('appData', () => ({
                isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
                authModalOpen: {{ $errors->any() ? 'true' : 'false' }},
                stageModal: false, 
                siteLoading: true, 
                authLoading: false,
                firebaseUser: null,
                userMenuOpen: false,
                isCompact: false,
                locale: localStorage.getItem('app_locale') || 'ar',
                
                get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

                translations: {
                    ar: {
                        academy: 'الأكاديمية',
                        teachers: 'المدرسين',
                        dashboard: 'الرئيسية',
                        lab: 'المعمل',
                        sparks: 'سبارك',
                        course_map: 'خريطة الكورس',
                        wallet: 'المحفظة',
                        leaderboard: 'التصنيف',
                        battle_arena: 'المعركة',
                        pvp_arena: 'PvP Arena',
                        home: 'الرئيسية',
                        my_courses: 'دوراتي',
                        exams: 'الامتحانات',
                        coupons: 'الكوبونات',
                        my_students: 'طلابي',
                        settings: 'الإعدادات',
                        curriculums: 'المناهج',
                        tests: 'الاختبارات',
                        students: 'الطلاب',
                        instructors: 'المدرسين',
                        admin: 'الإدارة',
                        teacher: 'المعلم',
                        student: 'الطالب',
                        login_register: 'تسجيل الدخول / إنشاء حساب',
                        logout: 'تسجيل الخروج',
                        login: 'تسجيل دخول',
                        register: 'إنشاء حساب',
                        continue_google: 'المتابعة باستخدام Google',
                        register_google: 'التسجيل باستخدام Google',
                        or_email: 'أو عبر البريد',
                        email: 'البريد الإلكتروني',
                        password: 'كلمة المرور',
                        forgot_pass: 'نسيت كلمة المرور؟',
                        enter: 'دخول',
                        full_name: 'الاسم الكامل',
                        confirm: 'تأكيد',
                        create_account: 'إنشاء حساب جديد',
                        expand: 'توسيع',
                        collapse: 'تصغير',
                        switch_lang: 'English',
                        stage: 'المرحلة الدراسية',
                        select_stage: 'اختر مرحلتك',
                        save: 'حفظ',
                        cancel: 'إلغاء',
                        transaction_requests: 'طلبات الشحن', 
                        install_app: 'تحميل التطبيق Android' 
                    },
                    en: {
                        academy: 'Academy',
                        teachers: 'Teachers',
                        dashboard: 'Home',
                        lab: 'Lab',
                        sparks: 'Sparks',
                        course_map: 'Course Map',
                        wallet: 'Wallet',
                        leaderboard: 'Rank',
                        battle_arena: 'Battle',
                        pvp_arena: 'PvP Arena',
                        home: 'Home',
                        my_courses: 'My Courses',
                        exams: 'Exams',
                        coupons: 'Coupons',
                        my_students: 'My Students',
                        settings: 'Settings',
                        curriculums: 'Curriculums',
                        tests: 'Tests',
                        students: 'Students',
                        instructors: 'Instructors',
                        admin: 'Administration',
                        teacher: 'Teacher',
                        student: 'Student',
                        login_register: 'Login / Register',
                        logout: 'Logout',
                        login: 'Login',
                        register: 'Register',
                        continue_google: 'Continue with Google',
                        register_google: 'Register with Google',
                        or_email: 'Or via Email',
                        email: 'Email',
                        password: 'Password',
                        forgot_pass: 'Forgot Password?',
                        enter: 'Login',
                        full_name: 'Full Name',
                        confirm: 'Confirm',
                        create_account: 'Create New Account',
                        expand: 'Expand',
                        collapse: 'Collapse',
                        switch_lang: 'عربي',
                        stage: 'Educational Stage',
                        select_stage: 'Select Stage',
                        save: 'Save',
                        cancel: 'Cancel',
                        transaction_requests: 'Transaction Requests', 
                        install_app: 'Download Android App' 
                    }
                },

                toggleSidebar() {
                    this.isCompact = !this.isCompact;
                    setTimeout(() => window.dispatchEvent(new Event('resize')), 300);
                },
                
                t(key) {
                    return this.translations[this.locale][key] || key;
                },

                toggleLanguage() {
                    this.locale = this.locale === 'ar' ? 'en' : 'ar';
                    localStorage.setItem('app_locale', this.locale);
                    this.updateDirection();
                },

                updateDirection() {
                    document.documentElement.dir = this.locale === 'ar' ? 'rtl' : 'ltr';
                    document.documentElement.lang = this.locale;
                },

                get userAvatar() {
                    const authAvatar = '{{ Auth::check() ? (Auth::user()->avatar ?? "") : "" }}';
                    if (this.isLoggedIn && authAvatar) {
                        return authAvatar.startsWith('http') ? authAvatar : '{{ asset("") }}' + authAvatar;
                    }
                    if (this.firebaseUser?.photoURL) return this.firebaseUser.photoURL;
                    return `https://ui-avatars.com/api/?name=${this.userName}&background=0f172a&color=34d399&bold=true`;
                },

                get userName() {
                    if (this.isLoggedIn) return '{{ Auth::check() ? (Auth::user()->name ?? "Student") : "Student" }}';
                    if (this.firebaseUser?.displayName) return this.firebaseUser.displayName;
                    return 'Student';
                },

                init() {
                    this.updateDirection();
                    
                    // --- SPLASH SCREEN LOGIC ---
                    const hideSplash = () => this.siteLoading = false;
                    
                    if (document.readyState === 'complete') {
                        hideSplash();
                    } else {
                        window.addEventListener('load', hideSplash);
                    }
                    
                    // Fallback to ensure it closes eventually
                    setTimeout(hideSplash, 5000);

                    window.addEventListener('open-auth-modal', () => { 
                        this.authModalOpen = true; 
                        if (!window.firebaseAuthReady) {
                            console.warn('Firebase not fully loaded yet.');
                        }
                    });
                    this.initLottie();
                },

                openAuthModal() {
                    this.authModalOpen = true;
                },

                checkAuth(e) {
                    if (!this.isLoggedIn) {
                        e.preventDefault();
                        this.openAuthModal();
                    }
                },

                triggerGoogleLogin() {
                    this.authLoading = true;
                    if (!window.loginWithGoogle) {
                        alert('نظام تسجيل الدخول غير جاهز بعد. يرجى الانتظار لحظة.');
                        this.authLoading = false;
                        return;
                    }
                    window.loginWithGoogle()
                        .then(success => {
                            if(success) window.location.reload();
                            else this.authLoading = false;
                        })
                        .catch(() => this.authLoading = false);
                },

                handleLogout() { },

                initLottie() {
                    // Optimized Sidebar Lottie logic
                    const items = document.querySelectorAll('.nav-item, .b-nav-item');
                    items.forEach(item => {
                        const player = item.querySelector('lottie-player');
                        if (player) {
                            // Ensure stopping initially to save resources
                            player.addEventListener('ready', () => { 
                                if (player.id === 'leaderboard-lottie') {
                                    player.seek('99%');
                                }
                                player.stop(); 
                            });

                            item.addEventListener('mouseenter', () => { 
                                player.stop(); 
                                player.play(); 
                            });
                            
                            item.addEventListener('mouseleave', () => { 
                                if (player.id === 'leaderboard-lottie') {
                                    player.seek('99%');
                                }
                                player.stop(); 
                            });
                        }
                    });
                }
            }));
        });
    </script>
</head>

<body class="flex h-screen w-screen selection:bg-emerald-500 selection:text-white overflow-hidden md:overflow-hidden"
      :class="locale === 'ar' ? 'text-right' : 'text-left'"
      x-data="appData">

    <!-- === FULL SCREEN LOADING SPLASH (OPTIMIZED) === -->
    <template x-if="siteLoading">
        <div x-transition:leave="transition opacity duration-700 ease-in-out"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[9999] bg-[#0f172a] flex items-center justify-center"
             style="background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 30px 30px;">
             
             <!-- Large Central Logo -->
             <div class="sbc-logo-container" style="width: 140px; height: 210px; transform: scale(1.5);">
                <svg viewBox="0 0 100 130" class="w-full h-full overflow-visible">
                    <line x1="20" y1="0" x2="20" y2="20" class="sbc-speed-line" />
                    <line x1="80" y1="30" x2="80" y2="50" class="sbc-speed-line" />
                    <line x1="10" y1="60" x2="10" y2="80" class="sbc-speed-line" />
                    <g class="sbc-ship-group">
                        <path class="sbc-flame" d="M 45 65 L 50 85 L 55 65 Q 50 70 45 65 Z" />
                        <path class="sbc-wings" d="M 50 15 L 20 45 L 50 35 L 80 45 L 50 15" />
                        <path class="sbc-fuselage" d="M 40 5 Q 50 -5 60 5 V 60 Q 50 70 40 60 Z" />
                        <circle cx="50" cy="30" r="5" class="sbc-core" />
                    </g>
                    <text x="50" y="95" class="sbc-logo-text text-school">SCHOOL</text>
                    <text x="50" y="110" class="sbc-logo-text text-but">BUT</text>
                    <text x="50" y="125" class="sbc-logo-text text-cool">COOL</text>
                </svg>
             </div>
        </div>
    </template>

    <!-- DESKTOP SIDEBAR (Hidden on Mobile) -->
    <aside :class="isCompact ? 'w-14 sidebar-compact' : 'w-20'" 
           class="hud-sidebar hidden md:flex flex-col items-center py-6 z-50 shrink-0 relative sidebar-transition h-full">
        
        @php
            $logoRoute = '/';
            if(Auth::check()) {
                switch(Auth::user()->role) {
                    case 'admin': $logoRoute = route('admin.dashboard'); break;
                    case 'teacher': $logoRoute = route('teacher.dashboard'); break;
                    default: $logoRoute = route('student.dashboard'); break;
                }
            }
        @endphp

        <a href="{{ $logoRoute }}" class="mb-10 relative group cursor-pointer logo-container">
            <!-- NEW SBC ROCKET LOGO -->
            <div class="sbc-logo-container transition-transform duration-300" :class="isCompact ? 'scale-75' : 'scale-110'">
                <svg viewBox="0 0 100 130" class="w-full h-full overflow-visible">
                    
                    <!-- Warp Speed Stars (Background) -->
                    <line x1="20" y1="0" x2="20" y2="20" class="sbc-speed-line" />
                    <line x1="80" y1="30" x2="80" y2="50" class="sbc-speed-line" />
                    <line x1="10" y1="60" x2="10" y2="80" class="sbc-speed-line" />
                    
                    <!-- The Rocket Ship Group (Flying Above) -->
                    <g class="sbc-ship-group">
                        <!-- Flame Jet -->
                        <path class="sbc-flame" d="M 45 65 L 50 85 L 55 65 Q 50 70 45 65 Z" />
                        
                        <!-- Wings (Pages) -->
                        <path class="sbc-wings" d="M 50 15 L 20 45 L 50 35 L 80 45 L 50 15" />
                        
                        <!-- Fuselage (Spine) -->
                        <path class="sbc-fuselage" d="M 40 5 Q 50 -5 60 5 V 60 Q 50 70 40 60 Z" />
                        
                        <!-- Energy Core (Window) -->
                        <circle cx="50" cy="30" r="5" class="sbc-core" />
                    </g>

                    <!-- STACKED TEXT -->
                    <text x="50" y="95" class="sbc-logo-text text-school">SCHOOL</text>
                    <text x="50" y="110" class="sbc-logo-text text-but">BUT</text>
                    <text x="50" y="125" class="sbc-logo-text text-cool">COOL</text>
                </svg>
            </div>
            
            <div class="hud-tooltip font-tech tracking-widest text-emerald-400">SchoolButCool</div>
        </a>
        
        <nav class="flex-1 w-full px-2 flex flex-col gap-3">
            
            @if(!Auth::check() || Auth::user()->role === 'student')
                
                <a href="{{ route('student.teachers.index') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.teachers.*') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/learning.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('teachers')">المعلمون</div>
                </a>
                
                <a href="{{ route('student.dashboard') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/dashboard.json') }}" background="transparent" speed="1" style="width: 28px; height: 28px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('dashboard')">لوحة التحكم</div>
                </a>
                
                <a href="{{ route('student.phet') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.phet') ? 'active' : '' }}">
                   <i class="fa-solid fa-flask text-xl group-hover:text-emerald-400 transition-colors"></i>
                   <div class="hud-tooltip" x-text="t('lab')">المعمل</div>
                </a>
                
                <a href="{{ route('student.sparks') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.sparks') ? 'active' : '' }}">
                   <i class="fa-solid fa-bolt text-xl text-yellow-400 group-hover:text-yellow-300 transition-colors animate-pulse"></i>
                   <div class="hud-tooltip text-yellow-400 font-tech" x-text="t('sparks')">سبارك</div>
                </a>

                <a href="{{ route('student.wallet') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.wallet') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/wallet.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('wallet')">المحفظة</div>
                </a>

                <a href="{{ route('student.leaderboard') }}" 
                   @click="checkAuth($event)"
                   class="nav-item group {{ request()->routeIs('student.leaderboard') ? 'active' : '' }}">
                    <lottie-player id="leaderboard-lottie" src="{{ asset('lottie/leaderboard.json') }}" background="transparent" speed="1" style="width: 32px; height: 32px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('leaderboard')">لوحة الشرف</div>
                </a>

                <div class="mt-4 border-t border-slate-700/50 pt-2 w-full"></div>
                
                <a href="{{ route('student.battle.lobby') }}" 
                   @click="checkAuth($event)"
                   class="nav-item nav-item-battle group {{ request()->routeIs('student.battle.*') ? 'active' : '' }}">
                    <div class="absolute -top-2 -right-2 bg-yellow-500 text-black text-[9px] font-black px-1.5 py-0.5 rounded-md shadow-lg z-20 animate-bounce">VS</div>
                    <lottie-player src="{{ asset('lottie/battle.json') }}" background="transparent" speed="1" style="width: 38px; height: 38px;" loop autoplay></lottie-player>
                    <div class="hud-tooltip !bg-red-900 !border-red-500 !text-white">
                        <span class="text-red-300 block text-[9px] uppercase tracking-wider font-tech" x-text="t('pvp_arena')">PvP Arena</span>
                        <span x-text="t('battle_arena')">ساحة المعركة</span>
                    </div>
                </a>

            @elseif(Auth::user()->role === 'teacher')
                
               <a href="{{ route('teacher.dashboard') }}" class="nav-item group {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('home')">الرئيسية</div>
                </a>

                <a href="{{ route('teacher.courses') }}" class="nav-item group {{ request()->routeIs('teacher.courses') ? 'active' : '' }}">
                    <i class="fa-solid fa-book-open text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('my_courses')">دوراتي</div>
                </a>

                <a href="{{ route('teacher.exams.index') }}" class="nav-item group {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-pen text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('exams')">الامتحانات</div>
                </a>
                
                <a href="{{ route('teacher.coupons.index') }}" class="nav-item group {{ request()->routeIs('teacher.coupons.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ticket text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('coupons')">الكوبونات</div>
                </a>

                <a href="{{ route('teacher.students') }}" class="nav-item group {{ request()->routeIs('teacher.students') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-viewfinder text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('my_students')">طلابي</div>
                </a>

                <a href="{{ route('teacher.transactions') }}" class="nav-item group {{ request()->routeIs('teacher.transactions') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-transfer text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('transaction_requests')">طلبات الشحن</div>
                </a>
                
                <a href="{{ route('teacher.profile') }}" class="nav-item group {{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear text-2xl group-hover:text-emerald-400 transition-colors"></i>
                    <div class="hud-tooltip" x-text="t('settings')">الإعدادات</div>
                </a>

            @elseif(Auth::user()->role === 'admin')
                
                <a href="{{ route('admin.dashboard') }}" class="nav-item group {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/dashboard.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('dashboard')">لوحة القيادة</div>
                </a>
                <a href="{{ route('admin.courses.index') }}" class="nav-item group {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/courses.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('curriculums')">المناهج</div>
                </a>
                <a href="{{ route('admin.exams.index') }}" class="nav-item group {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/exams.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('tests')">الاختبارات</div>
                </a>
                <a href="{{ route('admin.students.index') }}" class="nav-item group {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/students.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('students')">الطلاب</div>
                </a>
                <a href="{{ route('admin.teachers.index') }}" class="nav-item group {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                    <lottie-player src="{{ asset('lottie/learning.json') }}" background="transparent" speed="1" style="width: 30px; height: 30px;"></lottie-player>
                    <div class="hud-tooltip" x-text="t('instructors')">المدرسين</div>
                </a>
            @endif

        </nav>
        
        <button @click="toggleLanguage()" 
                class="mb-2 w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-all z-10 border border-slate-700"
                :title="t('switch_lang')">
            <span class="text-[10px] font-bold uppercase" x-text="locale === 'ar' ? 'EN' : 'AR'"></span>
        </button>

        <button @click="toggleSidebar()" 
                class="mt-auto mb-2 w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-emerald-400 hover:bg-slate-800 transition-all z-10"
                :title="isCompact ? t('expand') : t('collapse')">
            <i class="fa-solid transition-transform duration-300" 
               :class="isCompact ? (locale === 'ar' ? 'fa-chevron-left' : 'fa-chevron-right') : (locale === 'ar' ? 'fa-chevron-right' : 'fa-chevron-left')">
            </i>
        </button>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 flex flex-col h-full relative overflow-hidden bg-[#0f172a]">
        <header class="h-16 morphing-header flex items-center justify-between px-4 md:px-8 z-[80] shrink-0">
            <div class="flex items-center gap-3">
                
                <!-- MOBILE LOGO (Flipped from sidebar) -->
                <div class="md:hidden w-10 h-10 relative">
                     <div class="sbc-logo-container scale-90">
                        <svg viewBox="0 0 100 130" class="w-full h-full overflow-visible">
                            <!-- Warp Speed Stars (Mobile) -->
                            <line x1="20" y1="0" x2="20" y2="20" class="sbc-speed-line" />
                            <line x1="80" y1="30" x2="80" y2="50" class="sbc-speed-line" />
                            
                            <g class="sbc-ship-group">
                                <path class="sbc-flame" d="M 45 65 L 50 85 L 55 65 Q 50 70 45 65 Z" />
                                <path class="sbc-wings" d="M 50 15 L 20 45 L 50 35 L 80 45 L 50 15" />
                                <path class="sbc-fuselage" d="M 40 5 Q 50 -5 60 5 V 60 Q 50 70 40 60 Z" />
                                <circle cx="50" cy="30" r="5" class="sbc-core" />
                            </g>
                        </svg>
                    </div>
                </div>

                <h1 class="font-black text-slate-200 text-lg flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 box-shadow-glow hidden md:block"></span>
                    @yield('title')
                </h1>
            </div>
            
            <div class="flex items-center gap-6">
                <template x-if="isLoggedIn">
                    <div class="flex items-center gap-4">
                        @if(Auth::check() && Auth::user()->role === 'student')
                        <div class="hidden md:flex items-center gap-4 ml-4 bg-slate-800/50 px-4 py-2 rounded-full border border-slate-700/50 backdrop-blur-sm transition-all">
                            <div class="flex items-center gap-1.5" title="Streak">
                                <span class="text-orange-500 text-lg">🔥</span>
                                <span class="font-black text-slate-200">{{ Auth::user()->streak ?? 0 }}</span>
                            </div>
                            <div class="w-px h-4 bg-slate-700"></div>
                            <div class="flex items-center gap-1.5" title="Trophies">
                                <span class="text-yellow-500 text-lg">🏆</span>
                                <span class="font-black text-slate-200">{{ Auth::user()->trophies ?? 0 }}</span>
                            </div>
                            <div class="w-px h-4 bg-slate-700"></div>
                            <div class="flex items-center gap-1.5" title="Wallet">
                                <span class="text-emerald-500 text-lg"><i class="fa-solid fa-wallet"></i></span>
                                <span class="font-black text-slate-200">{{ Auth::user()->wallet_balance ?? 0 }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="relative" @click.away="userMenuOpen = false">
                            <div @click="userMenuOpen = !userMenuOpen" class="relative w-10 h-10 cursor-pointer block transition-transform active:scale-95 group">
                                <img :src="userAvatar" 
                                     class="w-full h-full rounded-xl border border-slate-600 group-hover:border-emerald-500 transition-colors object-cover bg-slate-800 shadow-lg">
                                <span class="absolute -bottom-1 -right-1 w-3 h-3 bg-emerald-500 border-2 border-slate-900 rounded-full"></span>
                            </div>
                            
                            <div x-show="userMenuOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                 class="absolute top-full mt-3 w-64 bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl overflow-hidden origin-top-left z-50"
                                 :class="locale === 'ar' ? 'left-0 origin-top-left' : 'right-0 origin-top-right'"
                                 style="display: none;">
                                
                                <div class="p-4 border-b border-slate-800 bg-slate-800/50">
                                    <div class="flex items-center gap-3">
                                        <img :src="userAvatar" class="w-10 h-10 rounded-full border-2 border-slate-700 bg-slate-800 object-cover">
                                        <div class="overflow-hidden" :class="locale === 'ar' ? 'text-right' : 'text-left'">
                                            <div class="text-sm font-black text-white truncate" x-text="userName"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2 space-y-1">
                                    @if(Auth::check() && Auth::user()->role === 'admin')
                                        <div class="px-3 py-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider" x-text="t('admin')"></div>
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-purple-400"><i class="fa-solid fa-gauge-high"></i></div>
                                            <span x-text="t('dashboard')"></span>
                                        </a>
                                    @elseif(Auth::check() && Auth::user()->role === 'teacher')
                                        <div class="px-3 py-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider" x-text="t('teacher')"></div>
                                        <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-chart-line"></i></div>
                                            <span x-text="t('home')"></span>
                                        </a>
                                        <a href="{{ route('teacher.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400"><i class="fa-solid fa-gear"></i></div>
                                            <span x-text="t('settings')"></span>
                                        </a>
                                    @elseif(Auth::check())
                                        <!-- STUDENT DROPDOWN -->
                                        <div class="px-3 py-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider" x-text="t('student')"></div>
                                        
                                        <!-- NEW: Stage Editor Item -->
                                        <button @click="stageModal = true; userMenuOpen = false" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold text-left">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-indigo-400">
                                                <i class="fa-solid fa-graduation-cap"></i>
                                            </div>
                                            <div class="flex-1">
                                                <span class="block text-[10px] text-slate-500 uppercase leading-none mb-0.5" x-text="t('stage')"></span>
                                                <span class="block text-white text-xs">
                                                    @if(Auth::user()->stage)
                                                        {{ Auth::user()->stage->name }}
                                                    @else
                                                        <span x-text="t('select_stage')"></span>
                                                    @endif
                                                </span>
                                            </div>
                                            <i class="fa-solid fa-chevron-right text-[10px] opacity-50"></i>
                                        </button>

                                        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-gauge-high"></i></div>
                                            <span x-text="t('dashboard')"></span>
                                        </a>
                                        <a href="{{ route('student.wallet') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-cyan-400"><i class="fa-solid fa-wallet"></i></div>
                                            <span x-text="t('wallet')"></span>
                                        </a>
                                        <!-- Language Toggle in Menu for Mobile -->
                                        <button @click="toggleLanguage()" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold text-left md:hidden">
                                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400"><i class="fa-solid fa-language"></i></div>
                                            <span x-text="locale === 'ar' ? 'English' : 'العربية'"></span>
                                        </button>
                                    @endif
                                </div>

                                <div class="p-2 border-t border-slate-800 bg-red-500/5">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" @click="handleLogout" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-400 hover:text-red-200 hover:bg-red-500/10 transition-colors text-sm font-bold group">
                                            <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center group-hover:bg-red-500/20 transition-colors"><i class="fa-solid fa-right-from-bracket"></i></div>
                                            <span x-text="t('logout')"></span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="!isLoggedIn">
                    <button @click="openAuthModal()" class="text-sm font-bold text-emerald-400 border border-emerald-500/50 px-4 py-1.5 rounded-lg hover:bg-emerald-500/10 transition" x-text="t('login_register')">
                    </button>
                </template>
            </div>
        </header>

        <div class="absolute top-20 z-[90] w-96 flex flex-col gap-2 pointer-events-none" :class="locale === 'ar' ? 'left-8' : 'right-8'">
            @if(session('success'))
            <div x-data="{show: true}" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
                 class="bg-emerald-600 text-white px-4 py-3 rounded-xl shadow-xl shadow-emerald-500/20 text-sm font-bold flex items-center gap-3 pointer-events-auto animate-bounce-in">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <div>{{ session('success') }}</div>
            </div>
            @endif
            @if(session('error'))
            <div x-data="{show: true}" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="bg-red-600 text-white px-4 py-3 rounded-xl shadow-xl shadow-red-500/20 text-sm font-bold flex items-center gap-3 pointer-events-auto animate-bounce-in">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                <div>{{ session('error') }}</div>
            </div>
            @endif
        </div>

        <!-- Add padding bottom on mobile for fixed nav -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar relative pb-24 md:pb-0">
            <div class="absolute inset-0 pointer-events-none opacity-[0.05]" 
                 style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 30px 30px;">
            </div>
            @yield('content')
        </div>
    </main>
    
    <!-- === MOBILE BOTTOM NAVIGATION BAR === -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-[#0f172a]/95 backdrop-blur-xl border-t border-slate-800 z-[90] h-[70px] flex items-center justify-between px-2 mobile-bottom-nav overflow-x-auto no-scrollbar">
         @if(!Auth::check() || Auth::user()->role === 'student')
            <!-- Home -->
            <a href="{{ route('student.dashboard') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-gauge-high"></i>
                <span x-text="t('home')"></span>
            </a>
            
            <!-- Teachers -->
            <a href="{{ route('student.teachers.index') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.teachers.*') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-graduation-cap"></i>
                <span x-text="t('teachers')"></span>
            </a>
            
            <!-- Battle (Center Highlight) -->
            <a href="{{ route('student.battle.lobby') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.battle.*') ? 'active' : '' }} flex-1">
                <div class="relative">
                    <i class="fa-solid fa-gamepad text-red-400 {{ request()->routeIs('student.battle.*') ? 'animate-pulse' : '' }}"></i>
                    <span class="absolute -top-1 -right-1 flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                </div>
                <span x-text="t('battle_arena')"></span>
            </a>
            
            <!-- Wallet -->
            <a href="{{ route('student.wallet') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.wallet') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-wallet"></i>
                <span x-text="t('wallet')"></span>
            </a>

            <!-- Leaderboard -->
            <a href="{{ route('student.leaderboard') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.leaderboard') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-trophy text-yellow-500"></i>
                <span x-text="t('leaderboard')"></span>
            </a>
            
             <!-- Lab (Extra) -->
            <a href="{{ route('student.phet') }}" @click="checkAuth($event)" class="b-nav-item {{ request()->routeIs('student.phet') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-flask"></i>
                <span x-text="t('lab')"></span>
            </a>

         @elseif(Auth::user()->role === 'teacher')
            <a href="{{ route('teacher.dashboard') }}" class="b-nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-chart-line"></i>
                <span x-text="t('home')"></span>
            </a>
            <a href="{{ route('teacher.courses') }}" class="b-nav-item {{ request()->routeIs('teacher.courses') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-book-open"></i>
                <span x-text="t('my_courses')"></span>
            </a>
            <a href="{{ route('teacher.students') }}" class="b-nav-item {{ request()->routeIs('teacher.students') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-users"></i>
                <span x-text="t('my_students')"></span>
            </a>
             <a href="{{ route('teacher.transactions') }}" class="b-nav-item {{ request()->routeIs('teacher.transactions') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <span x-text="t('wallet')"></span>
            </a>
            <a href="{{ route('teacher.profile') }}" class="b-nav-item {{ request()->routeIs('teacher.profile') ? 'active' : '' }} flex-1">
                <i class="fa-solid fa-gear"></i>
                <span x-text="t('settings')"></span>
            </a>
         @endif
    </nav>
    
    <div x-show="authModalOpen" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4" 
         x-cloak>
    
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm transition-opacity" 
             x-show="authModalOpen" 
             x-transition.opacity 
             @click="if(!authLoading) authModalOpen = false"></div>

        <div class="bg-white w-full max-w-lg rounded-3xl overflow-hidden relative z-10 shadow-2xl transform transition-all"
             x-data="{ mode: '{{ $errors->has('name') || $errors->has('password_confirmation') || old('name') ? 'register' : 'login' }}' }"
             x-show="authModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-90 translate-y-4">
            
            <button @click="authModalOpen = false" class="absolute top-4 z-20 text-slate-400 hover:text-slate-600" :class="locale === 'ar' ? 'left-4' : 'right-4'">
                <i class="fa-solid fa-times text-xl"></i>
            </button>

            <div class="flex border-b border-slate-100 relative z-10">
                <button @click="mode = 'login'" 
                        :class="mode === 'login' ? 'text-indigo-600 border-b-2 border-indigo-600 bg-slate-50' : 'text-slate-400 hover:text-slate-600'" 
                        class="flex-1 py-4 font-bold text-sm transition-all"
                        x-text="t('login')">
                </button>
                <button @click="mode = 'register'" 
                        :class="mode === 'register' ? 'text-indigo-600 border-b-2 border-indigo-600 bg-slate-50' : 'text-slate-400 hover:text-slate-600'" 
                        class="flex-1 py-4 font-bold text-sm transition-all"
                        x-text="t('register')">
                </button>
            </div>

            <div class="p-8 pt-6">
                <button @click="triggerGoogleLogin" 
                        class="w-full flex items-center justify-center gap-3 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold py-3.5 rounded-xl transition-all shadow-sm hover:shadow-md group relative overflow-hidden mb-6">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-6 h-6" alt="Google">
                    <span x-text="mode === 'login' ? t('continue_google') : t('register_google')"></span>
                    
                    <div x-show="authLoading" class="absolute inset-0 bg-white/90 flex items-center justify-center gap-2 text-indigo-600 z-10">
                        <i class="fa-solid fa-circle-notch fa-spin"></i>
                    </div>
                </button>

                <div class="relative flex py-2 items-center mb-6">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="flex-shrink-0 mx-4 text-slate-400 text-xs font-bold uppercase" x-text="t('or_email')"></span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>

                <form x-show="mode === 'login'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5 mr-1" x-text="t('email')"></label>
                        <div class="relative">
                            <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" required autocomplete="username" value="{{ old('email') }}"
                                   class="w-full bg-slate-50 border @error('email') border-red-500 @else border-slate-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                   :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                   placeholder="name@example.com">
                        </div>
                        @if($errors->has('email') && !$errors->has('name')) 
                            <p class="text-red-500 text-xs mt-1 font-bold">{{ $errors->first('email') }}</p>
                        @endif
                    </div>
                    <div>
                        <div class="flex justify-between mb-1.5 mr-1 ml-1">
                            <label class="block text-xs font-bold text-slate-500" x-text="t('password')"></label>
                            <a href="{{ route('password.request') }}" class="text-[10px] text-indigo-500 hover:text-indigo-700 font-bold" x-text="t('forgot_pass')"></a>
                        </div>
                        <div class="relative">
                            <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" required autocomplete="current-password" 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                   :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                   placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-indigo-500/30 transition-all active:scale-[0.98]" x-text="t('enter')">
                    </button>
                </form>

                <form x-show="mode === 'register'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" method="POST" action="{{ route('register') }}" class="space-y-4" style="display: none;">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5 mr-1" x-text="t('full_name')"></label>
                        <div class="relative">
                            <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="name" required autocomplete="name" value="{{ old('name') }}"
                                   class="w-full bg-slate-50 border @error('name') border-red-500 @else border-slate-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                   :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                   placeholder="Student Name">
                        </div>
                        @error('name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1.5 mr-1" x-text="t('email')"></label>
                        <div class="relative">
                            <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" required autocomplete="email" value="{{ old('email') }}"
                                   class="w-full bg-slate-50 border @error('email') border-red-500 @else border-slate-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                   :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                   placeholder="name@example.com">
                        </div>
                        @error('email') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5 mr-1" x-text="t('password')"></label>
                            <div class="relative">
                                <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" required autocomplete="new-password" 
                                       class="w-full bg-slate-50 border @error('password') border-red-500 @else border-slate-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                       :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                       placeholder="••••••">
                            </div>
                             @error('password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5 mr-1" x-text="t('confirm')"></label>
                            <div class="relative">
                                <span class="absolute top-1/2 -translate-y-1/2 text-slate-400" :class="locale === 'ar' ? 'right-3' : 'left-3'"><i class="fa-solid fa-check-circle"></i></span>
                                <input type="password" name="password_confirmation" required autocomplete="new-password" 
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-400 text-slate-700 font-bold" 
                                       :class="locale === 'ar' ? 'pr-10' : 'pl-10'"
                                       placeholder="••••••">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-indigo-500/30 transition-all active:scale-[0.98]" x-text="t('create_account')">
                    </button>
                </form>

                <!-- Download App Button -->
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ asset('apk/app.apk') }}" download class="w-full flex items-center justify-center gap-3 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 font-bold py-3 rounded-xl transition-all group">
                        <i class="fa-brands fa-android text-2xl group-hover:scale-110 transition-transform text-emerald-500"></i>
                        <span x-text="t('install_app')"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- NEW: GLOBAL STAGE SELECTION MODAL -->
    @auth
    <template x-if="stageModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm transition-opacity" @click="stageModal = false"></div>
            <div class="bg-white w-full max-w-sm rounded-3xl overflow-hidden relative z-10 shadow-2xl animate-[float_0.3s_ease-out]">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h3 class="text-xl font-black text-slate-800 mb-2" x-text="t('select_stage')"></h3>
                    
                    <form action="{{ route('student.stage.update') }}" method="POST" class="mt-6">
                        @csrf
                        @method('PUT')
                        <select name="stage_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 mb-6">
                            @php
                                $globalStages = \App\Models\Stage::all();
                            @endphp
                            @foreach($globalStages as $stage)
                                <option value="{{ $stage->id }}" {{ auth()->user()->stage_id == $stage->id ? 'selected' : '' }}>
                                    {{ $stage->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-200" x-text="t('save')"></button>
                    </form>
                    
                    <button @click="stageModal = false" class="mt-4 text-xs font-bold text-slate-400 hover:text-slate-600" x-text="t('cancel')"></button>
                </div>
            </div>
        </div>
    </template>
    @endauth

    @yield('scripts')
    
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

        // REPLACE THESE WITH YOUR ACTUAL FIREBASE CONFIG
        const firebaseConfig = {
            apiKey: "AIzaSyBhOfxPqfdmjeDzlYqc6fNlLPTn_c6OLqE",
            authDomain: "mindsparks-49762.firebaseapp.com",
            projectId: "mindsparks-49762",
            storageBucket: "mindsparks-49762.firebasestorage.app",
            messagingSenderId: "914385368626",
            appId: "1:914385368626:web:1ad704d400ec7739d16e2b",
            measurementId: "G-T2V4HTP914"
        };

        try {
            const app = initializeApp(firebaseConfig);
            const auth = getAuth(app);
            const provider = new GoogleAuthProvider();
            
            // Global lock to prevent double clicks
            let isAuthInProgress = false;
            
            window.firebaseAuthReady = true;

            window.loginWithGoogle = async function() {
                if (isAuthInProgress) return false;
                isAuthInProgress = true;

                try {
                    const result = await signInWithPopup(auth, provider);
                    const user = result.user;
                    
                    // Get CSRF Token
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfMeta) {
                        throw new Error("CSRF token not found");
                    }
                    const csrfToken = csrfMeta.getAttribute('content');
                    
                    const response = await fetch('/auth/google/callback', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            uid: user.uid,
                            email: user.email,
                            name: user.displayName,
                            avatar: user.photoURL
                        })
                    });

                    // Check specifically for CSRF mismatch (419)
                    if (response.status === 419) {
                        alert("انتهت صلاحية الصفحة. سيتم إعادة التحميل.");
                        window.location.reload();
                        return false;
                    }

                    if (!response.ok) {
                        const errorText = await response.text();
                        throw new Error(`Server responded with ${response.status}: ${errorText}`);
                    }

                    const data = await response.json();
                    
                    if (data.status === 'success') {
                        window.location.reload();
                        return true;
                    } else {
                        throw new Error(data.message || "Login failed on server");
                    }

                } catch (error) {
                    console.error("Firebase Login Error:", error);
                    
                    // Handle Popup Closed by User Gracefully
                    if (error.code === 'auth/popup-closed-by-user' || error.code === 'auth/cancelled-popup-request') {
                        // User closed it intentionally, no alert needed
                        return false;
                    }
                    
                    alert("فشل تسجيل الدخول: " + error.message);
                    return false;
                } finally {
                    isAuthInProgress = false;
                }
            };
        } catch (e) {
            console.error("Firebase Init Failed:", e);
        }
    </script>
</body>
</html>