@extends('layouts.app')
@section('title', 'Room ' . $room->room_number)
@section('subheading', 'Rooms')
@section('heading', 'Room ' . $room->room_number)

@section('action')
    <a href="{{ route('rooms.index') }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
    @if(auth()->user()->isSuperAdmin())
    <a href="{{ route('rooms.edit', $room) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        Edit Room
    </a>
    @endif
    @if(!$room->bookings()->exists())
    <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
            class="border border-red-300 text-red-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-red-50">
        Delete
    </button>
    @endif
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

    @php
        $statusColor = match($room->status) {
            'available'   => ['badge' => 'bg-primary-light text-primary',  'dot' => 'bg-primary'],
            'occupied'    => ['badge' => 'bg-red-50 text-red-500',         'dot' => 'bg-red-400'],
            'maintenance' => ['badge' => 'bg-amber-50 text-amber-600',     'dot' => 'bg-amber-400'],
            default       => ['badge' => 'bg-stone-100 text-stone-500',    'dot' => 'bg-stone-400'],
        };
        $statusLabel = match($room->status) {
            'available'   => 'Available',
            'occupied'    => 'Occupied',
            'maintenance' => 'Maintenance',
            default       => ucfirst($room->status),
        };

        $activeBooking = $room->bookings->where('status', 'active')->first();
        $completedBookings = $room->bookings->where('status', 'completed')->sortByDesc('check_out');
        $allBookings = $room->bookings->sortByDesc('check_in');

        $totalRevenue  = $room->bookings->where('status', '!=', 'cancelled')
                              ->flatMap->payments->where('amount', '>', 0)->sum('amount');
        $totalBookings = $room->bookings->count();
        $totalDays     = $room->bookings->where('status', 'completed')->sum(function($b) {
            return \Carbon\Carbon::parse($b->check_in)->diffInDays($b->check_out);
        });
    @endphp

    <div class="px-8 py-6 grid grid-cols-3 gap-6">

        {{-- ── Left Column: Room Info ──────────────────────────── --}}
        <div class="col-span-1 space-y-4">

            {{-- Status Card --}}
            <div class="bg-white border border-stone-200">
                <div class="bg-primary px-6 py-6">
                    <p class="text-xs tracking-widest uppercase text-green-300 mb-1">{{ $room->roomType->name }}</p>
                    <p class="font-serif text-4xl text-white mb-3">{{ $room->room_number }}</p>
                    <span class="{{ $statusColor['badge'] }} text-xs px-2 py-0.5 font-medium inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 {{ $statusColor['dot'] }} inline-block"></span>
                        {{ $statusLabel }}
                    </span>
                </div>
                <div class="px-6 py-5 space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Room Type</span>
                        <span class="text-stone-700 font-medium">{{ $room->roomType->name }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Status</span>
                        <span class="text-stone-700">{{ $statusLabel }}</span>
                    </div>
                    @if($room->notes)
                    <div class="pt-2 border-t border-stone-100">
                        <p class="text-xs text-stone-400 mb-1">Notes</p>
                        <p class="text-xs text-stone-600 leading-relaxed">{{ $room->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Pricing Card --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Pricing</p>
                </div>
                <div class="px-6 py-5 space-y-3">
                    @if($room->roomType->price_daily)
                    <div class="flex justify-between items-end text-xs">
                        <span class="text-stone-400">Daily Rate</span>
                        <div class="text-right">
                            <p class="font-serif text-lg text-stone-800">Rp {{ number_format($room->roomType->price_daily, 0, ',', '.') }}</p>
                            <p class="text-stone-400">/ day</p>
                        </div>
                    </div>
                    @endif
                    @if($room->roomType->price_weekly)
                    <div class="flex justify-between items-end text-xs border-t border-stone-100 pt-3">
                        <span class="text-stone-400">Weekly Rate</span>
                        <div class="text-right">
                            <p class="font-serif text-lg text-stone-800">Rp {{ number_format($room->roomType->price_weekly, 0, ',', '.') }}</p>
                            <p class="text-stone-400">/ week</p>
                        </div>
                    </div>
                    @endif
                    <div class="flex justify-between items-end text-xs border-t border-stone-100 pt-3">
                        <span class="text-stone-400">Monthly Rate</span>
                        <div class="text-right">
                            <p class="font-serif text-xl text-primary">Rp {{ number_format($room->roomType->price_monthly, 0, ',', '.') }}</p>
                            <p class="text-stone-400">/ month</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Card --}}
            <div class="grid grid-cols-2 gap-px bg-stone-200 border border-stone-200">
                <div class="bg-white px-4 py-4 text-center">
                    <p class="font-serif text-2xl text-stone-800">{{ $totalBookings }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">Total Stays</p>
                </div>
                <div class="bg-white px-4 py-4 text-center">
                    <p class="font-serif text-2xl text-stone-800">{{ $totalDays }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">Days Occupied</p>
                </div>
                <div class="col-span-2 bg-white px-4 py-4 text-center border-t border-stone-200">
                    <p class="font-serif text-xl text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">Total Revenue</p>
                </div>
            </div>

        </div>

        {{-- ── Right Column: Guest & History ───────────────────── --}}
        <div class="col-span-2 space-y-6">

            {{-- Active Guest --}}
            @if($activeBooking)
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Current Guest</p>
                    <span class="bg-primary-light text-primary text-xs px-2 py-0.5 font-medium">Active</span>
                </div>
                <div class="px-6 py-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-serif text-2xl text-stone-800 mb-1">
                                <a href="{{ route('guests.show', $activeBooking->guest) }}" class="hover:text-primary">
                                    {{ $activeBooking->guest->full_name }}
                                </a>
                            </p>
                            @if($activeBooking->guest->phone)
                                <p class="text-xs text-stone-400">{{ $activeBooking->guest->phone }}</p>
                            @endif
                        </div>
                        <a href="{{ route('bookings.show', $activeBooking) }}"
                           class="text-xs text-primary hover:underline tracking-widest uppercase">
                            View Booking →
                        </a>
                    </div>
                    <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200 mt-5">
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">Check-in</p>
                            <p class="text-xs font-medium text-stone-700">{{ $activeBooking->check_in->format('d M Y') }}</p>
                        </div>
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">Check-out</p>
                            <p class="text-xs font-medium {{ $activeBooking->check_out->isPast() ? 'text-red-500' : 'text-stone-700' }}">
                                {{ $activeBooking->check_out->format('d M Y') }}
                                @if($activeBooking->check_out->isPast()) (Overdue) @endif
                            </p>
                        </div>
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">Duration</p>
                            <p class="text-xs font-medium text-stone-700">{{ $activeBooking->duration_label }}</p>
                        </div>
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">Remaining</p>
                            @if($activeBooking->is_fully_paid)
                                <p class="text-xs font-medium text-primary">Fully Paid</p>
                            @else
                                <p class="text-xs font-medium text-red-500">Rp {{ number_format($activeBooking->remaining, 0, ',', '.') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-white border border-stone-200 px-6 py-8 text-center">
                <p class="text-stone-400 text-sm">
                    @if($room->status === 'maintenance')
                        Room is under maintenance.
                    @else
                        No active guest. Room is available for booking.
                    @endif
                </p>
                @if($room->status === 'available')
                <a href="{{ route('bookings.create', ['room_id' => $room->id, 'ref' => 'room']) }}"
                   class="inline-block mt-3 bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    + New Booking
                </a>
                @endif
            </div>
            @endif

            {{-- Booking History --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Booking History</p>
                    <span class="text-xs text-stone-400">{{ $allBookings->count() }} total</span>
                </div>
                @if($allBookings->isNotEmpty())
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-stone-100 bg-stone-50">
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Check-in</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Check-out</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Duration</th>
                            <th class="px-5 py-3 text-right tracking-widest uppercase text-stone-400 font-medium">Total</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($allBookings as $b)
                        @php
                            $bBadge = match($b->status) {
                                'active'    => 'bg-primary-light text-primary',
                                'completed' => 'bg-stone-100 text-stone-500',
                                'cancelled' => 'bg-red-50 text-red-500',
                                default     => 'bg-stone-100 text-stone-500',
                            };
                        @endphp
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3 font-medium text-stone-700">
                                <a href="{{ route('guests.show', $b->guest) }}" class="hover:text-primary">
                                    {{ $b->guest->full_name }}
                                </a>
                            </td>
                            <td class="px-5 py-3 text-stone-500 whitespace-nowrap">{{ $b->check_in->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-stone-500 whitespace-nowrap">{{ $b->check_out->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-stone-500">{{ $b->duration_label }}</td>
                            <td class="px-5 py-3 text-right font-medium text-stone-700 whitespace-nowrap">
                                Rp {{ number_format($b->final_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="{{ $bBadge }} text-xs px-2 py-0.5 font-medium">
                                    {{ $b->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('bookings.show', $b) }}"
                                   class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                                    View →
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-stone-400">No booking history for this room.</p>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

{{-- ── Delete Modal ─────────────────────────────────────────────── --}}
@if(!$room->bookings()->exists())
<div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">
        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Danger Zone</p>
            <h3 class="font-serif text-xl text-stone-800">Delete Room {{ $room->room_number }}</h3>
        </div>
        <div class="px-6 py-5">
            <p class="text-sm text-stone-600 leading-relaxed">
                Are you sure you want to delete Room
                <span class="font-medium text-stone-800">{{ $room->room_number }}</span>?
                This cannot be undone.
            </p>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Delete Room
                </button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection