@extends('layouts.admin')
@section('title', 'Students | الطلاب')

@section('content')
<div class="p-8 font-sans" x-data="studentsPage" :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-white" x-text="t('enrolled_students')"></h1>
            <p class="text-slate-400 text-sm mt-1" x-text="t('students_desc')"></p>
        </div>
        
        <!-- Search -->
        <form action="{{ route('teacher.students') }}" method="GET" class="relative w-full md:w-64">
            <span class="absolute top-2.5 text-slate-500" :class="dir === 'rtl' ? 'left-3' : 'right-3'"><i class="fa-solid fa-search"></i></span>
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full bg-slate-800 border border-slate-700 rounded-xl py-2 text-white text-sm focus:border-emerald-500 outline-none" 
                   :class="dir === 'rtl' ? 'pl-10 pr-4' : 'pr-10 pl-4'"
                   :placeholder="t('search_placeholder')">
        </form>
    </div>

    <!-- Students Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        <table class="w-full text-sm" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4" x-text="t('student')"></th>
                    <th class="px-6 py-4" x-text="t('stage')"></th> <!-- New Column -->
                    <th class="px-6 py-4" x-text="t('contact')"></th>
                    <th class="px-6 py-4" x-text="t('join_date')"></th>
                    <th class="px-6 py-4" x-text="t('actions')"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-sm">
                @forelse($students as $student)
                <tr class="hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4 text-white font-bold flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xs overflow-hidden">
                            @if($student->avatar)
                                <img src="{{ asset($student->avatar) }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($student->name, 0, 1) }}
                            @endif
                        </div>
                        <div>
                            <div>{{ $student->name }}</div>
                            <div class="text-[10px] text-slate-500 font-normal">{{ $student->email }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($student->stage)
                            <span class="bg-indigo-500/10 text-indigo-400 px-2 py-1 rounded-lg text-xs font-bold border border-indigo-500/20">
                                {{ $student->stage->name }}
                            </span>
                        @else
                            <span class="text-slate-600 text-xs italic">--</span>
                        @endif
                        <button @click="openStageModal({{ $student->id }}, '{{ $student->name }}', {{ $student->stage_id ?? 'null' }})" class="ml-2 text-slate-500 hover:text-white transition">
                            <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                        </button>
                    </td>
                    <td class="px-6 py-4 text-slate-400 font-mono text-xs">{{ $student->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500 text-xs">{{ $student->created_at->format('Y-m-d') }}</td>
                    <td class="px-6 py-4">
                        <button @click="openWalletModal({{ $student->id }}, '{{ $student->name }}')" 
                                class="bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-gift"></i> <span x-text="t('reward')"></span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500" x-text="t('no_students')"></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $students->links() }}
    </div>

    <!-- Send Money Modal -->
    <div x-show="showWalletModal" 
         class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         x-transition.opacity
         style="display: none;">
        
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-full max-w-sm" @click.away="showWalletModal = false">
            <h2 class="text-lg font-bold text-white mb-2" x-text="t('send_reward')"></h2>
            <p class="text-slate-400 text-xs mb-4">
                <span x-text="t('send_reward_desc')"></span> <span class="text-emerald-400 font-bold" x-text="studentName"></span>.
            </p>
            
            <form action="{{ route('teacher.wallet.send') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="student_id" :value="selectedStudent">
                
                <div class="relative">
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('amount')"></label>
                    <input type="number" name="amount" min="1" step="0.01" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white font-mono font-bold text-lg focus:border-emerald-500 outline-none" placeholder="0.00" required>
                </div>

                <div class="flex gap-3 mt-4">
                    <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20" x-text="t('confirm_send')"></button>
                    <button type="button" @click="showWalletModal = false" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2.5 rounded-xl font-bold transition-all" x-text="t('cancel')"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Assign Stage Modal -->
    <div x-show="showStageModal" 
         class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         x-transition.opacity
         style="display: none;">
        
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 w-full max-w-sm" @click.away="showStageModal = false">
            <h2 class="text-lg font-bold text-white mb-2" x-text="t('assign_stage')"></h2>
            <p class="text-slate-400 text-xs mb-4">
                Assign a stage to <span class="text-indigo-400 font-bold" x-text="studentName"></span>.
            </p>
            
            <form :action="'/teacher/students/' + selectedStudent + '/stage'" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1" x-text="t('select_stage')"></label>
                    <select name="stage_id" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-white focus:border-indigo-500 outline-none">
                        <option value="">-- No Stage --</option>
                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" :selected="currentStage == {{ $stage->id }}">{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3 mt-4">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20" x-text="t('save')"></button>
                    <button type="button" @click="showStageModal = false" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2.5 rounded-xl font-bold transition-all" x-text="t('cancel')"></button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('studentsPage', () => ({
            showWalletModal: false, 
            showStageModal: false,
            selectedStudent: null, 
            studentName: '',
            currentStage: null,
            
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    enrolled_students: { ar: 'الطلاب المسجلين', en: 'Enrolled Students' },
                    students_desc: { ar: 'عرض الطلاب المسجلين وإدارة المراحل والمكافآت.', en: 'View enrolled students and manage stages and rewards.' },
                    search_placeholder: { ar: 'بحث عن طالب...', en: 'Search student...' },
                    student: { ar: 'الطالب', en: 'Student' },
                    stage: { ar: 'المرحلة', en: 'Stage' },
                    contact: { ar: 'بيانات الاتصال', en: 'Contact' },
                    join_date: { ar: 'تاريخ التسجيل', en: 'Join Date' },
                    actions: { ar: 'إجراءات', en: 'Actions' },
                    reward: { ar: 'مكافأة', en: 'Reward' },
                    no_students: { ar: 'لا يوجد طلاب مطابقين للبحث.', en: 'No matching students found.' },
                    send_reward: { ar: 'إرسال مكافأة مالية', en: 'Send Monetary Reward' },
                    send_reward_desc: { ar: 'أنت على وشك إرسال مبلغ من محفظتك إلى الطالب', en: 'You are about to send an amount from your wallet to student' },
                    amount: { ar: 'المبلغ ($)', en: 'Amount ($)' },
                    confirm_send: { ar: 'تأكيد الإرسال', en: 'Confirm Send' },
                    assign_stage: { ar: 'تعيين المرحلة الدراسية', en: 'Assign Educational Stage' },
                    select_stage: { ar: 'اختر المرحلة', en: 'Select Stage' },
                    save: { ar: 'حفظ', en: 'Save' },
                    cancel: { ar: 'إلغاء', en: 'Cancel' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            },

            openWalletModal(id, name) {
                this.selectedStudent = id;
                this.studentName = name;
                this.showWalletModal = true;
            },

            openStageModal(id, name, stageId) {
                this.selectedStudent = id;
                this.studentName = name;
                this.currentStage = stageId;
                this.showStageModal = true;
            }
        }));
    });
</script>
@endsection