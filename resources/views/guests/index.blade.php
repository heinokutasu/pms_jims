@extends('layouts.app')
@section('title', 'Guests')
@section('subheading', 'Management')
@section('heading', 'Guest Book')

@section('action')
    {{-- Search --}}
    <form method="GET" action="{{ route('guests.index') }}" class="flex gap-px">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Name, KTP, or phone…"
               class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-700 placeholder-stone-400 focus:outline-none focus:border-primary w-64">
        <button type="submit"
                class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
            Search
        </button>
        @if(request('search'))
        <a href="{{ route('guests.index') }}"
           class="border border-stone-200 px-5 py-2 text-xs tracking-widest uppercase text-stone-500 hover:bg-stone-50">
            Clear
        </a>
        @endif
    </form>

    <a href="{{ route('guests.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        + New Guest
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

    <div class="px-8 py-6">

        {{-- KPI Strip --}}
        @php
            $totalGuests  = \App\Models\Guest::count();
            $activeGuests = \App\Models\Guest::whereHas('bookings', fn($q) => $q->where('status', 'active'))->count();
            $newThisMonth = \App\Models\Guest::whereMonth('created_at', now()->month)
                                             ->whereYear('created_at', now()->year)->count();
        @endphp
        <div class="grid grid-cols-3 gap-px bg-stone-200 border border-stone-200 mb-6">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Guests</p>
                <p class="font-serif text-3xl text-stone-800">{{ $totalGuests }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Currently Staying</p>
                <p class="font-serif text-3xl text-primary">{{ $activeGuests }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">New This Month</p>
                <p class="font-serif text-3xl text-stone-800">{{ $newThisMonth }}</p>
            </div>
        </div>

        {{-- Results summary --}}
        <div class="flex items-center justify-between mb-4">
            <p class="text-xs text-stone-400">
                @if(request('search'))
                    {{ $guests->total() }} result{{ $guests->total() !== 1 ? 's' : '' }} for
                    <span class="text-stone-600 font-medium">"{{ request('search') }}"</span>
                @else
                    {{ $guests->total() }} guests total
                @endif
            </p>
            <p class="text-xs text-stone-400">
                Page {{ $guests->currentPage() }} of {{ $guests->lastPage() }}
            </p>
        </div>

        {{-- Table --}}
        <div class="border border-stone-200 bg-white">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Name</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">KTP / ID</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Phone</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Nationality</th>
                        <th class="text-center px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Bookings</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Status</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Registered</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($guests as $guest)
                    @php
                        $isActive = $guest->bookings->where('status', 'active')->isNotEmpty();
                    @endphp
                    <tr class="hover:bg-stone-50 transition-colors">
                        <td class="px-5 py-3.5">
                            <a href="{{ route('guests.show', $guest) }}"
                               class="font-medium text-stone-800 hover:text-primary">
                                {{ $guest->full_name }}
                            </a>
                            <!-- @if($guest->email)
                                <p class="text-stone-400 mt-0.5">{{ $guest->email }}</p>
                            @endif -->
                        </td>
                        <td class="px-5 py-3.5 text-stone-500 font-mono">
                            {{ $guest->ktp_number ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-stone-500">
                            {{ $guest->phone ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-stone-500">
                            {{ $guest->nationality ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-stone-700 font-medium">{{ $guest->bookings_count }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($isActive)
                                <span class="bg-primary-light text-primary text-xs px-2 py-0.5 font-medium">Staying</span>
                            @elseif($guest->bookings_count > 0)
                                <span class="bg-stone-100 text-stone-500 text-xs px-2 py-0.5 font-medium">Checked Out</span>
                            @else
                                <span class="bg-stone-100 text-stone-400 text-xs px-2 py-0.5 font-medium">New</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-stone-400">
                            {{ $guest->created_at->format('d M Y') }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('guests.show', $guest) }}"
                               class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                                View →
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <p class="text-sm text-stone-400 tracking-wide">
                                @if(request('search'))
                                    No guests found matching "{{ request('search') }}".
                                @else
                                    No guests registered yet.
                                @endif
                            </p>
                            @if(request('search'))
                            <a href="{{ route('guests.index') }}" class="text-xs text-primary hover:underline mt-2 inline-block">Clear search</a>
                            @else
                            <a href="{{ route('guests.create') }}" class="text-xs text-primary hover:underline mt-2 inline-block">Add the first guest →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($guests->hasPages())
        <div class="flex items-center justify-between mt-5">
            <p class="text-xs text-stone-400">
                Showing {{ $guests->firstItem() }}–{{ $guests->lastItem() }} of {{ $guests->total() }}
            </p>
            <div class="flex gap-px border border-stone-200">
                @if($guests->onFirstPage())
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">← Prev</span>
                @else
                    <a href="{{ $guests->previousPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">← Prev</a>
                @endif

                @foreach($guests->getUrlRange(max(1, $guests->currentPage() - 2), min($guests->lastPage(), $guests->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}"
                       class="px-4 py-1.5 text-xs {{ $page == $guests->currentPage() ? 'bg-primary text-white' : 'text-stone-500 bg-white hover:bg-stone-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($guests->hasMorePages())
                    <a href="{{ $guests->nextPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">Next →</a>
                @else
                    <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">Next →</span>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
@endsection