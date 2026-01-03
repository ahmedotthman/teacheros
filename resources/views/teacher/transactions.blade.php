@extends('layouts.admin')
@section('title', 'Transaction Requests | طلبات الشحن')

@section('content')
<div class="p-8 font-sans" x-data="{ modalOpen: false, activeImg: null }" :dir="app()->getLocale() == 'ar' ? 'rtl' : 'ltr'">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-white mb-2">
                <i class="fa-solid fa-money-bill-transfer text-emerald-400 mx-2"></i>
                {{ __('Requests') }}
            </h1>
            <p class="text-slate-400 text-sm">{{ __('Review wallet top-up requests sent to your Vodafone Cash numbers.') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl mb-6 font-bold flex items-center gap-3">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-6 font-bold flex items-center gap-3">
            <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
        </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-slate-300">
                <thead class="text-xs text-slate-400 uppercase bg-slate-900/50">
                    <tr>
                        <th class="px-6 py-4">{{ __('Student') }}</th>
                        <th class="px-6 py-4">{{ __('Amount') }}</th>
                        <th class="px-6 py-4">{{ __('Sent To') }}</th>
                        <th class="px-6 py-4">{{ __('Receipt No') }}</th>
                        <th class="px-6 py-4">{{ __('Proof') }}</th>
                        <th class="px-6 py-4">{{ __('Date') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($requests as $req)
                        @php 
                            $details = $req->details;
                            if (is_string($details)) {
                                $details = json_decode($details);
                            } else {
                                $details = (object) $details;
                            }
                        @endphp
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4 font-bold text-white flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xs">
                                    {{ substr($req->user->name, 0, 1) }}
                                </div>
                                {{ $req->user->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-emerald-400 font-bold">{{ number_format($req->amount) }} EGP</td>
                            <td class="px-6 py-4 font-mono">{{ $details->vodafone_number_display ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-mono bg-slate-900/30 rounded px-2 py-1 inline-block">{{ $details->receipt ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if(isset($details->screenshot) && $details->screenshot)
                                    <button @click="activeImg = '{{ asset($details->screenshot) }}'; modalOpen = true" 
                                            class="text-xs text-indigo-400 hover:text-indigo-300 underline flex items-center gap-1">
                                        <i class="fa-regular fa-image"></i> {{ __('View') }}
                                    </button>
                                @else
                                    <span class="text-slate-600 text-xs italic">{{ __('No Image') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">{{ $req->created_at->diffForHumans() }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <form action="{{ route('teacher.transactions.approve', $req->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                                            <i class="fa-solid fa-check"></i> {{ __('Accept') }}
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('teacher.transactions.reject', $req->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to reject this request?') }}');">
                                        @csrf
                                        <button type="submit" class="bg-red-600/10 hover:bg-red-600 hover:text-white text-red-500 border border-red-600/20 px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-2">
                                            <i class="fa-solid fa-xmark"></i> {{ __('Reject') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500 italic">
                                <i class="fa-solid fa-inbox text-4xl mb-3 opacity-30"></i><br>
                                {{ __('No pending requests found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Image Modal -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" style="display: none;" x-transition.opacity>
        <div @click.away="modalOpen = false" class="bg-slate-900 p-2 rounded-xl max-w-2xl w-full max-h-[90vh] overflow-auto relative shadow-2xl border border-slate-700">
            <button @click="modalOpen = false" class="absolute top-4 right-4 bg-slate-800 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-500 transition-colors z-10 shadow-lg border border-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <img :src="activeImg" class="w-full h-auto rounded-lg">
        </div>
    </div>

</div>
@endsection