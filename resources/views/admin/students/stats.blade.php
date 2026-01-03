@extends('layouts.admin')
@section('title', 'إدارة إحصائيات الطلاب')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800">تحكم إحصائيات الطلاب</h2>
        
        <form action="" method="GET" class="relative">
            <input type="text" name="search" placeholder="بحث عن طالب..." value="{{ request('search') }}" 
                   class="pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 w-64">
            <i class="fa-solid fa-search absolute left-3 top-3 text-slate-400"></i>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-right">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4 text-sm font-bold text-slate-500">الطالب</th>
                    <th class="p-4 text-sm font-bold text-slate-500">الكؤوس 🏆</th>
                    <th class="p-4 text-sm font-bold text-slate-500">Streak 🔥</th>
                    <th class="p-4 text-sm font-bold text-slate-500">الرصيد 💰</th>
                    <th class="p-4 text-sm font-bold text-slate-500">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($students as $student)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-slate-700">{{ $student->name }}</td>
                        
                        <form action="{{ route('admin.students.stats.update', $student->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <td class="p-4">
                                <input type="number" name="trophies" value="{{ $student->trophies }}" 
                                       class="w-24 p-2 border rounded text-center font-mono">
                            </td>
                            <td class="p-4">
                                <input type="number" name="streak" value="{{ $student->streak }}" 
                                       class="w-24 p-2 border rounded text-center font-mono">
                            </td>
                            <td class="p-4">
                                <input type="number" step="0.1" name="wallet_balance" value="{{ $student->wallet_balance }}" 
                                       class="w-24 p-2 border rounded text-center font-mono">
                            </td>
                            <td class="p-4">
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
                                    حفظ
                                </button>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $students->links() }}
    </div>
</div>
@endsection