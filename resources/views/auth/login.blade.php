<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | نيوتن</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .input-field {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            width: 100%;
            transition: all 0.2s;
            outline: none;
        }
        .input-field:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            background-color: #ffffff;
        }
    </style>
</head>
<body class="bg-white h-screen w-screen flex overflow-hidden">

    <!-- Right Side: Form -->
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 relative z-10 bg-white">
        <div class="w-full max-w-md space-y-8">
            
            <!-- Logo -->
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-400 flex items-center justify-center text-3xl font-black text-white shadow-xl shadow-emerald-500/30 mb-6">
                    N
                </div>
                <h2 class="text-3xl font-black text-slate-800">مرحباً بك مجدداً</h2>
                <p class="text-slate-400 mt-2 font-semibold">قم بتسجيل الدخول للمتابعة إلى لوحة التحكم</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6 mt-8">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني</label>
                    <div class="relative">
                        <input type="email" name="email" class="input-field pl-10" placeholder="admin@newton.com" required autofocus value="{{ old('email') }}">
                        <i class="fa-regular fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                    </div>
                    @error('email')
                        <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">كلمة المرور</label>
                    <div class="relative">
                        <input type="password" name="password" class="input-field pl-10" placeholder="••••••••" required>
                        <i class="fa-solid fa-lock absolute left-4 top-3.5 text-slate-400"></i>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="remember" class="text-sm font-bold text-slate-600 cursor-pointer">تذكرني</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-700">نسيت كلمة المرور؟</a>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-bold text-lg hover:bg-emerald-600 transition-all shadow-lg hover:shadow-emerald-500/25 flex items-center justify-center gap-2 group">
                    <span>تسجيل الدخول</span>
                    <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                </button>
            </form>
            
            <p class="text-center text-sm text-slate-400 mt-8">
                نظام نيوتن التعليمي v2.0 &copy; {{ date('Y') }}
            </p>
        </div>
    </div>

    <!-- Left Side: Visual -->
    <div class="hidden lg:flex lg:w-1/2 bg-slate-900 relative items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/90 to-slate-900/90 z-10"></div>
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-overlay">
        
        <div class="relative z-20 text-center px-12">
            <div class="w-24 h-24 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-8 backdrop-blur-sm border border-emerald-500/30 animate-pulse">
                <i class="fa-solid fa-graduation-cap text-5xl text-emerald-400"></i>
            </div>
            <h1 class="text-5xl font-black text-white mb-6 leading-tight">التعليم الذكي<br><span class="text-emerald-400">للمستقبل</span></h1>
            <p class="text-slate-300 text-lg leading-relaxed max-w-lg mx-auto">
                منصة متكاملة لإدارة العملية التعليمية، الامتحانات، ومتابعة أداء الطلاب بأحدث التقنيات.
            </p>

            <!-- Decorative Elements -->
            <div class="absolute top-1/4 left-10 w-32 h-32 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute top-1/3 right-10 w-32 h-32 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-1/4 left-1/2 w-32 h-32 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
    </div>

    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</body>
</html>