@extends('layouts.app')
@section('title', 'Booking #' . str_pad($booking->id, 4, '0', STR_PAD_LEFT))
@section('subheading', 'Management')
@section('heading', 'Booking #' . str_pad($booking->id, 4, '0', STR_PAD_LEFT))

@section('action')
    @if(($booking->status === 'active') && auth()->user()->isSuperAdmin())
    <a href="{{ route('bookings.edit', $booking) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-100">
        Change Date
    </a>
    @endif
    @php
        $backRoute = match(request('ref')) {
            'guest' => request('guest_id') ? route('guests.show', request('guest_id')) : route('bookings.index'),
            'room'  => request('room_id')  ? route('rooms.show',  request('room_id'))  : route('bookings.index'),
            'room_index'  => route('rooms.index'),
            'dashboard'  => route('dashboard'),
            default => route('bookings.index'),
        };
    @endphp
    <a href="{{ $backRoute }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-100">
        ← Back
    </a>
    <a href="{{ route('bookings.invoice_preview', $booking) }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        View Invoice
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto p-8 space-y-6">

    {{-- ── Success / Error flash ─────────────────────────────────── --}}
    @if(session('success'))
    <div class="bg-primary-light border-l-4 border-primary px-5 py-4">
        <p class="text-xs text-primary font-medium tracking-wide">{{ session('success') }}</p>
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-400 px-5 py-4">
        <p class="text-xs text-red-500 font-medium">{{ session('error') }}</p>
    </div>
    @endif

    {{-- ── Status badge row ─────────────────────────────────────── --}}
    <div class="flex items-center gap-3">
        @php
            $statusClass = match($booking->status) {
                'active'    => 'bg-primary-light text-primary border border-primary',
                'completed' => 'bg-stone-100 text-stone-600 border border-stone-300',
                'cancelled' => 'bg-red-50 text-red-500 border border-red-300',
                default     => 'bg-stone-100 text-stone-500 border border-stone-200',
            };
        @endphp
        <span class="text-xs tracking-widest uppercase font-medium px-3 py-1 {{ $statusClass }}">
            {{ $booking->status_label }}
        </span>

        @if($booking->check_out->isPast() && $booking->status === 'active')
        <span class="text-xs tracking-widest uppercase font-medium px-3 py-1 bg-amber-50 text-amber-600 border border-amber-300">
            Overstay
        </span>
        @endif

        <span class="text-xs text-stone-400 ml-auto">
            Created by {{ $booking->user->name }} · {{ $booking->created_at->format('d M Y, H:i') }}
        </span>
    </div>

    {{-- ── Cancellation banner ───────────────────────────────────── --}}
    @if($booking->status === 'cancelled')
    <div class="bg-red-50 border-l-4 border-red-400 px-5 py-5 space-y-2">
        <p class="text-xs tracking-widest uppercase font-medium text-red-500">Booking Cancelled</p>
        <div class="text-sm text-stone-600 space-y-1">
            <div class="flex justify-between">
                <span class="text-stone-400">Reason</span>
                <span>{{ $booking->cancellation_reason }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-400">Cancelled by</span>
                <span>{{ $booking->cancelledBy?->name ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-400">Time</span>
                <span>{{ $booking->cancelled_at?->format('d M Y, H:i') }}</span>
            </div>
            @if($booking->refund_amount > 0)
            <div class="flex justify-between pt-2 mt-2 border-t border-red-200 font-medium">
                <span class="text-stone-500">Refund to Guest</span>
                <span class="text-red-500">Rp {{ number_format($booking->refund_amount, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- ── Main grid ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-3 gap-6">

        {{-- Left col: info + payments ──────────────────────────── --}}
        <div class="col-span-2 space-y-6">

            {{-- Guest & Booking cards --}}
            <div class="grid grid-cols-2 gap-6">

                {{-- Guest --}}
                <div class="bg-white border border-stone-200">
                    <div class="px-6 py-4 border-b border-stone-100">
                        <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Guest</p>
                    </div>
                    <div class="px-6 py-5 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-stone-400">Name</span>
                            <span class="font-medium text-stone-800">{{ $booking->guest->full_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">KTP / ID</span>
                            <span class="font-mono text-stone-600">{{ $booking->guest->ktp_number ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Phone</span>
                            <span class="text-stone-600">{{ $booking->guest->phone ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Email</span>
                            <span class="text-stone-600">{{ $booking->guest->email ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Emergency</span>
                            <span class="text-stone-600">{{ $booking->guest->emergency_contact ?? '—' }}</span>
                        </div>
                        <div class="pt-2 border-t border-stone-100">
                            <a href="{{ route('guests.show', $booking->guest) }}"
                               class="text-xs text-primary hover:underline tracking-wide">View guest profile →</a>
                        </div>
                    </div>
                </div>

                {{-- Booking details --}}
                <div class="bg-white border border-stone-200">
                    <div class="px-6 py-4 border-b border-stone-100">
                        <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Stay Details</p>
                    </div>
                    <div class="px-6 py-5 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-stone-400">Room</span>
                            <span class="font-serif text-xl text-primary">{{ $booking->room->room_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Type</span>
                            <span class="text-stone-600">{{ $booking->room->roomType->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Duration</span>
                            <span class="text-stone-600">{{ $booking->duration_label }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Check-in</span>
                            <span class="text-stone-600">{{ $booking->check_in->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Check-out</span>
                            <span class="{{ $booking->check_out->isPast() && $booking->status === 'active' ? 'text-red-500 font-medium' : 'text-stone-600' }}">
                                {{ $booking->check_out->format('d M Y') }}
                            </span>
                        </div>
                        @if($booking->notes)
                        <div class="pt-2 border-t border-stone-100">
                            <p class="text-xs text-stone-400 mb-1 tracking-wide uppercase">Notes</p>
                            <p class="text-xs text-stone-500 italic">{{ $booking->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Payment summary --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Payment Summary</p>
                </div>
                <div class="px-6 py-5 space-y-5">

                    <div class="grid grid-cols-4 gap-4">
                        <div class="border border-stone-100 bg-stone-50 px-4 py-4 text-center">
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Base Price</p>
                            <p class="font-serif text-lg text-stone-700">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="border {{ $booking->discount_amount > 0 ? 'border-amber-200 bg-amber-50' : 'border-stone-100 bg-stone-50' }} px-4 py-4 text-center">
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Discount</p>
                            @if($booking->discount_amount > 0)
                                <p class="font-serif text-lg text-amber-600">
                                    − Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-amber-400 mt-0.5">{{ $booking->discount_label }}</p>
                            @else
                                <p class="font-serif text-lg text-stone-300">—</p>
                            @endif
                        </div>
                        <div class="border border-primary-light bg-primary-light px-4 py-4 text-center">
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Paid</p>
                            <p class="font-serif text-lg text-primary">
                                Rp {{ number_format($booking->total_paid, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="border {{ $booking->remaining > 0 ? 'border-red-200 bg-red-50' : 'border-primary-light bg-primary-light' }} px-4 py-4 text-center">
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Remaining</p>
                            <p class="font-serif text-lg {{ $booking->remaining > 0 ? 'text-red-500' : 'text-primary' }}">
                                Rp {{ number_format($booking->remaining, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    @if($booking->discount_amount > 0)
                    <div class="flex justify-between items-center px-1 text-sm">
                        <span class="text-stone-400 tracking-wide">Total after Discount</span>
                        <span class="font-medium text-stone-700">Rp {{ number_format($booking->final_price, 0, ',', '.') }}</span>
                    </div>
                    @endif

                    @php
                        $base = $booking->final_price > 0 ? $booking->final_price : 1;
                        $pct  = min(100, ($booking->total_paid / $base) * 100);
                    @endphp
                    <div>
                        <div class="w-full bg-stone-200 h-1.5">
                            <div class="bg-primary h-1.5 transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="text-xs text-stone-400 text-right mt-1">{{ round($pct) }}% paid</p>
                    </div>
                </div>
            </div>

            {{-- Payment history --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Payment History</p>
                </div>
                @forelse($booking->payments as $p)
                <div class="px-6 py-4 flex items-center justify-between border-b border-stone-50 last:border-0">
                    <div class="space-y-0.5">
                        @if($p->amount < 0)
                        <p class="text-xs tracking-widest uppercase font-medium text-red-500">↩ Refund</p>
                        @endif
                        <p class="text-xs text-stone-400">
                            {{ $p->payment_date->format('d M Y') }}
                            · {{ $p->method_label }}
                            @if($p->reference_number) · <span class="font-mono">{{ $p->reference_number }}</span> @endif
                        </p>
                        @if($p->notes)
                        <p class="text-xs text-stone-400 italic">{{ $p->notes }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium {{ $p->amount < 0 ? 'text-red-500' : 'text-primary' }}">
                            {{ $p->amount < 0 ? '−' : '+' }} Rp {{ number_format(abs($p->amount), 0, ',', '.') }}
                        </span>
                        @if($booking->status === 'active' && $p->amount > 0)
                        <button type="button"
                                onclick="openDeletePaymentModal({{ $p->id }}, '{{ $p->payment_date->format('d M Y') }}', '{{ number_format(abs($p->amount), 0, ',', '.') }}')"
                                class="text-xs text-stone-300 hover:text-red-400 tracking-wide uppercase">
                            Delete
                        </button>
                        {{-- Hidden form, submitted by modal --}}
                        <form id="delete-payment-form-{{ $p->id }}"
                              method="POST" action="{{ route('payments.destroy', $p) }}" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center">
                    <p class="text-xs text-stone-400 tracking-wide">No payments recorded yet.</p>
                </div>
                @endforelse
            </div>

        </div>{{-- end left col --}}

        {{-- Right col: actions ─────────────────────────────────── --}}
        <div class="col-span-1 space-y-6">

            @if($booking->status === 'active')

            {{-- Record payment --}}
            @if(!$booking->is_fully_paid)
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 bg-primary">
                    <p class="text-xs tracking-widest uppercase text-green-300">Record Payment</p>
                </div>
                <div class="px-6 py-5">
                    @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-400 px-4 py-3 mb-4">
                        @foreach($errors->all() as $error)
                            <p class="text-xs text-red-500">— {{ $error }}</p>
                        @endforeach
                    </div>
                    @endif
                    <form method="POST" action="{{ route('payments.store', $booking) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Amount (Rp) <span class="text-red-400">*</span></label>
                            <input type="number" name="amount"
                                   min="1000" max="{{ $booking->remaining }}"
                                   value="{{ old('amount', $booking->remaining) }}" required
                                   class="w-full border px-3 py-2.5 text-sm bg-white focus:outline-none
                                          {{ $errors->has('amount') ? 'border-red-400' : 'border-stone-300 focus:border-primary' }}"/>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Method</label>
                            <select name="payment_method"
                                    class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-primary appearance-none">
                                <option value="cash"     {{ old('payment_method') === 'cash'     ? 'selected' : '' }}>Cash</option>
                                <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Date <span class="text-red-400">*</span></label>
                            <input type="date" name="payment_date"
                                   value="{{ old('payment_date', today()->toDateString()) }}" required
                                   class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-primary"/>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Reference No.</label>
                            <input type="text" name="reference_number"
                                   value="{{ old('reference_number') }}"
                                   placeholder="Optional — for bank transfers"
                                   class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white placeholder-stone-300 focus:outline-none focus:border-primary"/>
                        </div>
                        <button type="submit"
                                class="w-full bg-primary text-white py-2.5 text-xs tracking-widest uppercase hover:bg-primary-dark">
                            Save Payment
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="bg-primary-light border-l-4 border-primary px-5 py-4">
                <p class="text-xs text-primary font-medium tracking-wide">Payment Complete</p>
                <p class="text-xs text-stone-500 mt-0.5">All payments have been settled.</p>
            </div>
            @endif

            {{-- Check-out --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Check-out</p>
                </div>
                <div class="px-6 py-5">
                    {{-- Hidden form, submitted by modal --}}
                    <form id="checkout-form" method="POST" action="{{ route('bookings.checkout', $booking) }}" class="hidden">
                        @csrf
                    </form>
                    @if($booking->is_fully_paid)
                    <button type="button"
                            onclick="document.getElementById('checkout-modal').classList.remove('hidden')"
                            class="w-full bg-stone-800 text-white py-2.5 text-xs tracking-widest uppercase hover:bg-stone-900">
                        Confirm Check-out
                    </button>
                    @else
                    <button type="button" disabled
                            class="w-full bg-stone-100 text-stone-400 py-2.5 text-xs tracking-widest uppercase cursor-not-allowed">
                        Settle Bill First
                    </button>
                    <p class="text-xs text-stone-400 text-center mt-2">
                        Remaining: Rp {{ number_format($booking->remaining, 0, ',', '.') }}
                    </p>
                    @endif
                </div>
            </div>

            {{-- Cancel booking --}}
            <div class="bg-white border border-red-200">
                <button type="button" onclick="toggleCancel()"
                        class="w-full px-6 py-4 text-left text-xs tracking-widest uppercase font-medium text-red-500 flex items-center justify-between hover:bg-red-50">
                    Cancel Booking
                    <span id="cancel-chevron" class="text-stone-400 text-lg leading-none">+</span>
                </button>
                <div id="cancel-section" class="hidden border-t border-red-100 px-6 py-5 space-y-4">

                    @if($booking->total_paid > 0)
                    <div class="bg-amber-50 border-l-4 border-amber-400 px-4 py-3">
                        <p class="text-xs text-amber-700 font-medium">Guest has paid Rp {{ number_format($booking->total_paid, 0, ',', '.') }}</p>
                        <p class="text-xs text-amber-600 mt-0.5">Specify a refund amount below.</p>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                                    Cancellation Reason <span class="text-red-400">*</span>
                                </label>
                                <textarea name="cancellation_reason" required rows="3"
                                          placeholder="e.g. Guest moved unexpectedly..."
                                          class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-red-400 resize-none placeholder-stone-300">{{ old('cancellation_reason') }}</textarea>
                            </div>

                            @if($booking->total_paid > 0)
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Refund Amount (Rp)</label>
                                <input type="number" name="refund_amount" id="refundAmount"
                                       value="{{ old('refund_amount', 0) }}"
                                       min="0" max="{{ $booking->total_paid }}"
                                       class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-red-400"/>
                                <p class="text-xs text-stone-400 mt-1">Max: Rp {{ number_format($booking->total_paid, 0, ',', '.') }} · Enter 0 for no refund.</p>
                            </div>
                            <div id="refundMethodWrapper">
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Refund Method</label>
                                <select name="refund_method"
                                        class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-red-400 appearance-none">
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div id="refundReferenceWrapper">
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Reference No.</label>
                                <input type="text" name="refund_reference"
                                       placeholder="Optional — for bank transfer"
                                       class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white placeholder-stone-300 focus:outline-none focus:border-red-400"/>
                            </div>
                            @else
                            <input type="hidden" name="refund_amount" value="0"/>
                            @endif

                            <button type="submit"
                                    class="w-full bg-red-500 text-white py-2.5 text-xs tracking-widest uppercase hover:bg-red-600">
                                Confirm Cancellation
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @endif {{-- end status === active --}}

        </div>{{-- end right col --}}
    </div>
</div>
@endsection

{{-- ── Check-out Modal ──────────────────────────────────────────── --}}
@if($booking->status === 'active' && $booking->is_fully_paid)
<div id="checkout-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">
        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Confirm Action</p>
            <h3 class="font-serif text-xl text-stone-800">Check-out Guest</h3>
        </div>
        <div class="px-6 py-5 space-y-2">
            <p class="text-sm text-stone-600 leading-relaxed">
                You are about to check out
                <span class="font-medium text-stone-800">{{ $booking->guest->full_name }}</span>
                from Room <span class="font-medium text-stone-800">{{ $booking->room->room_number }}</span>.
            </p>
            <p class="text-xs text-stone-400">The room will be marked as available immediately.</p>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('checkout-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <button onclick="document.getElementById('checkout-form').submit()"
                    class="flex-1 bg-stone-800 text-white py-2 text-xs tracking-widest uppercase hover:bg-stone-900">
                Check-out
            </button>
        </div>
    </div>
</div>
@endif

{{-- ── Delete Payment Modal ─────────────────────────────────────── --}}
<div id="delete-payment-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">
        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Danger Zone</p>
            <h3 class="font-serif text-xl text-stone-800">Delete Payment</h3>
        </div>
        <div class="px-6 py-5 space-y-2">
            <p class="text-sm text-stone-600 leading-relaxed">
                Delete payment of
                <span class="font-medium text-stone-800">Rp <span id="modal-payment-amount">—</span></span>
                recorded on <span class="font-medium text-stone-800" id="modal-payment-date">—</span>?
            </p>
            <p class="text-xs text-stone-400">This cannot be undone. The outstanding balance will be updated.</p>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-payment-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <button id="delete-payment-confirm"
                    class="flex-1 bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                Delete
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleCancel() {
    const section  = document.getElementById('cancel-section');
    const chevron  = document.getElementById('cancel-chevron');
    const isHidden = section.classList.contains('hidden');
    section.classList.toggle('hidden');
    chevron.textContent = isHidden ? '−' : '+';
}

// Refund field visibility
const refundInput = document.getElementById('refundAmount');
if (refundInput) {
    const methodWrapper    = document.getElementById('refundMethodWrapper');
    const referenceWrapper = document.getElementById('refundReferenceWrapper');
    function toggleRefundFields() {
        const show = parseFloat(refundInput.value) > 0;
        methodWrapper.style.display    = show ? 'block' : 'none';
        referenceWrapper.style.display = show ? 'block' : 'none';
    }
    refundInput.addEventListener('input', toggleRefundFields);
    toggleRefundFields();
}

// Delete payment modal
function openDeletePaymentModal(id, date, amount) {
    document.getElementById('modal-payment-date').textContent   = date;
    document.getElementById('modal-payment-amount').textContent = amount;
    document.getElementById('delete-payment-confirm').onclick   = () => {
        document.getElementById(`delete-payment-form-${id}`).submit();
    };
    document.getElementById('delete-payment-modal').classList.remove('hidden');
}
</script>
@endpush