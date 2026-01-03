@extends('layouts.admin')
@section('title', 'تعديل بيانات الطالب')

@section('content')
<div class="p-8 max-w-3xl mx-auto">
    
    <div class="mb-8">
        <a href="{{ route('admin.students.show', $student) }}" class="text-slate-400 hover:text-white text-sm transition-colors mb-4 inline-block">
            <i class="fa-solid fa-arrow-right ml-1"></i> عودة لملف الطالب
        </a>
        <h2 class="text-3xl font-black text-white">تعديل بيانات: {{ $student->name }}</h2>
    </div>

    <form action="{{ route('admin.students.update', $student) }}" method="POST" class="bg-slate-800 border border-slate-700 rounded-2xl p-8 shadow-xl">
        @csrf
        @method('PUT')

        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="col-span-2">
                <label class="block text-slate-400 text-xs font-bold mb-2">الاسم الكامل</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-slate-400 text-xs font-bold mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-slate-400 text-xs font-bold mb-2">رقم الهاتف</label>
                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors">
            </div>
        </div>

        <hr class="border-slate-700 my-8">

        <!-- Security -->
        <div class="mb-6">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fa-solid fa-lock text-indigo-400"></i> الأمان
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-2">كلمة المرور الجديدة</label>
                    <input type="password" name="password" placeholder="اتركه فارغاً إذا لم ترد التغيير" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors">
                    <p class="text-slate-500 text-[10px] mt-1">يجب أن تكون 8 خانات على الأقل</p>
                </div>
            </div>
        </div>

        <hr class="border-slate-700 my-8">

        <!-- Advanced Controls -->
        <div class="mb-8">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-indigo-400"></i> إعدادات متقدمة
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-slate-400 text-xs font-bold mb-2">رصيد المحفظة ($)</label>
                    <input type="number" step="0.01" name="wallet_balance" value="{{ old('wallet_balance', $student->wallet_balance) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white font-mono focus:border-emerald-500 focus:outline-none transition-colors">
                </div>
                
                <div class="flex items-center gap-4 bg-slate-900/50 p-4 rounded-xl border border-slate-700 mt-6 md:mt-0">
                    <div class="flex-1">
                        <div class="text-white font-bold text-sm">حالة الحساب</div>
                        <div class="text-slate-400 text-xs">تعطيل الحساب يمنع الطالب من الدخول</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $student->is_active ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.students.index') }}" class="px-6 py-3 rounded-xl text-slate-400 hover:text-white font-bold transition-colors">إلغاء</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-indigo-600/20 transition-all">
                حفظ التغييرات
            </button>
        </div>

    </form>
</div>
@endsection