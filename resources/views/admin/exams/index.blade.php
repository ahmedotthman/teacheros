@extends('layouts.admin')
@section('title', 'الامتحانات')

@section('content')
<div class="p-8 h-full overflow-y-auto">
    
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-black text-white mb-2 leading-tight">الامتحانات والاختبارات</h2>
            <p class="text-slate-400 font-medium text-sm">إدارة بنك الأسئلة والاختبارات الشاملة ({{ $exams->total() }})</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.exams.bank') }}" class="bg-slate-800 border border-slate-600 text-slate-300 px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-database ml-2"></i> بنك الأسئلة
            </a>
            <a href="{{ route('admin.exams.create') }}" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-500 shadow-lg shadow-emerald-500/20 transition-all">
                <i class="fa-solid fa-plus ml-2"></i> امتحان جديد
            </a>
        </div>
    </div>

    <div class="bg-slate-800/50 backdrop-blur-md rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
        <table class="w-full text-right text-sm">
            <thead class="bg-slate-900/50 text-slate-400 font-bold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">الامتحان</th>
                    <th class="px-6 py-4">الكورس</th>
                    <th class="px-6 py-4">المدة</th>
                    <th class="px-6 py-4">النجاح</th>
                    <th class="px-6 py-4">الأمان</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-slate-300">
                @forelse($exams as $exam)
                <tr class="hover:bg-slate-700/30 transition-colors group">
                    <td class="px-6 py-4 font-bold text-white">{{ $exam->title }}</td>
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $exam->course->title ?? 'غير محدد' }}</td>
                    <td class="px-6 py-4 font-mono">{{ $exam->duration_minutes }} <span class="text-[10px] text-slate-500">دقيقة</span></td>
                    <td class="px-6 py-4 text-emerald-400 font-bold font-mono">%{{ $exam->pass_percentage }}</td>
                    <td class="px-6 py-4 text-xs">
                        @if($exam->getSetting('security.seb_key'))
                            <span class="bg-indigo-500/10 text-indigo-400 px-2 py-1 rounded border border-indigo-500/20">SEB Secured</span>
                        @elseif($exam->getSetting('security.password'))
                            <span class="bg-amber-500/10 text-amber-400 px-2 py-1 rounded border border-amber-500/20">محمي بكلمة مرور</span>
                        @else 
                            <span class="text-slate-500">عام</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-left">
                        <a href="{{ route('admin.exams.edit', $exam) }}" class="text-slate-400 hover:text-emerald-400 transition-colors bg-slate-800 hover:bg-slate-700 p-2 rounded-lg inline-flex items-center justify-center w-8 h-8">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-slate-500">
                        <i class="fa-solid fa-file-circle-xmark text-4xl mb-3 opacity-20"></i>
                        <p>لا توجد امتحانات مضافة حالياً.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $exams->links() }}
    </div>
</div>
@endsection