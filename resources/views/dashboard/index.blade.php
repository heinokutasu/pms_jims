@extends('layouts.app')
@section('title', 'Dashboard')
@section('subheading', 'Overview')
@section('heading', 'Dashboard')

@section('action')
@php
    $month  = now()->month;
    $season = match(true) {
        in_array($month, [7, 8, 12]) => ['label' => 'High',     'class' => 'bg-primary-light text-primary'],
        in_array($month, [1, 6, 9])  => ['label' => 'Shoulder', 'class' => 'bg-amber-50 text-amber-600'],
        default                      => ['label' => 'Low',      'class' => 'bg-stone-100 text-stone-500'],
    };
@endphp
<span class="{{ $season['class'] }} px-3 py-1 text-xs tracking-widest uppercase font-medium">
    Season: {{ $season['label'] }}
</span>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="px-8 py-6 space-y-6">

        {{-- ── KPI Row ──────────────────────────────────────────── --}}
        @php $totalOutstanding = $unpaidBookings->sum('remaining'); @endphp
        <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200">
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Occupancy Rate</p>
                <p class="font-serif text-4xl text-primary">
                    {{ $occupancyRate }}<span class="text-xl">%</span>
                </p>
                <p class="text-xs text-stone-400 mt-2">{{ $occupiedRooms }} of {{ $totalRooms }} rooms occupied</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widests uppercase text-stone-400 mb-3">Revenue This Month</p>
                {{-- ↓ Added "Rp" prefix for consistency --}}
                <p class="font-serif text-3xl text-stone-800">
                    Rp {{ number_format($monthIncome, 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-400 mt-2">
                    Expenses: Rp {{ number_format($monthExpenses, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Outstanding</p>
                {{-- ↓ Cached in $totalOutstanding above to avoid double iteration --}}
                <p class="font-serif text-3xl text-red-400">
                    Rp {{ number_format($totalOutstanding, 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-400 mt-2">
                    {{ $unpaidBookings->count() }} unpaid booking{{ $unpaidBookings->count() !== 1 ? 's' : '' }}
                </p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Pending Petty Cash</p>
                <p class="font-serif text-4xl {{ $pendingPettyCash > 0 ? 'text-amber-500' : 'text-stone-800' }}">
                    {{ $pendingPettyCash }}
                </p>
                <p class="text-xs text-stone-400 mt-2">Waiting for approval</p>
            </div>
        </div>

        {{-- ── Middle Grid ──────────────────────────────────────── --}}
        <div class="grid grid-cols-4 gap-6">

            {{-- Expiring Soon --}}
            <div class="col-span-2 bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Expiring Soon</p>
                    <a href="{{ route('bookings.index') }}"
                       class="text-xs text-primary hover:underline tracking-wide">View all</a>
                </div>
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-stone-100">
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Room</th>
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Check-out</th>
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($expiringBookings as $b)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-3 text-xs font-medium text-stone-700">
                                <a href="{{ route('bookings.show', [$b, 'ref' => 'dashboard']) }}" class="hover:text-primary">
                                    {{ $b->guest->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-3 text-xs text-stone-500">{{ $b->room->room_number }}</td>
                            <td class="px-6 py-3 text-xs text-stone-500">{{ $b->check_in->format('d M Y') }}</td>
                            <td class="px-6 py-3 text-xs {{ $b->check_out->isPast() ? 'text-red-500 font-medium' : 'text-stone-500' }}">
                                {{ $b->check_out->format('d M Y') }}
                            </td>
                            {{-- ↓ Fixed: use copy() to avoid mutating the Carbon instance --}}
                            <td class="px-6 py-3">
                                <span class="{{ $b->check_out->isPast() ? 'bg-red-50 text-red-500' : 'bg-amber-50 text-amber-600' }} text-xs px-2 py-0.5">
                                    {{ $b->check_out->copy()->diffForHumans() }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-xs text-stone-400">
                                No bookings expiring soon.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Unpaid Bookings --}}
            <div class="col-span-2 bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Unpaid Bookings</p>
                    <a href="{{ route('bookings.index', ['status' => 'active']) }}"
                       class="text-xs text-primary hover:underline tracking-wide">View all</a>
                </div>
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-stone-100">
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                            <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-medium">Room</th>
                            <th class="px-6 py-3 text-right text-xs tracking-widest uppercase text-stone-400 font-medium">Total</th>
                            <th class="px-6 py-3 text-right text-xs tracking-widest uppercase text-stone-400 font-medium">Remaining</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($unpaidBookings as $b)
                        <tr class="hover:bg-stone-50">
                            <td class="px-6 py-3 text-xs font-medium text-stone-700">
                                <a href="{{ route('bookings.show', $b) }}" class="hover:text-primary">
                                    {{ $b->guest->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-3 text-xs text-stone-500">{{ $b->room->room_number }}</td>
                            <td class="px-6 py-3 text-xs text-stone-500 text-right whitespace-nowrap">
                                Rp {{ number_format($b->final_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-right whitespace-nowrap">
                                <span class="bg-red-50 text-red-500 text-xs px-2 py-0.5">
                                    Rp {{ number_format($b->remaining, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-xs text-stone-400">
                                All bookings are paid.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- ── Bottom Grid ──────────────────────────────────────── --}}
        <div class="grid grid-cols-3 gap-6">

            {{-- Room Grid --}}
            {{-- ↓ Room query should come from controller — pass $rooms from DashboardController --}}
            <div class="col-span-2 bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Room Overview</p>
                    <div class="flex gap-4 text-xs text-stone-400">
                        <span class="flex items-center gap-1.5">
                            <span class="inline-block w-2.5 h-2.5 bg-primary"></span>Available
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="inline-block w-2.5 h-2.5 bg-red-400"></span>Occupied
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="inline-block w-2.5 h-2.5 bg-amber-400"></span>Maintenance
                        </span>
                    </div>
                </div>
                <div class="px-6 py-5">
                    {{-- ↓ Removed duplicate nested div with duplicate id --}}
                    <div class="flex gap-1.5 flex-wrap">
                        @foreach($rooms as $room)
                            <span
                               title="Room {{ $room->room_number }} — {{ $room->roomType->name }}"
                               class="w-9 h-9 flex items-center justify-center text-white text-xs font-mono
                                   {{ $room->status === 'available'   ? 'bg-primary' :
                                     ($room->status === 'occupied'    ? 'bg-red-400'  : 'bg-amber-400') }}
                                   hover:opacity-80 transition-opacity">
                                {{ $room->room_number }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Room Status --}}
            <div class="col-span-1 bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Room Status</p>
                    <span class="text-xs text-stone-400">{{ $totalRooms }} total</span>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-stone-500">Available</span>
                            <span class="font-medium text-stone-700">{{ $availableRooms }}</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1">
                            <div class="bg-primary h-1"
                                 style="width:{{ $totalRooms > 0 ? round(($availableRooms / $totalRooms) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-stone-500">Occupied</span>
                            <span class="font-medium text-stone-700">{{ $occupiedRooms }}</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1">
                            <div class="bg-red-400 h-1"
                                 style="width:{{ $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-stone-500">Maintenance</span>
                            <span class="font-medium text-stone-700">{{ $maintenanceRooms }}</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1">
                            <div class="bg-amber-400 h-1"
                                 style="width:{{ $totalRooms > 0 ? round(($maintenanceRooms / $totalRooms) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-5">
                    <div class="grid grid-cols-3 gap-px bg-stone-100 border border-stone-100">
                        @foreach($roomTypes as $type)
                        <div class="bg-white p-3 text-center">
                            <p class="text-xs text-stone-400">{{ $type->name }}</p>
                            <p class="font-serif text-lg text-stone-700">{{ $type->rooms_count }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection