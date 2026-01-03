@extends('layouts.admin')
@section('title', 'Coupon Manager | إدارة الكوبونات')

@section('content')
<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div class="p-6 font-sans" x-data="couponsPage" :dir="dir" :lang="locale">
    
    <style>
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-black text-white mb-2"><span x-text="t('coupons_title')"></span> <span class="text-emerald-500">.</span></h1>
                <p class="text-slate-400" x-text="t('coupons_desc')"></p>
            </div>
        </div>

        <!-- ERROR DISPLAY BLOCK (New) -->
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 rounded-xl p-4 mb-6">
                <div class="flex items-center gap-3 text-red-400 font-bold mb-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <h3>Error in input data:</h3>
                </div>
                <ul class="list-disc list-inside text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Bulk Generate Form -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 mb-8 relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
            
            <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-emerald-500"></i> <span x-text="t('bulk_gen')"></span>
            </h3>
            
            <form action="{{ route('teacher.coupons.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                @csrf
                
                <!-- Course Selection -->
                <div class="md:col-span-1">
                    <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('select_course')"></label>
                    <div class="relative">
                        <select name="course_id" required 
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>-- Choose --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" :class="dir === 'rtl' ? 'left-4' : 'right-4'"></i>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('quantity')"></label>
                    <input type="number" name="quantity" value="1" min="1" max="100" required 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none text-center font-mono font-bold">
                </div>

                <!-- Expiry -->
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('expiry')"></label>
                    <input type="date" name="expires_at" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none cursor-pointer">
                </div>

                <!-- Submit -->
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-6 rounded-xl transition shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-print"></i> <span x-text="t('generate')"></span>
                </button>
            </form>
        </div>

        <!-- Coupons List -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-700 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-900/30">
                <div class="flex items-center gap-4">
                    <h3 class="font-bold text-slate-300" x-text="t('history')"></h3>
                    <span class="text-xs text-slate-500 bg-slate-800 px-2 py-1 rounded">Last 50</span>
                </div>

                <!-- Filter Form -->
                <form action="{{ route('teacher.coupons.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                    <select name="course_filter" onchange="this.form.submit()" 
                            class="bg-slate-900 border border-slate-600 text-slate-300 text-xs rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2">
                        <option value="" x-text="t('all_courses')"></option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_filter') == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap" :class="dir === 'rtl' ? 'text-right' : 'text-left'">
                    <thead class="bg-slate-900/50 border-b border-slate-700 text-slate-400 font-bold text-xs uppercase">
                        <tr>
                            <th class="px-6 py-4" x-text="t('code')"></th>
                            <th class="px-6 py-4" x-text="t('assigned_course')"></th>
                            <th class="px-6 py-4" x-text="t('status')"></th>
                            <th class="px-6 py-4" x-text="t('expiry_date')"></th>
                            <th class="px-6 py-4" x-text="t('actions')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700 text-slate-300 text-sm font-medium">
                        @forelse($coupons as $coupon)
                        <tr class="hover:bg-slate-700/30 transition group">
                            <!-- Copyable Code -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono font-bold text-white bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-600 select-all tracking-wider text-lg">{{ $coupon->code }}</span>
                                    <button onclick="navigator.clipboard.writeText('{{ $coupon->code }}'); this.innerHTML = '<i class=\'fa-solid fa-check text-emerald-500\'></i>'; setTimeout(() => this.innerHTML = '<i class=\'fa-regular fa-copy\'></i>', 1000);" 
                                            class="text-slate-500 hover:text-emerald-400 transition" title="Copy">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                @if($coupon->course_title)
                                    <span class="flex items-center gap-2 text-indigo-300">
                                        <i class="fa-solid fa-book-open text-xs"></i> {{ $coupon->course_title }}
                                    </span>
                                @else
                                    <span class="text-slate-500 text-xs" x-text="t('general_all')"></span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if($coupon->usage_count >= $coupon->usage_limit)
                                    <span class="inline-flex items-center gap-1 text-slate-500 bg-slate-900 px-2 py-1 rounded border border-slate-700 text-xs">
                                        <i class="fa-solid fa-check-double"></i> <span x-text="t('used')"></span>
                                    </span>
                                @elseif($coupon->expires_at && now()->gt($coupon->expires_at))
                                    <span class="text-red-400 text-xs" x-text="t('expired')"></span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded border border-emerald-500/20 text-xs animate-pulse">
                                        <i class="fa-solid fa-circle text-[8px]"></i> <span x-text="t('available')"></span>
                                    </span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d') : '∞' }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <form action="{{ route('teacher.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-500/20 text-slate-500 hover:text-red-400 transition">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="fa-solid fa-ticket text-4xl opacity-20"></i>
                                    <p x-text="t('no_coupons')"></p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-4 border-t border-slate-700 bg-slate-900/30">
                {{ $coupons->links() }}
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('couponsPage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    coupons_title: { ar: 'أكواد التفعيل', en: 'Activation Codes' },
                    coupons_desc: { ar: 'توليد أكواد مجانية لفتح كورسات محددة للطلاب.', en: 'Generate free codes to unlock specific courses for students.' },
                    bulk_gen: { ar: 'توليد أكواد (Bulk Generator)', en: 'Bulk Generator' },
                    select_course: { ar: 'اختر الكورس', en: 'Select Course' },
                    quantity: { ar: 'عدد الأكواد', en: 'Quantity' },
                    expiry: { ar: 'تاريخ الانتهاء (اختياري)', en: 'Expiry Date (Optional)' },
                    generate: { ar: 'توليد الأكواد', en: 'Generate Codes' },
                    history: { ar: 'سجل الأكواد', en: 'Coupons History' },
                    all_courses: { ar: 'كل الكورسات', en: 'All Courses' },
                    code: { ar: 'الكود', en: 'Code' },
                    assigned_course: { ar: 'الكورس المخصص', en: 'Assigned Course' },
                    status: { ar: 'الحالة', en: 'Status' },
                    expiry_date: { ar: 'تاريخ الانتهاء', en: 'Expiry Date' },
                    actions: { ar: 'إجراءات', en: 'Actions' },
                    general_all: { ar: 'عام (كل الكورسات)', en: 'General (All Courses)' },
                    used: { ar: 'تم الاستخدام', en: 'Used' },
                    expired: { ar: 'منتهي الصلاحية', en: 'Expired' },
                    available: { ar: 'متاح', en: 'Available' },
                    no_coupons: { ar: 'لم تقم بتوليد أي أكواد بعد.', en: 'No coupons generated yet.' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            }
        }));
    });
</script>
@endsection