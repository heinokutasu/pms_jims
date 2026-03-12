@extends('layouts.app')
@section('title', $guest->full_name)
@section('subheading', 'Guest Book')
@section('heading', $guest->full_name)

@section('action')
    @php
        $backRoute = match(request('ref')) {
            'bookings' => route('bookings.index'),
            default => route('guests.index'),
        };
    @endphp
    <a href="{{ $backRoute }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
    <a href="{{ route('guests.edit', $guest) }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        Edit Guest
    </a>
    @if($guest->bookings->isEmpty())
    <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
            class="border border-red-300 text-red-500 px-4 py-1.5 text-xs tracking-widest uppercase hover:bg-red-50">
        Delete Guest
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

    @php
        $bookings      = $guest->bookings->sortByDesc('check_in');
        $activeBooking = $bookings->firstWhere('status', 'active');
        $totalSpent    = $guest->bookings->where('status', '!=', 'cancelled')->sum('final_price');
        $totalPaid     = $guest->bookings->where('status', '!=', 'cancelled')->flatMap->payments->sum('amount');
        $outstanding   = max(0, $totalSpent - $totalPaid);
    @endphp

    <div class="px-8 py-6 grid grid-cols-3 gap-6">

        {{-- ── Left Column: Guest Info ─────────────────────────── --}}
        <div class="col-span-1 space-y-4">

            {{-- Profile card --}}
            <div class="bg-white border border-stone-200">
                <div class="bg-primary px-6 py-5">
                    <p class="text-xs tracking-widest uppercase text-green-300 mb-1">Guest Profile</p>
                    <p class="font-serif text-2xl text-white leading-tight">{{ $guest->full_name }}</p>
                    @if($activeBooking)
                        <span class="inline-block mt-2 bg-primary-dark text-green-300 text-xs px-2 py-0.5 font-medium tracking-wide">
                            Currently Staying
                        </span>
                    @endif
                </div>
                <div class="px-6 py-5 space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">KTP / ID</span>
                        <span class="text-stone-700 font-mono font-medium">{{ $guest->ktp_number ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Nationality</span>
                        <span class="text-stone-700">{{ $guest->nationality ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Phone</span>
                        <span class="text-stone-700">{{ $guest->phone ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Email</span>
                        <span class="text-stone-700">{{ $guest->email ?? '—' }}</span>
                    </div>
                    @if($guest->address)
                    <div class="pt-2 border-t border-stone-100">
                        <p class="text-xs text-stone-400 mb-1">Address</p>
                        <p class="text-xs text-stone-600 leading-relaxed">{{ $guest->address }}</p>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-stone-100 flex justify-between text-xs">
                        <span class="text-stone-400">Registered</span>
                        <span class="text-stone-500">{{ $guest->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Stay stats --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Stay Summary</p>
                </div>
                <div class="divide-y divide-stone-100">
                    <div class="px-6 py-3 flex justify-between text-xs">
                        <span class="text-stone-400">Total Bookings</span>
                        <span class="text-stone-700 font-medium">{{ $bookings->count() }}</span>
                    </div>
                    <div class="px-6 py-3 flex justify-between text-xs">
                        <span class="text-stone-400">Total Charged</span>
                        <span class="text-stone-700 font-medium">Rp {{ number_format($totalSpent, 0, ',', '.') }}</span>
                    </div>
                    <div class="px-6 py-3 flex justify-between text-xs">
                        <span class="text-stone-400">Total Paid</span>
                        <span class="text-primary font-medium">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                    </div>
                    @if($outstanding > 0)
                    <div class="px-6 py-3 flex justify-between text-xs">
                        <span class="text-stone-400">Outstanding</span>
                        <span class="text-red-500 font-medium">Rp {{ number_format($outstanding, 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Active booking quick card --}}
            @if($activeBooking)
            <div class="bg-primary-light border border-primary border-opacity-30">
                <div class="px-6 py-4 border-b border-primary border-opacity-20">
                    <p class="text-xs tracking-widest uppercase text-primary font-medium">Active Stay</p>
                </div>
                <div class="px-6 py-4 space-y-2.5">
                    <div class="flex justify-between text-xs">
                        <span class="text-primary text-opacity-70">Room</span>
                        <span class="text-primary font-medium">
                            {{ $activeBooking->room->room_number }} — {{ $activeBooking->room->roomType->name }}
                        </span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-primary text-opacity-70">Check-in</span>
                        <span class="text-primary">{{ $activeBooking->check_in->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-primary text-opacity-70">Check-out</span>
                        <span class="text-primary">{{ $activeBooking->check_out->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-primary text-opacity-70">Duration</span>
                        <span class="text-primary">{{ $activeBooking->duration_label }}</span>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('bookings.show', $activeBooking) }}"
                           class="block w-full text-center bg-primary text-white py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                            View Booking
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Right Column: Booking History ───────────────────── --}}
        <div class="col-span-2 space-y-4">

            <div class="flex items-center justify-between">
                <p class="text-xs tracking-widest uppercase text-stone-400">Booking History</p>
                <a href="{{ route('bookings.create', ['guest_id' => $guest->id, 'ref' => 'guest']) }}"
                   class="bg-primary text-white px-4 py-1.5 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    + New Booking
                </a>
            </div>

            @forelse($bookings as $booking)
            @php
                $paid      = $booking->status === 'cancelled' ? 0 : $booking->payments->sum('amount');
                $remaining = $booking->status === 'cancelled' ? 0 : max(0, $booking->final_price - $paid);
                $isPaid    = $booking->status === 'cancelled' || $remaining <= 0;
                $statusColor = match($booking->status) {
                    'active'    => 'bg-primary-light text-primary',
                    'checked_out' => 'bg-stone-100 text-stone-500',
                    'cancelled' => 'bg-red-50 text-red-400',
                    default     => 'bg-stone-100 text-stone-500',
                };
            @endphp
            <div class="bg-white border border-stone-200">

                {{-- Booking header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-stone-100">
                    <div class="flex items-center gap-4">
                        <p class="font-serif text-lg text-stone-800">
                            Room {{ $booking->room->room_number }}
                        </p>
                        <span class="text-xs text-stone-400">{{ $booking->room->roomType->name }}</span>
                        <span class="{{ $statusColor }} text-xs px-2 py-0.5 font-medium">
                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </span>
                        @if(!$isPaid && $booking->status !== 'cancelled')
                            <span class="bg-amber-50 text-amber-600 text-xs px-2 py-0.5 font-medium">Unpaid</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-stone-400">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                            View →
                        </a>
                    </div>
                </div>

                {{-- Booking details --}}
                <div class="grid grid-cols-2 gap-px bg-stone-100">

                    {{-- Stay info --}}
                    <div class="bg-white px-6 py-4 space-y-2">
                        <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Stay Details</p>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">Check-in</span>
                            <span class="text-stone-700">{{ $booking->check_in->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">Check-out</span>
                            <span class="text-stone-700">{{ $booking->check_out->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">Duration</span>
                            <span class="text-stone-700">{{ $booking->duration_label }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">Base Price</span>
                            <span class="text-stone-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        @if($booking->discount_amount > 0)
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">Discount</span>
                            <span class="text-primary">− Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-xs pt-2 border-t border-stone-100">
                            <span class="text-stone-500 font-medium">Total</span>
                            <span class="text-stone-800 font-medium">Rp {{ number_format($booking->final_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Payment summary + history --}}
                    <div class="bg-white px-6 py-4">
                        <p class="text-xs tracking-widests uppercase text-stone-400 mb-3">Payments</p>

                        @if($booking->payments->isEmpty())
                            <p class="text-xs text-stone-400 italic">No payments recorded.</p>
                        @else
                        <div class="space-y-2 mb-3">
                            @foreach($booking->payments->sortBy('payment_date') as $payment)
                            <div class="flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-stone-600">{{ $payment->payment_date->format('d M Y') }}</span>
                                    <span class="text-stone-400 ml-2">{{ ucfirst($payment->payment_method) }}</span>
                                    @if($payment->reference_number)
                                        <span class="text-stone-300 ml-1 font-mono">· {{ $payment->reference_number }}</span>
                                    @endif
                                </div>
                                <span class="{{ $payment->amount < 0 ? 'text-red-400' : 'text-primary' }} font-medium">
                                    {{ $payment->amount < 0 ? '−' : '+' }}
                                    Rp {{ number_format(abs($payment->amount), 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        {{-- Payment progress bar --}}
                        @php
                            $pct = $booking->final_price > 0
                                ? min(100, round(($paid / $booking->final_price) * 100))
                                : 100;
                        @endphp
                        <div class="w-full bg-stone-100 h-1 mb-2">
                            <div class="bg-primary h-1" style="width: {{ $pct }}%"></div>
                        </div>
                        @endif

                        {{-- Totals --}}
                        <div class="pt-2 border-t border-stone-100 space-y-1.5">
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Paid</span>
                                <span class="text-primary font-medium">Rp {{ number_format($paid, 0, ',', '.') }}</span>
                            </div>
                            @if($remaining > 0)
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Remaining</span>
                                <span class="text-red-500 font-medium">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                            </div>
                            @else
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Status</span>
                                <span class="text-primary font-medium">Fully Paid</span>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Booking notes --}}
                @if($booking->notes)
                <div class="px-6 py-3 border-t border-stone-100 bg-stone-50">
                    <p class="text-xs text-stone-400"><span class="uppercase tracking-widest">Note:</span> {{ $booking->notes }}</p>
                </div>
                @endif

            </div>
            @empty
            <div class="bg-white border border-stone-200 py-16 text-center">
                <p class="text-sm text-stone-400 tracking-wide">No booking history for this guest.</p>
                <a href="{{ route('bookings.create', ['guest_id' => $guest->id]) }}"
                   class="text-xs text-primary hover:underline mt-2 inline-block">Create first booking →</a>
            </div>
            @endforelse

        </div>
    </div>
</div>

{{-- ── Delete Confirmation Modal ───────────────────────────────── --}}
<div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

    {{-- Dialog --}}
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Warning</p>
            <h3 class="font-serif text-xl text-stone-800">Delete Guest</h3>
        </div>

        <div class="px-6 py-5">
            <p class="text-sm text-stone-600 leading-relaxed">
                Are you sure you want to delete <span class="font-medium text-stone-800">{{ $guest->full_name }}</span>?
                This action cannot be undone.
            </p>
        </div>

        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('guests.destroy', $guest) }}" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Delete
                </button>
            </form>
        </div>

    </div>
</div>
@endsection