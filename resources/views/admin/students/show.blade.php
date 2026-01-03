@extends('layouts.admin')
@section('title', 'ملف الطالب: ' . $student->name)

@section('content')
<div class="p-8 h-full overflow-y-auto">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-2xl font-black text-white shadow-lg shadow-emerald-500/20">
                {{ substr($student->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-3xl font-black text-white leading-tight flex items-center gap-3">
                    {{ $student->name }}
                    @if(!$student->is_active)
                        <span class="text-xs bg-red-500/20 text-red-400 px-2 py-1 rounded border border-red-500/30">محظور</span>
                    @endif
                </h2>
                <p class="text-slate-400 font-medium text-sm mt-1">
                    <span class="font-mono text-slate-500">ID: #{{ $student->id }}</span> • 
                    تم الانضمام {{ $student->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
        </div>
        <div class="flex gap-3">
            <form action="{{ route('admin.students.ban', $student) }}" method="POST">
                @csrf
                <button class="px-4 py-2 rounded-xl text-sm font-bold border transition-colors {{ $student->is_active ? 'border-red-500/30 text-red-400 hover:bg-red-500/10' : 'border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/10' }}">
                    {{ $student->is_active ? 'حظر الحساب' : 'تفعيل الحساب' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Stats Grid (Editable Form) -->
    <form action="{{ route('admin.students.stats.update', $student) }}" method="POST" class="mb-8 relative group">
        @csrf
        @method('PUT')
        
        <!-- Floating Save Button -->
        <div class="absolute -top-3 left-0 opacity-0 group-hover:opacity-100 transition-opacity">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-1 rounded-full text-xs font-bold shadow-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-check"></i> حفظ الإحصائيات
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Wallet -->
            <div class="bg-slate-800/50 backdrop-blur border border-slate-700 p-4 rounded-2xl hover:border-emerald-500/50 transition-colors">
                <div class="text-slate-400 text-xs font-bold mb-1 flex justify-between">
                    المحفظة <i class="fa-solid fa-pen text-[10px] opacity-50"></i>
                </div>
                <div class="flex items-center gap-2">
                    <input type="number" step="0.01" name="wallet_balance" value="{{ $student->wallet_balance }}" 
                        class="w-full bg-transparent border-none p-0 text-2xl font-black text-emerald-400 font-mono focus:ring-0 focus:outline-none placeholder-emerald-400/30">
                    <span class="text-sm text-emerald-600 font-bold">$</span>
                </div>
            </div>
            
            <!-- Trophies -->
            <div class="bg-slate-800/50 backdrop-blur border border-slate-700 p-4 rounded-2xl hover:border-yellow-500/50 transition-colors">
                <div class="text-slate-400 text-xs font-bold mb-1 flex justify-between">
                    الكؤوس <i class="fa-solid fa-pen text-[10px] opacity-50"></i>
                </div>
                <div class="flex items-center gap-2">
                    <input type="number" name="trophies" value="{{ $student->trophies }}" 
                        class="w-full bg-transparent border-none p-0 text-2xl font-black text-yellow-400 font-mono focus:ring-0 focus:outline-none placeholder-yellow-400/30">
                    <i class="fa-solid fa-trophy text-sm text-yellow-600"></i>
                </div>
            </div>

            <!-- Streak -->
            <div class="bg-slate-800/50 backdrop-blur border border-slate-700 p-4 rounded-2xl hover:border-orange-500/50 transition-colors">
                <div class="text-slate-400 text-xs font-bold mb-1 flex justify-between">
                    Streak <i class="fa-solid fa-pen text-[10px] opacity-50"></i>
                </div>
                <div class="flex items-center gap-2">
                    <input type="number" name="streak" value="{{ $student->streak }}" 
                        class="w-full bg-transparent border-none p-0 text-2xl font-black text-orange-400 font-mono focus:ring-0 focus:outline-none placeholder-orange-400/30">
                    <i class="fa-solid fa-fire text-sm text-orange-600"></i>
                </div>
            </div>

            <!-- Total Spent (Read Only) -->
            <div class="bg-slate-800/50 backdrop-blur border border-slate-700 p-4 rounded-2xl opacity-75">
                <div class="text-slate-400 text-xs font-bold mb-1">إجمالي المدفوعات</div>
                <div class="text-2xl font-black text-white font-mono">{{ number_format($stats['total_spent'], 2) }} $</div>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Main Column: Courses & Activity -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Enrolled Courses -->
            <div class="bg-slate-800/50 border border-slate-700 rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-slate-700 flex justify-between items-center">
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-indigo-400"></i> الدورات المسجلة
                    </h3>
                    <span class="bg-slate-700 text-white text-xs px-2 py-1 rounded">{{ $student->enrolledCourses->count() }}</span>
                </div>
                <div class="divide-y divide-slate-700/50">
                    @forelse($student->enrolledCourses as $course)
                    <div class="p-4 flex items-center gap-4 hover:bg-slate-700/20 transition-colors">
                        <div class="w-12 h-12 rounded-lg bg-slate-700 shrink-0 overflow-hidden">
                            @if($course->thumbnail)
                                <img src="{{ Storage::url($course->thumbnail) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-500"><i class="fa-solid fa-image"></i></div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-white mb-1">{{ $course->title }}</h4>
                            <div class="w-full bg-slate-700 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $course->pivot->progress }}%"></div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-emerald-400 font-mono text-sm font-bold">{{ $course->pivot->progress }}%</div>
                            <div class="text-[10px] text-slate-500">تم: {{ $course->pivot->created_at->format('Y-m-d') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-slate-500 text-sm">لم يسجل الطالب في أي دورة بعد.</div>
                    @endforelse
                </div>
            </div>

            <!-- Exam Attempts -->
            <div class="bg-slate-800/50 border border-slate-700 rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-slate-700">
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-blue-400"></i> آخر الاختبارات
                    </h3>
                </div>
                <table class="w-full text-sm text-right">
                    <thead class="text-xs text-slate-500 bg-slate-900/50 uppercase">
                        <tr>
                            <th class="px-4 py-3">الاختبار</th>
                            <th class="px-4 py-3">الدرجة</th>
                            <th class="px-4 py-3">الحالة</th>
                            <th class="px-4 py-3">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50 text-slate-300">
                        @forelse($student->examAttempts as $attempt)
                        <tr>
                            <td class="px-4 py-3">{{ $attempt->exam->title ?? 'اختبار محذوف' }}</td>
                            <td class="px-4 py-3 font-mono {{ $attempt->score >= $attempt->exam->pass_percentage ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $attempt->score }}%
                            </td>
                            <td class="px-4 py-3">
                                @if($attempt->status == 'passed')
                                    <span class="text-[10px] bg-emerald-500/10 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/20">ناجح</span>
                                @else
                                    <span class="text-[10px] bg-red-500/10 text-red-400 px-2 py-0.5 rounded border border-red-500/20">راسب</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $attempt->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-500">لا توجد محاولات اختبار.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Sidebar: Contact & Money & Danger -->
        <div class="space-y-8">
            
            <!-- Contact Info (Editable Form) -->
            <form action="{{ route('admin.students.update', $student) }}" method="POST" class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-lg">
                @csrf
                @method('PUT')
                
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider">البيانات الشخصية</h3>
                    <button type="submit" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded-lg transition-colors">
                        حفظ
                    </button>
                </div>

                <div class="space-y-4">
                    <!-- Name Edit -->
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-1">الاسم الكامل</label>
                        <div class="relative">
                            <span class="absolute right-3 top-2.5 text-slate-500 text-xs"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="name" value="{{ $student->name }}" 
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-lg py-2 pr-9 pl-3 text-sm text-white focus:border-indigo-500 focus:outline-none transition-colors">
                        </div>
                    </div>

                    <!-- Email Edit -->
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-1">البريد الإلكتروني</label>
                        <div class="relative">
                            <span class="absolute right-3 top-2.5 text-slate-500 text-xs"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" value="{{ $student->email }}" 
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-lg py-2 pr-9 pl-3 text-sm text-white font-mono focus:border-indigo-500 focus:outline-none transition-colors">
                        </div>
                    </div>

                    <!-- Phone Edit -->
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-1">رقم الهاتف</label>
                        <div class="relative">
                            <span class="absolute right-3 top-2.5 text-slate-500 text-xs"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" name="phone" value="{{ $student->phone }}" 
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-lg py-2 pr-9 pl-3 text-sm text-white font-mono focus:border-indigo-500 focus:outline-none transition-colors">
                        </div>
                    </div>

                    <!-- Password Reset -->
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-1">كلمة المرور (اتركه فارغاً للإبقاء)</label>
                        <div class="relative">
                            <span class="absolute right-3 top-2.5 text-slate-500 text-xs"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" autocomplete="new-password"
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-lg py-2 pr-9 pl-3 text-sm text-white font-mono focus:border-indigo-500 focus:outline-none transition-colors placeholder:text-slate-600">
                        </div>
                    </div>
                </div>
            </form>

            <!-- Recent Transactions -->
            <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-slate-700">
                    <h3 class="font-bold text-white text-sm">سجل المعاملات</h3>
                </div>
                <div class="divide-y divide-slate-700/50">
                    @forelse($student->transactions->take(5) as $txn)
                    <div class="p-3 flex justify-between items-center hover:bg-slate-700/20">
                        <div>
                            <div class="text-xs text-white mb-0.5">{{ $txn->description ?? 'شحن محفظة' }}</div>
                            <div class="text-[10px] text-slate-500">{{ $txn->created_at->format('Y-m-d') }}</div>
                        </div>
                        <div class="font-mono text-sm font-bold {{ $txn->type == 'credit' ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $txn->type == 'credit' ? '+' : '-' }}{{ $txn->amount }}$
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-xs text-slate-500">لا توجد معاملات.</div>
                    @endforelse
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-red-500/5 border border-red-500/20 rounded-2xl p-6">
                <h3 class="text-red-400 font-bold mb-2 text-sm">منطقة الخطر</h3>
                <p class="text-red-400/60 text-xs mb-4">حذف الطالب سيؤدي لمسح جميع بياناته، الدورات، ونتائج الاختبارات نهائياً.</p>
                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطالب نهائياً؟');">
                    @csrf
                    @method('DELETE')
                    <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-xs font-bold transition-colors">
                        حذف الطالب نهائياً
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection