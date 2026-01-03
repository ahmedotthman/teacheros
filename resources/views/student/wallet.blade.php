@extends('layouts.admin')
@section('title', 'Wallet | المحفظة')

@section('content')
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Orbitron:wght@700&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div x-data="walletPage" :dir="dir" :lang="locale" class="wallet-wrapper font-sans">

    <style>
        /* --- THEME --- */
        :root {
            --deep-space: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-green: #10b981;
        }

        /* Dynamic Font Selection */
        body { font-family: 'Fredoka', 'Cairo', sans-serif; }
        [lang="ar"] { font-family: 'Cairo', sans-serif; }

        .wallet-wrapper {
            min-height: 100vh;
            background-color: var(--deep-space);
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(16, 185, 129, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(99, 102, 241, 0.1) 0%, transparent 40%);
            color: white;
            padding-bottom: 4rem;
        }

        /* --- HOLOGRAPHIC CARD --- */
        .holo-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px -10px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1);
            transition: transform 0.3s ease;
        }
        
        .holo-card:hover { transform: translateY(-5px) scale(1.01); }

        .holo-card::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.1) 50%, transparent 60%);
            background-size: 200% 200%;
            animation: shine 4s infinite linear;
            pointer-events: none;
        }

        .chip {
            width: 50px; height: 35px;
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            border-radius: 6px;
            position: relative;
            opacity: 0.9;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.2);
        }
        .chip::after {
            content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: rgba(0,0,0,0.3);
        }

        /* --- GLASS PANELS --- */
        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .transaction-row {
            transition: all 0.2s;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .transaction-row:last-child { border-bottom: none; }
        .transaction-row:hover { background: rgba(255,255,255,0.05); }

        @keyframes shine { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .font-tech { font-family: 'Orbitron', sans-serif; letter-spacing: 2px; }
    </style>

    <!-- Header -->
    <div class="pt-10 pb-6 px-6 lg:px-10 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-white mb-1" x-text="t('wallet_title')"></h1>
            <p class="text-slate-400 text-sm" x-text="t('wallet_desc')"></p>
        </div>
        <div class="hidden md:block bg-slate-800/50 px-4 py-2 rounded-xl border border-slate-700">
            <span class="text-slate-400 text-xs font-bold uppercase" :class="locale === 'ar' ? 'ml-2' : 'mr-2'">ACCOUNT ID</span>
            <span class="text-white font-mono tracking-widest">#{{ str_pad(Auth::id(), 6, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- LEFT COLUMN: Card & Actions (7 cols) -->
        <div class="lg:col-span-7 space-y-8">
            
            <!-- 1. THE CARD -->
            <div class="holo-card w-full aspect-[1.586/1] md:h-64 relative p-8 flex flex-col justify-between group">
                
                <!-- Card Background Elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl translate-x-1/4 -translate-y-1/4"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4"></div>
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>

                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-infinity text-emerald-400 text-2xl"></i>
                            <span class="font-black text-white text-lg tracking-widest uppercase opacity-80">MindSparks</span>
                        </div>
                        <div class="chip mb-4"></div>
                        <div class="font-tech text-emerald-400 text-opacity-80 text-sm flex gap-4">
                            <span>••••</span> <span>••••</span> <span>••••</span> <span>{{ rand(1000, 9999) }}</span>
                        </div>
                    </div>
                    <div :class="locale === 'ar' ? 'text-left' : 'text-right'">
                        <div class="text-[10px] text-slate-400 font-bold uppercase mb-1" x-text="t('current_balance')"></div>
                        <div class="text-4xl font-black text-white font-mono tracking-tight" :class="locale === 'ar' ? 'flex flex-row-reverse justify-end gap-2' : ''">
                            {{ number_format(Auth::user()->wallet_balance, 2) }}
                            <span class="text-lg text-emerald-500">EGP</span>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 flex justify-between items-end">
                    <div>
                        <div class="text-[9px] text-slate-400 uppercase font-bold mb-0.5">Card Holder</div>
                        <div class="text-lg font-bold text-white uppercase tracking-wide">{{ Auth::user()->name }}</div>
                    </div>
                    <div class="flex flex-col items-end">
                        <div class="text-[9px] text-slate-400 uppercase font-bold mb-0.5">Valid Thru</div>
                        <div class="text-sm font-mono text-white">12/30</div>
                    </div>
                </div>
            </div>

            <!-- 2. CHARGING FORM -->
            <div class="glass-panel p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 border border-emerald-500/20">
                        <i class="fa-solid fa-bolt text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white" x-text="t('charge_balance')"></h3>
                        <p class="text-xs text-slate-400" x-text="t('charge_desc')"></p>
                    </div>
                </div>

                <!-- AVAILABLE NUMBERS LIST (Visual Only) -->
                @if($vodafoneNumbers->isNotEmpty())
                    <div class="mb-6 space-y-3">
                        <p class="text-xs font-bold text-slate-400 uppercase" x-text="t('available_numbers')"></p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($vodafoneNumbers as $vf)
                                <div class="bg-slate-800/50 border border-slate-700 p-3 rounded-xl flex justify-between items-center group">
                                    <div>
                                        <div class="text-[10px] text-emerald-500 font-bold mb-0.5">
                                            <i class="fa-solid fa-circle-user"></i> {{ $vf->user->name }}
                                        </div>
                                        <div class="text-lg font-mono font-bold text-white tracking-widest">{{ $vf->number }}</div>
                                    </div>
                                    <button onclick="navigator.clipboard.writeText('{{ $vf->number }}')" 
                                            class="w-8 h-8 bg-slate-700 hover:bg-emerald-600 rounded-lg flex items-center justify-center text-slate-300 hover:text-white transition-all"
                                            title="Copy">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('student.wallet.charge') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- NEW: Select Number Sent To -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400" x-text="t('sent_to_number')"></label>
                        <select name="vodafone_number_id" required 
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3.5 text-white font-bold focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all appearance-none">
                            <option value="" disabled selected x-text="t('select_number')"></option>
                            @foreach($vodafoneNumbers as $vf)
                                <option value="{{ $vf->id }}">{{ $vf->number }} ({{ $vf->user->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400" x-text="t('amount')"></label>
                            <div class="relative">
                                <input type="number" name="amount" required
                                       class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3.5 text-white font-bold focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all placeholder-slate-600"
                                       placeholder="0.00">
                                <span class="absolute top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500" 
                                      :class="locale === 'ar' ? 'left-4' : 'right-4'">EGP</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400" x-text="t('receipt_no')"></label>
                            <input type="text" name="receipt_number" required
                                   class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3.5 text-white font-bold focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all placeholder-slate-600"
                                   :placeholder="t('receipt_example')">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400" x-text="t('screenshot')"></label>
                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-700 border-dashed rounded-xl cursor-pointer hover:bg-slate-800/50 hover:border-emerald-500/50 transition-all group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-500 group-hover:text-emerald-400 mb-3 transition-colors"></i>
                                <p class="text-xs text-slate-400 group-hover:text-white transition-colors" x-text="t('upload_click')"></p>
                            </div>
                            <input type="file" name="screenshot" class="hidden" />
                        </label>
                    </div>

                    <button type="submit" 
                            class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-emerald-500/20 transition-all hover:-translate-y-1 active:translate-y-0 border border-emerald-400 flex items-center justify-center gap-3">
                        <span x-text="t('confirm_charge')"></span>
                        <i class="fa-solid" :class="locale === 'ar' ? 'fa-paper-plane' : 'fa-check-circle'"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT COLUMN: History (5 cols) -->
        <div class="lg:col-span-5 h-full">
            <div class="glass-panel h-full flex flex-col overflow-hidden max-h-[800px]">
                <div class="p-6 border-b border-white/5 bg-white/5 backdrop-blur-md flex justify-between items-center">
                    <h3 class="font-bold text-white text-lg" x-text="t('history')"></h3>
                    <div class="text-xs bg-slate-800 px-2 py-1 rounded text-slate-400 border border-slate-700">Recent</div>
                </div>
                
                <div class="flex-1 overflow-y-auto p-2 space-y-1 custom-scrollbar">
                    @forelse($transactions as $txn)
                        <div class="transaction-row p-4 rounded-xl flex items-center justify-between group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 
                                    {{ $txn->type == 'deposit' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                    <i class="fa-solid {{ $txn->type == 'deposit' ? 'fa-arrow-down' : 'fa-cart-shopping' }}"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-200 group-hover:text-white transition-colors"
                                       x-text="locale === 'ar' ? '{{ $txn->type == 'deposit' ? 'إيداع رصيد' : 'شراء كورس' }}' : '{{ $txn->type == 'deposit' ? 'Deposit' : 'Course Purchase' }}'">
                                    </p>
                                    <p class="text-[10px] text-slate-500 font-mono">{{ $txn->created_at->format('Y-m-d H:i') }}</p>
                                </div>
                            </div>
                            <div :class="locale === 'ar' ? 'text-left' : 'text-right'">
                                <span class="block font-black text-sm font-mono {{ $txn->type == 'deposit' ? 'text-emerald-400' : 'text-slate-300' }}">
                                    {{ $txn->type == 'deposit' ? '+' : '-' }}{{ number_format($txn->amount) }}
                                </span>
                                <span class="text-[9px] text-slate-500 font-bold uppercase">EGP</span>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center h-64 text-slate-500 opacity-50">
                            <i class="fa-solid fa-receipt text-5xl mb-4"></i>
                            <p class="text-sm" x-text="t('no_history')"></p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('walletPage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },
            
            t(key) {
                const dict = {
                    wallet_title: { ar: 'المحفظة', en: 'Wallet' },
                    wallet_desc: { ar: 'إدارة الرصيد والعمليات المالية', en: 'Manage balance and transactions' },
                    current_balance: { ar: 'الرصيد الحالي', en: 'CURRENT BALANCE' },
                    charge_balance: { ar: 'شحن الرصيد', en: 'Add Funds' },
                    charge_desc: { ar: 'اشحن محفظتك لشراء الكورسات', en: 'Top up your wallet to buy courses' },
                    vodafone_cash: { ar: 'فودافون كاش', en: 'Vodafone Cash' },
                    amount: { ar: 'المبلغ المحول', en: 'Amount Transferred' },
                    receipt_no: { ar: 'رقم العملية (من الرسالة)', en: 'Transaction ID (from SMS)' },
                    receipt_example: { ar: 'مثال: 123456789', en: 'Ex: 123456789' },
                    screenshot: { ar: 'صورة الإيصال (اختياري)', en: 'Receipt Screenshot (Optional)' },
                    upload_click: { ar: 'اضغط لرفع صورة الإيصال', en: 'Click to upload receipt image' },
                    confirm_charge: { ar: 'تأكيد عملية الشحن', en: 'Confirm Deposit' },
                    history: { ar: 'سجل العمليات', en: 'Transaction History' },
                    no_history: { ar: 'لا توجد عمليات سابقة', en: 'No transactions found' },
                    no_payment_numbers: { ar: 'لا توجد أرقام دفع متاحة حالياً', en: 'No payment numbers available currently' },
                    available_numbers: { ar: 'أرقام التحويل المتاحة', en: 'Available Transfer Numbers' },
                    sent_to_number: { ar: 'الرقم الذي قمت بالتحويل إليه', en: 'Number Transferred To' },
                    select_number: { ar: 'اختر الرقم', en: 'Select Number' }
                };
                return dict[key][this.locale] || dict[key]['ar'];
            }
        }));
    });
</script>
@endsection