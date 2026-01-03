@extends('layouts.admin')
@section('title', 'إدارة الطلاب')

@section('content')
<div class="p-8 h-full overflow-y-auto">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 leading-tight">قاعدة بيانات الطلاب</h2>
            <p class="text-slate-400 font-medium text-sm">إدارة حسابات الطلاب وحالاتهم ({{ $students->total() }})</p>
        </div>
        <button class="bg-slate-800 border border-slate-700 text-slate-300 px-4 py-2 rounded-xl text-xs font-bold hover:bg-slate-700 transition-colors">
            <i class="fa-solid fa-file-export ml-1"></i> تصدير CSV
        </button>
    </div>

    <!-- Filters & Table Container -->
    <div class="bg-slate-800/50 backdrop-blur-md rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
        
        <!-- Filters -->
        <form method="GET" class="p-4 border-b border-slate-700 bg-slate-900/50 flex gap-3">
            <div class="relative flex-1 max-w-sm">
                <i class="fa-solid fa-search absolute right-3 top-3 text-slate-500 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم، البريد، الهاتف..." class="w-full bg-slate-800 border border-slate-600 rounded-lg py-2 pr-9 pl-4 text-sm text-white focus:border-emerald-500 focus:outline-none">
            </div>
            <select name="status" class="bg-slate-800 border border-slate-600 rounded-lg py-2 px-4 text-sm text-white focus:border-emerald-500 focus:outline-none" onchange="this.form.submit()">
                <option value="all">كل الحالات</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>محظور</option>
            </select>
        </form>

        <table class="w-full text-right text-sm">
            <thead class="bg-slate-900 text-slate-400 font-bold text-xs border-b border-slate-700 uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">الطالب</th>
                    <th class="px-6 py-4">بيانات الاتصال</th>
                    <th class="px-6 py-4">تاريخ التسجيل</th>
                    <th class="px-6 py-4">الحالة</th>
                    <th class="px-6 py-4 text-left">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-slate-300">
                @foreach($students as $student)
                <tr class="hover:bg-slate-700/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-white border border-slate-600">
                                {{ substr($student->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-white">{{ $student->name }}</div>
                                <div class="text-[10px] text-slate-500 font-mono">ID: #{{ $student->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-400">
                        <div class="flex items-center gap-2 mb-1"><i class="fa-solid fa-envelope text-slate-600"></i> {{ $student->email }}</div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-phone text-slate-600"></i> {{ $student->phone ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs font-mono text-slate-500">{{ $student->created_at->format('Y-m-d') }}</td>
                    <td class="px-6 py-4">
                        @if($student->is_active)
                            <span class="bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded text-[10px] font-bold border border-emerald-500/20">نشط</span>
                        @else
                            <span class="bg-red-500/10 text-red-400 px-2 py-1 rounded text-[10px] font-bold border border-red-500/20">محظور</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-left">
                        <div class="flex items-center justify-end gap-2">
                            <!-- View Profile -->
                            <a href="{{ route('admin.students.show', $student) }}" class="p-2 rounded-lg text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-colors" title="عرض الملف الكامل">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            
                            <!-- Edit -->
                            <a href="{{ route('admin.students.edit', $student) }}" class="p-2 rounded-lg text-slate-400 hover:text-amber-400 hover:bg-amber-500/10 transition-colors" title="تعديل البيانات">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <!-- Ban Toggle -->
                            <form action="{{ route('admin.students.ban', $student) }}" method="POST" class="inline">
                                @csrf
                                <button class="p-2 rounded-lg text-xs font-bold transition-colors {{ $student->is_active ? 'text-red-400 hover:bg-red-500/10' : 'text-emerald-400 hover:bg-emerald-500/10' }}" title="{{ $student->is_active ? 'حظر الطالب' : 'تفعيل الطالب' }}">
                                    <i class="fa-solid {{ $student->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $students->links() }}
    </div>
</div>
@endsection