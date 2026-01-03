@extends('layouts.admin')
@section('title', 'إدارة المعلمين')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-black text-white">إدارة المعلمين</h1>
        <button onclick="document.getElementById('addTeacherModal').classList.remove('hidden')" 
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> إضافة معلم
        </button>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        <table class="w-full text-right">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4">المعلم</th>
                    <th class="px-6 py-4">البريد الإلكتروني</th>
                    <th class="px-6 py-4">الدورات</th>
                    <th class="px-6 py-4">تاريخ الانضمام</th>
                    <th class="px-6 py-4">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-sm">
                @foreach($teachers as $teacher)
                <tr class="hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4 text-white font-bold flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xs">
                            {{ substr($teacher->name, 0, 1) }}
                        </div>
                        {{ $teacher->name }}
                    </td>
                    <td class="px-6 py-4 text-slate-400">{{ $teacher->email }}</td>
                    <td class="px-6 py-4 text-white font-mono">{{ $teacher->taughtCourses()->count() }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $teacher->created_at->format('Y-m-d') }}</td>
                    <td class="px-6 py-4 flex gap-2">
                         <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('حذف المعلم؟');">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 p-2"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Simple Add Modal -->
    <div id="addTeacherModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-full max-w-md">
            <h2 class="text-xl font-bold text-white mb-4">إضافة معلم جديد</h2>
            <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">الاسم</label>
                    <input type="text" name="name" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">كلمة المرور</label>
                    <input type="password" name="password" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-emerald-500 outline-none" required>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold">حفظ</button>
                    <button type="button" onclick="document.getElementById('addTeacherModal').classList.add('hidden')" class="flex-1 bg-slate-700 text-white py-3 rounded-xl font-bold">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection