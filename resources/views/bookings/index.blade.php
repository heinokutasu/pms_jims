@extends('layouts.app')
@section('title', 'Bookings')
@section('subheading', 'Management')
@section('heading', 'Bookings')

@section('action')
    <a href="{{ route('bookings.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        + New Booking
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mx-8 mt-6 bg-primary-light border-l-4 border-primary px-5 py-3 text-xs text-primary font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mx-8 mt-6 bg-red-50 border-l-4 border-red-400 px-5 py-3 text-xs text-red-600 font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="px-8 py-6 space-y-6">

        {{-- KPI Strip — always counts full dataset, not paginated page --}}
        @php
            $allBookings  = \App\Models\Booking::all();
            $kpiActive    = $allBookings->where('status', 'active')->count();
            $kpiCompleted = $allBookings->where('status', 'completed')->count();
            $kpiCancelled = $allBookings->where('status', 'cancelled')->count();
        @endphp
        <div class="grid grid-cols-3 gap-px bg-stone-200 border border-stone-200">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Active</p>
                <p class="font-serif text-3xl text-primary">{{ $kpiActive }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Completed</p>
                <p class="font-serif text-3xl text-stone-800">{{ $kpiCompleted }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Cancelled</p>
                <p class="font-serif text-3xl text-red-400">{{ $kpiCancelled }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('bookings.index') }}"
              class="bg-white border border-stone-200 px-6 py-4 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Search</label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Guest name or room…"
                       class="border border-stone-200 px-3 py-2 text-xs bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary w-52">
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Status</label>
                <select name="status"
                        class="border border-stone-200 px-3 py-2 text-xs bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none w-36">
                    <option value="">All</option>
                    <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Check-in From</label>
                <input type="date"
                       name="check_in_from"
                       value="{{ request('check_in_from') }}"
                       class="border border-stone-200 px-3 py-2 text-xs bg-white text-stone-700 focus:outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Check-in To</label>
                <input type="date"
                       name="check_in_to"
                       value="{{ request('check_in_to') }}"
                       class="border border-stone-200 px-3 py-2 text-xs bg-white text-stone-700 focus:outline-none focus:border-primary">
            </div>
            <div class="flex gap-2 ml-auto">
                <button type="submit"
                        class="bg-primary text-white px-4 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'check_in_from', 'check_in_to']))
                <a href="{{ route('bookings.index') }}"
                   class="border border-stone-200 text-stone-500 px-4 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Reset
                </a>
                @endif
            </div>
        </form>

        {{-- Results bar --}}
        <div class="flex items-center justify-between">
            <p class="text-xs text-stone-400">
                {{ $bookings->total() }} booking{{ $bookings->total() !== 1 ? 's' : '' }}
                @if(request()->hasAny(['search', 'status', 'check_in_from', 'check_in_to']))
                    matching filters
                @endif
            </p>
            <p class="text-xs text-stone-400">Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</p>
        </div>

        {{-- Table --}}
        <div class="border border-stone-200 bg-white">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Room</th>
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Check-in</th>
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Check-out</th>
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Duration</th>
                        <th class="px-5 py-3 text-right text-xs tracking-widest uppercase text-stone-400 font-medium">Total</th>
                        <th class="px-5 py-3 text-right text-xs tracking-widest uppercase text-stone-400 font-medium">Paid</th>
                        <th class="px-5 py-3 text-right text-xs tracking-widest uppercase text-stone-400 font-medium">Remaining</th>
                        <th class="px-5 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($bookings as $b)
                    <tr class="hover:bg-stone-50 transition-colors">
                        {{-- Room --}}
                        <td class="px-5 py-3.5 font-medium text-stone-700">
                            {{ $b->room->room_number }}
                        </td>

                        {{-- Guest --}}
                        <td class="px-5 py-3.5">
                            <a href="{{ route('guests.show', [$b->guest, 'ref' => 'bookings']) }}"
                               class="font-medium text-stone-800 hover:text-primary">
                                {{ $b->guest->full_name }}
                            </a>
                        </td>

                        {{-- Check-in --}}
                        <td class="px-5 py-3.5 text-stone-500 whitespace-nowrap">
                            {{ $b->check_in->format('d M Y') }}
                        </td>

                        {{-- Check-out — red if overdue and still active --}}
                        <td class="px-5 py-3.5 whitespace-nowrap
                            {{ $b->check_out->isPast() && $b->status === 'active' ? 'text-red-500 font-medium' : 'text-stone-500' }}">
                            {{ $b->check_out->format('d M Y') }}
                            @if($b->check_out->isPast() && $b->status === 'active')
                                <span class="text-red-400 ml-1">(!)</span>
                            @endif
                        </td>

                        {{-- Duration --}}
                        <td class="px-5 py-3.5 text-stone-500">
                            {{ $b->duration_label }}
                        </td>

                        {{-- Total --}}
                        <td class="px-5 py-3.5 text-right text-stone-700 font-medium whitespace-nowrap">
                            Rp {{ number_format($b->final_price, 0, ',', '.') }}
                        </td>

                        {{-- Paid --}}
                        <td class="px-5 py-3.5 text-right text-primary font-medium whitespace-nowrap">
                            Rp {{ number_format($b->total_paid, 0, ',', '.') }}
                        </td>

                        {{-- Remaining --}}
                        <td class="px-5 py-3.5 text-right whitespace-nowrap font-medium">
                            @if($b->status === 'cancelled')
                                <span class="text-stone-300">—</span>
                            @elseif($b->is_fully_paid)
                                <span class="text-primary">Paid</span>
                            @else
                                <span class="text-red-400">Rp {{ number_format($b->remaining, 0, ',', '.') }}</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-3.5">
                            <span class="text-xs px-2 py-0.5 font-medium
                                {{ $b->status === 'active'    ? 'bg-primary-light text-primary' :
                                   ($b->status === 'completed' ? 'bg-stone-100 text-stone-500'  :
                                                                  'bg-red-50 text-red-500') }}">
                                {{ $b->status_label }}
                            </span>
                        </td>

                        {{-- Action --}}
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('bookings.show', $b) }}"
                               class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                                View →
                            </a>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="px-5 py-16 text-center">
                            <p class="text-sm text-stone-400 tracking-wide">
                                @if(request()->hasAny(['search', 'status', 'check_in_from', 'check_in_to']))
                                    No bookings match the current filters.
                                @else
                                    No bookings yet.
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'status', 'check_in_from', 'check_in_to']))
                                <a href="{{ route('bookings.index') }}"
                                   class="text-xs text-primary hover:underline mt-2 inline-block">Clear filters</a>
                            @else
                                <a href="{{ route('bookings.create') }}"
                                   class="text-xs text-primary hover:underline mt-2 inline-block">Create first booking →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($bookings->hasPages())
        <div class="flex items-center justify-between">
            <p class="text-xs text-stone-400">
                Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }}
            </p>
            <div class="flex gap-px border border-stone-200">
                @if($bookings->onFirstPage())
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">← Prev</span>
                @else
                    <a href="{{ $bookings->previousPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">← Prev</a>
                @endif

                @foreach($bookings->getUrlRange(max(1, $bookings->currentPage() - 2), min($bookings->lastPage(), $bookings->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}"
                       class="px-4 py-1.5 text-xs {{ $page == $bookings->currentPage() ? 'bg-primary text-white' : 'text-stone-500 bg-white hover:bg-stone-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($bookings->hasMorePages())
                    <a href="{{ $bookings->nextPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">Next →</a>
                @else
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">Next →</span>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
@endsection