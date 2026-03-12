@extends('layouts.app')
@section('title', 'Payments')
@section('subheading', 'Finance')
@section('heading', 'Payment History')

@section('action')
    {{-- Search --}}
    <form method="GET" action="{{ route('payments.index') }}" class="flex gap-1" id="filter-form">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Guest name or room…"
               class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-700 placeholder-stone-400 focus:outline-none focus:border-primary w-52">

        {{-- Method filter --}}
        <select name="method"
                onchange="document.getElementById('filter-form').submit()"
                class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-600 focus:outline-none focus:border-primary appearance-none">
            <option value="">All Methods</option>
            <option value="cash"     {{ request('method') === 'cash'     ? 'selected' : '' }}>Cash</option>
            <option value="transfer" {{ request('method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
        </select>

        {{-- Date range --}}
        <input type="date"
               name="from"
               value="{{ request('from') }}"
               class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-600 focus:outline-none focus:border-primary">
        <input type="date"
               name="to"
               value="{{ request('to') }}"
               class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-600 focus:outline-none focus:border-primary">

        <button type="submit"
                class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
            Filter
        </button>

        <a href="{{ route('payments.index') }}"
           class="border border-stone-200 px-5 py-2 text-xs tracking-widest uppercase text-stone-500 hover:bg-stone-50">
            Reset
        </a>
    </form>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mx-8 mt-6 bg-primary-light border-l-4 border-primary px-5 py-3 text-xs text-primary font-medium">
        {{ session('success') }}
    </div>
    @endif

    <div class="px-8 py-6">

        {{-- KPI Strip --}}
        @php
            $totalRevenue = \App\Models\Payment::where('amount', '>', 0)->sum('amount');
            $totalRefunds = abs(\App\Models\Payment::where('amount', '<', 0)->sum('amount'));
            $netRevenue   = $totalRevenue - $totalRefunds;
            $todayTotal   = \App\Models\Payment::whereDate('payment_date', today())->sum('amount');
        @endphp
        <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200 mb-6">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Net Revenue</p>
                <p class="font-serif text-2xl text-stone-800">Rp {{ number_format($netRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Received</p>
                <p class="font-serif text-2xl text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Refunds</p>
                <p class="font-serif text-2xl text-red-400">Rp {{ number_format($totalRefunds, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Today</p>
                <p class="font-serif text-2xl {{ $todayTotal >= 0 ? 'text-stone-800' : 'text-red-400' }}">
                    Rp {{ number_format($todayTotal, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Results bar --}}
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <p class="text-xs text-stone-400">
                    {{ $payments->total() }} transaction{{ $payments->total() !== 1 ? 's' : '' }}
                    @if(request()->hasAny(['search', 'method', 'from', 'to']))
                        matching filters
                    @endif
                </p>
                @if(request()->hasAny(['search', 'method', 'from', 'to']))
                <span class="text-xs text-stone-400">·</span>
                <p class="text-xs text-stone-600 font-medium">
                    Filtered total: Rp {{ number_format($totalFiltered, 0, ',', '.') }}
                </p>
                @endif
            </div>
            <p class="text-xs text-stone-400">Page {{ $payments->currentPage() }} of {{ $payments->lastPage() }}</p>
        </div>

        {{-- Table --}}
        <div class="border border-stone-200 bg-white">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Date</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Room</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Booking</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Method</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Reference</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Recorded By</th>
                        <th class="text-right px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-stone-50 transition-colors">

                        {{-- Date --}}
                        <td class="px-5 py-3.5 text-stone-500 whitespace-nowrap">
                            {{ $payment->payment_date->format('d M Y') }}
                        </td>

                        {{-- Guest --}}
                        <td class="px-5 py-3.5">
                            @if($payment->booking?->guest)
                                <a href="{{ route('guests.show', $payment->booking->guest) }}"
                                   class="font-medium text-stone-800 hover:text-primary">
                                    {{ $payment->booking->guest->full_name }}
                                </a>
                            @else
                                <span class="text-stone-400">—</span>
                            @endif
                        </td>

                        {{-- Room --}}
                        <td class="px-5 py-3.5 text-stone-500">
                            @if($payment->booking?->room)
                                {{ $payment->booking->room->room_number }}
                            @else
                                <span class="text-stone-300">—</span>
                            @endif
                        </td>

                        {{-- Booking --}}
                        <td class="px-5 py-3.5">
                            @if($payment->booking)
                                <a href="{{ route('bookings.show', $payment->booking) }}"
                                   class="text-stone-400 hover:text-primary tracking-widest uppercase">
                                    #{{ str_pad($payment->booking->id, 4, '0', STR_PAD_LEFT) }}
                                </a>
                            @else
                                <span class="text-stone-300">—</span>
                            @endif
                        </td>

                        {{-- Method --}}
                        <td class="px-5 py-3.5">
                            <span class="{{ $payment->payment_method === 'cash' ? 'bg-stone-100 text-stone-600' : 'bg-blue-50 text-blue-600' }} text-xs px-2 py-0.5 font-medium">
                                {{ ucfirst($payment->payment_method) }}
                            </span>
                        </td>

                        {{-- Reference --}}
                        <td class="px-5 py-3.5 font-mono text-stone-400">
                            {{ $payment->reference_number ?? '—' }}
                        </td>

                        {{-- Recorded by --}}
                        <td class="px-5 py-3.5 text-stone-400">
                            {{ $payment->user?->name ?? '—' }}
                        </td>

                        {{-- Amount --}}
                        <td class="px-5 py-3.5 text-right font-medium whitespace-nowrap
                            {{ $payment->amount < 0 ? 'text-red-500' : 'text-primary' }}">
                            {{ $payment->amount < 0 ? '−' : '+' }}
                            Rp {{ number_format(abs($payment->amount), 0, ',', '.') }}
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <p class="text-sm text-stone-400 tracking-wide">
                                @if(request()->hasAny(['search', 'method', 'from', 'to']))
                                    No payments match the current filters.
                                @else
                                    No payments recorded yet.
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'method', 'from', 'to']))
                            <a href="{{ route('payments.index') }}"
                               class="text-xs text-primary hover:underline mt-2 inline-block">Clear filters</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                {{-- Table footer total --}}
                @if($payments->isNotEmpty())
                <tfoot>
                    <tr class="border-t-2 border-stone-200 bg-stone-50">
                        <td colspan="7" class="px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                            Page Total
                        </td>
                        <td class="px-5 py-3 text-right text-xs font-medium
                            {{ $payments->sum('amount') < 0 ? 'text-red-500' : 'text-stone-800' }}">
                            @php $pageTotal = $payments->sum('amount'); @endphp
                            {{ $pageTotal < 0 ? '−' : '+' }}
                            Rp {{ number_format(abs($pageTotal), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        {{-- Pagination --}}
        @if($payments->hasPages())
        <div class="flex items-center justify-between mt-5">
            <p class="text-xs text-stone-400">
                Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }}
            </p>
            <div class="flex gap-px border border-stone-200">
                @if($payments->onFirstPage())
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">← Prev</span>
                @else
                    <a href="{{ $payments->previousPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">← Prev</a>
                @endif

                @foreach($payments->getUrlRange(max(1, $payments->currentPage() - 2), min($payments->lastPage(), $payments->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}"
                       class="px-4 py-1.5 text-xs {{ $page == $payments->currentPage() ? 'bg-primary text-white' : 'text-stone-500 bg-white hover:bg-stone-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($payments->hasMorePages())
                    <a href="{{ $payments->nextPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">Next →</a>
                @else
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">Next →</span>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
@endsection