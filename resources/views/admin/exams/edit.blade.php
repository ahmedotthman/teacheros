@extends('layouts.admin')
@section('title', 'تحرير: ' . $exam->title)

@section('content')
<!-- Reusing styles defined in create view for consistency -->
<style>
    :root { --deep-space: #0f172a; --glass-bg: rgba(30, 41, 59, 0.7); --glass-border: rgba(255, 255, 255, 0.08); }
    .page-container { background-color: var(--deep-space); height: 100vh; overflow: hidden; color: white; display: flex; font-family: 'Cairo', sans-serif; }
    .glass-input { background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); color: white; border-radius: 0.5rem; padding: 0.5rem; width: 100%; font-size: 0.9rem; }
    .glass-input:focus { border-color: #10b981; outline: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
</style>

<div class="page-container" x-data="{ showNewQuestionModal: false, searchQuery: '', filterQuestions(q) { return !this.searchQuery || q.toLowerCase().includes(this.searchQuery.toLowerCase()) } }">

    <!-- RIGHT: Main Exam Editor -->
    <div class="flex-1 flex flex-col h-full bg-[#0f172a]">
        
        <!-- Header -->
        <div class="h-16 border-b border-white/10 flex justify-between items-center px-6 shrink-0 bg-[#0f172a]">
            <div>
                <h1 class="font-bold text-white text-lg">{{ $exam->title }}</h1>
                <div class="flex gap-4 text-[10px] text-slate-400 font-mono mt-0.5">
                    <span>{{ $exam->duration_minutes }} MIN</span>
                    <span>{{ $exam->questions->sum('pivot.mark') }} PTS</span>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.exams.results', $exam) }}" class="bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-500/30 transition">النتائج</a>
                <button type="submit" form="settings-form" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-1.5 rounded-lg text-xs font-bold shadow-lg shadow-emerald-500/20 transition">حفظ</button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
            
            <!-- Settings Form -->
            <form id="settings-form" action="{{ route('admin.exams.update', $exam) }}" method="POST" class="bg-slate-800/50 border border-slate-700 rounded-xl p-5 mb-8">
                @csrf @method('PUT')
                <div class="grid grid-cols-4 gap-4">
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 mb-1">العنوان</label>
                        <input type="text" name="title" value="{{ $exam->title }}" class="glass-input">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 mb-1">المدة</label>
                        <input type="number" name="duration_minutes" value="{{ $exam->duration_minutes }}" class="glass-input">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 mb-1">النجاح %</label>
                        <input type="number" name="pass_percentage" value="{{ $exam->pass_percentage }}" class="glass-input">
                    </div>
                    <input type="hidden" name="course_id" value="{{ $exam->course_id }}">
                </div>
            </form>

            <!-- Questions List -->
            <div class="space-y-3">
                <h3 class="font-bold text-slate-400 text-sm mb-2">أسئلة الامتحان ({{ $exam->questions->count() }})</h3>
                
                @forelse($exam->questions as $index => $question)
                <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-4 hover:border-emerald-500/50 transition-colors group relative">
                    <div class="flex gap-4">
                        <div class="bg-slate-700/50 text-slate-400 w-6 h-6 flex items-center justify-center rounded text-xs font-bold">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <div class="flex gap-2 mb-1">
                                <span class="text-[9px] bg-slate-700 px-1.5 rounded text-slate-300 uppercase">{{ $question->type }}</span>
                                <span class="text-[9px] bg-emerald-500/20 text-emerald-400 px-1.5 rounded border border-emerald-500/30">{{ $question->pivot->mark }} pts</span>
                            </div>
                            <p class="text-sm font-bold text-slate-200">{{ $question->question_text }}</p>
                            
                            @if($question->type == 'mcq')
                                <div class="mt-2 space-y-1 pl-2 border-r-2 border-slate-700 pr-2">
                                    @foreach($question->options as $opt)
                                        <div class="text-[10px] {{ $opt['is_correct'] ? 'text-emerald-400' : 'text-slate-500' }}">
                                            <i class="fa-solid {{ $opt['is_correct'] ? 'fa-check' : 'fa-circle-dot' }} text-[8px]"></i>
                                            {{ $opt['text'] }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <button class="text-red-400 opacity-0 group-hover:opacity-100 transition-opacity hover:text-red-300"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 border border-dashed border-slate-700 rounded-xl text-slate-500">
                    <p>لا توجد أسئلة. اسحب من البنك للإضافة.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

    <!-- LEFT: Question Bank Sidebar -->
    <div class="w-80 bg-[#0f172a] border-r border-slate-700 flex flex-col shadow-2xl z-20">
        <div class="p-4 border-b border-slate-700 bg-slate-900/50">
            <h2 class="font-bold text-white text-sm mb-2"><i class="fa-solid fa-database text-emerald-500"></i> بنك الأسئلة</h2>
            <input type="text" x-model="searchQuery" class="glass-input text-xs" placeholder="بحث...">
        </div>
        
        <div class="flex-1 overflow-y-auto p-3 space-y-3 custom-scrollbar bg-[#0b1221]">
            @foreach($bankQuestions as $q)
            <div x-show="filterQuestions('{{ addslashes($q->question_text) }}')" 
                 class="bg-slate-800/50 p-3 rounded-lg border border-slate-700 hover:border-indigo-500/50 transition-all group">
                <p class="text-xs text-slate-300 line-clamp-2 mb-2">{{ $q->question_text }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-[9px] bg-slate-700 text-slate-400 px-1.5 rounded">{{ $q->type }}</span>
                    <form action="{{ route('admin.exams.attach', $exam) }}" method="POST" class="flex gap-1">
                        @csrf <input type="hidden" name="question_id" value="{{ $q->id }}">
                        <input type="number" name="mark" value="{{ $q->default_mark }}" class="w-8 bg-black/30 border border-slate-600 text-white text-[9px] text-center rounded">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white w-5 h-5 flex items-center justify-center rounded text-[10px]"><i class="fa-solid fa-plus"></i></button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection