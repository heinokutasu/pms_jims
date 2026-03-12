@extends('layouts.app')
@section('title', 'Rooms')
@section('subheading', 'Management')
@section('heading', 'Rooms')

@section('action')
    {{-- Filter tabs --}}
    <div class="flex gap-px border border-stone-200">
        @php
            $filters = ['all' => 'All', 'occupied' => 'Occupied', 'available' => 'Available', 'maintenance' => 'Maintenance'];
            $current = request('status', 'all');
        @endphp
        @foreach($filters as $value => $label)
        <a href="{{ route('rooms.index', array_merge(request()->except('status'), $value !== 'all' ? ['status' => $value] : [])) }}"
           class="px-5 py-2 text-xs tracking-widest uppercase {{ $current === $value ? 'bg-primary text-white' : 'bg-white text-stone-500 hover:bg-stone-50' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Room type filter --}}
    <select onchange="window.location = this.value"
            class="border border-stone-200 px-5 py-2 text-xs bg-white text-stone-600 focus:outline-none focus:border-primary appearance-none">
        <option value="{{ route('rooms.index', request()->except('room_type_id')) }}">All Types</option>
        @foreach($roomTypes as $rt)
        <option value="{{ route('rooms.index', array_merge(request()->except('room_type_id'), ['room_type_id' => $rt->id])) }}"
                {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>
            {{ $rt->name }}
        </option>
        @endforeach
    </select>

    @if(auth()->user()->isSuperAdmin())
    <a href="{{ route('rooms.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        + New Room
    </a>
    @endif
@endsection

@section('content')
<div class="flex-1 flex overflow-hidden">

    {{-- ── Room Grid ───────────────────────────────────────────── --}}
    <div class="flex-1 overflow-y-auto p-8" id="grid-area">

        {{-- Legend + count --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex gap-5 text-xs text-stone-400">
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 bg-red-400"></span>Occupied</span>
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 bg-primary"></span>Available</span>
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 bg-amber-400"></span>Maintenance</span>
            </div>
            <p class="text-xs text-stone-400">{{ $rooms->count() }} rooms shown</p>
        </div>

        {{-- KPI Strip --}}
        @php
            $allRooms     = \App\Models\Room::all();
            $kpiOccupied  = $allRooms->where('status', 'occupied')->count();
            $kpiAvailable = $allRooms->where('status', 'available')->count();
            $kpiOther     = $allRooms->where('status', 'maintenance')->count();
        @endphp
        <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200 mb-6">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total</p>
                <p class="font-serif text-3xl text-stone-800">{{ $allRooms->count() }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Occupied</p>
                <p class="font-serif text-3xl text-red-400">{{ $kpiOccupied }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Available</p>
                <p class="font-serif text-3xl text-primary">{{ $kpiAvailable }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Maintenance</p>
                <p class="font-serif text-3xl text-amber-500">{{ $kpiOther }}</p>
            </div>
        </div>

        {{-- Room Type Groups --}}
        @php
            $byType = $rooms->groupBy(fn($r) => $r->roomType->name)->sortKeys();
        @endphp

        <div class="space-y-6">
            @forelse($byType as $typeName => $typeRooms)
            <div>
                <div class="flex items-center gap-4 mb-3">
                    <span class="text-xs tracking-widest uppercase text-stone-400 font-medium">{{ $typeName }}</span>
                    <div class="flex-1 border-t border-stone-200"></div>
                    <span class="text-xs text-stone-400">{{ $typeRooms->count() }} room{{ $typeRooms->count() !== 1 ? 's' : '' }}</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($typeRooms->sortBy('room_number') as $room)
                    @php
                        $colorClass = match($room->status) {
                            'occupied'    => 'bg-red-400 hover:bg-red-500',
                            'available'   => 'bg-primary hover:bg-primary-dark',
                            'maintenance' => 'bg-amber-400 hover:bg-amber-500',
                            default       => 'bg-stone-300',
                        };
                    @endphp
                    <div id="room-box-{{ $room->room_number }}"
                         onclick="openPane('{{ $room->room_number }}')"
                         class="{{ $colorClass }} w-14 h-12 flex flex-col items-center justify-center text-white text-xs font-mono cursor-pointer select-none">
                        <span class="font-medium leading-tight">{{ $room->room_number }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="py-16 text-center">
                <p class="text-sm text-stone-400 tracking-wide">No rooms match the current filter.</p>
                <a href="{{ route('rooms.index') }}" class="text-xs text-primary hover:underline mt-2 inline-block">Clear filters</a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ── Right Pane ──────────────────────────────────────────── --}}
    <div id="room-pane"
         class="w-80 border-l border-stone-200 bg-white flex flex-col flex-shrink-0"
         style="transform: translateX(100%); transition: transform 200ms ease;">

        {{-- Pane Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-stone-100 bg-primary flex-shrink-0">
            <div>
                <p class="text-xs tracking-widest uppercase text-green-300">Room</p>
                <p class="font-serif text-2xl text-white" id="pane-room-number">—</p>
            </div>
            <button onclick="closePane()" class="text-green-300 hover:text-white text-lg leading-none">✕</button>
        </div>

        {{-- Pane Body --}}
        <div class="flex-1 overflow-y-auto">

            {{-- Room Info --}}
            <div class="px-6 py-5 border-b border-stone-100">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Room Info</p>
                <div class="space-y-2.5">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Type</span>
                        <span class="text-stone-700 font-medium" id="pane-type">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Room No.</span>
                        <span class="text-stone-700" id="pane-room-no">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Rate / Night</span>
                        <span class="text-stone-700 font-medium" id="pane-rate">—</span>
                    </div>
                    <div class="flex justify-between text-xs items-center">
                        <span class="text-stone-400">Status</span>
                        <span id="pane-status-badge">—</span>
                    </div>
                </div>
            </div>

            {{-- Guest / Booking Info (occupied) --}}
            <div class="px-6 py-5 border-b border-stone-100 hidden" id="pane-guest-section">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Current Guest</p>
                <div class="space-y-2.5">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Name</span>
                        <span class="text-stone-700 font-medium" id="pane-guest-name">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Booking</span>
                        <span class="text-stone-700" id="pane-booking-no">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Check-in</span>
                        <span class="text-stone-700" id="pane-checkin">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Check-out</span>
                        <span class="text-stone-700" id="pane-checkout">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Duration</span>
                        <span class="text-stone-700" id="pane-duration">—</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Total</span>
                        <span class="text-stone-700 font-medium" id="pane-total">—</span>
                    </div>
                </div>

                {{-- Stay progress bar --}}
                <div class="mt-4">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-stone-400">Stay Progress</span>
                        <span class="text-stone-600 font-medium" id="pane-progress-label">—</span>
                    </div>
                    <div class="w-full bg-stone-100 h-1.5">
                        <div class="bg-primary h-1.5 transition-all duration-300" id="pane-progress-bar" style="width:0%"></div>
                    </div>
                    <p class="text-xs text-stone-400 mt-1" id="pane-days-left">—</p>
                </div>
            </div>

            {{-- Empty state (non-occupied) --}}
            <div class="px-6 py-5 border-b border-stone-100 hidden" id="pane-empty-guest">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Guest</p>
                <p class="text-xs text-stone-400 italic" id="pane-empty-msg">—</p>
            </div>

            {{-- Notes --}}
            <div class="px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Notes</p>
                <p class="text-xs text-stone-500 leading-relaxed" id="pane-notes">—</p>
            </div>

        </div>

        {{-- Pane Actions --}}
        <div class="flex-shrink-0 px-6 py-4 border-t border-stone-100 space-y-2">
            <a href="#" id="pane-view-booking"
               class="hidden block w-full text-center bg-primary text-white py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                View Booking
            </a>
            <a href="#" id="pane-action-btn"
               class="block w-full text-center border border-stone-300 text-stone-600 py-2 text-xs tracking-widests uppercase hover:bg-stone-50">
                New Booking
            </a>
            <a href="#" id="pane-details-btn"
                class="block w-full text-center border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Details →
            </a>
        </div>

    </div>
</div>
@endsection

@php
$roomsJson = $rooms->mapWithKeys(function ($room) {
    $booking  = $room->activeBooking;
    $guest    = $booking?->guest;
    $progress = 0;
    $daysLeft = null;
    $duration = null;

    if ($booking) {
        $checkIn   = \Carbon\Carbon::parse($booking->check_in);
        $checkOut  = \Carbon\Carbon::parse($booking->check_out);
        $total     = $checkIn->diffInDays($checkOut);
        
        // Use signed diff — negative means check-in hasn't happened yet
        $elapsed   = (int) now()->diffInDays($checkIn, false) * -1;
        $elapsed   = max(0, min($elapsed, $total)); // clamp between 0 and total
        
        $remaining = max(0, (int) now()->diffInDays($checkOut, false));
        $progress  = $total > 0 ? round(($elapsed / $total) * 100) : 0;
        
        $daysLeft  = $elapsed === 0
            ? 'Checking in today'
            : ($remaining === 0
                ? 'Checking out today'
                : ($remaining . ' day' . ($remaining !== 1 ? 's' : '') . ' left'));
        $duration  = $booking->duration_label ?? ($total . ' nights');
    }

    return [
        (string) $room->room_number => [
            'id'        => $room->id,
            'roomNo'    => (string) $room->room_number,
            'type'      => $room->roomType->name,
            'rate'      => 'Rp ' . number_format($room->roomType->price_daily, 0, ',', '.'),
            'status'    => $room->status,
            'notes'     => $room->notes ?? '',
            'bookingId' => $booking?->id,
            'bookingNo' => $booking ? '#' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) : null,
            'guest'     => $guest?->full_name,
            'checkIn'   => $booking?->check_in?->format('d M Y'),
            'checkOut'  => $booking?->check_out?->format('d M Y'),
            'duration'  => $duration,
            'total'     => $booking ? 'Rp ' . number_format($booking->final_price, 0, ',', '.') : null,
            'progress'  => $progress,
            'daysLeft'  => $daysLeft,
        ]
    ];
});
@endphp

@push('scripts')
<script>
const roomData = {{ Illuminate\Support\Js::from($roomsJson) }};

const statusBadge = {
    occupied:    'bg-red-50 text-red-500',
    available:   'bg-primary-light text-primary',
    maintenance: 'bg-amber-50 text-amber-600',
};

const emptyMessages = {
    available:   'Room is vacant and ready for check-in.',
    maintenance: 'Room is out of service for maintenance.',
};

let selectedRoom = null;

function openPane(num) {
    const d = roomData[String(num)];
    if (!d) return;
    selectedRoom = num;

    // Highlight selected box
    document.querySelectorAll('[id^="room-box-"]').forEach(b => b.style.outline = '');
    const box = document.getElementById(`room-box-${num}`);
    if (box) box.style.outline = '3px solid #1c1917';

    // Room info
    document.getElementById('pane-room-number').textContent = num;
    document.getElementById('pane-room-no').textContent     = d.roomNo;
    document.getElementById('pane-type').textContent        = d.type;
    document.getElementById('pane-rate').textContent        = d.rate + ' / night';
    document.getElementById('pane-notes').textContent       = d.notes || 'No notes.';

    // Status badge
    const label = d.status.charAt(0).toUpperCase() + d.status.slice(1);
    document.getElementById('pane-status-badge').innerHTML =
        `<span class="${statusBadge[d.status] ?? 'bg-stone-100 text-stone-500'} text-xs px-2 py-0.5 tracking-wide font-medium">${label}</span>`;

    // Guest vs empty
    const guestSection = document.getElementById('pane-guest-section');
    const emptySection = document.getElementById('pane-empty-guest');
    const viewBtn      = document.getElementById('pane-view-booking');
    const actionBtn    = document.getElementById('pane-action-btn');

    if (d.status === 'occupied' && d.guest) {
        guestSection.classList.remove('hidden');
        emptySection.classList.add('hidden');

        document.getElementById('pane-guest-name').textContent     = d.guest;
        document.getElementById('pane-booking-no').textContent     = d.bookingNo;
        document.getElementById('pane-checkin').textContent        = d.checkIn;
        document.getElementById('pane-checkout').textContent       = d.checkOut;
        document.getElementById('pane-duration').textContent       = d.duration;
        document.getElementById('pane-total').textContent          = d.total;
        document.getElementById('pane-progress-label').textContent = `${d.progress}% complete`;
        document.getElementById('pane-progress-bar').style.width   = d.progress + '%';
        document.getElementById('pane-days-left').textContent      = d.daysLeft;

        viewBtn.classList.remove('hidden');
        viewBtn.href   = `/bookings/${d.bookingId}?ref=room_index`;
        actionBtn.textContent = 'Edit Booking';
        actionBtn.href = `/bookings/${d.bookingId}/edit?ref=room_index`;
    } else {
        guestSection.classList.add('hidden');
        emptySection.classList.remove('hidden');
        document.getElementById('pane-empty-msg').textContent = emptyMessages[d.status] ?? '—';

        viewBtn.classList.add('hidden');
        if (d.status === 'available') {
            actionBtn.textContent = 'New Booking';
            actionBtn.href = `/bookings/create?room_id=${d.id}&ref=room_index`;
        } else {
            actionBtn.textContent = 'Update Status';
            actionBtn.href        = `/rooms/${d.id}/edit`;
        }
    }
    document.getElementById('pane-details-btn').href = `/rooms/${d.id}`;

    document.getElementById('room-pane').style.transform = 'translateX(0)';
}

function closePane() {
    selectedRoom = null;
    document.querySelectorAll('[id^="room-box-"]').forEach(b => b.style.outline = '');
    document.getElementById('room-pane').style.transform = 'translateX(100%)';
}
</script>
@endpush