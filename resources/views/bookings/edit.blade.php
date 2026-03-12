@extends('layouts.app')
@section('title', 'Edit Booking')
@section('subheading', 'Management')
@section('heading', 'Edit Booking')

@section('action')
    @php
        $backRoute = match(request('ref')) {
            'room_index' => route('rooms.index'),
            default => route('bookings.index'),
        };
    @endphp
    <a href="{{ $backRoute }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-2xl px-8 py-6">

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-400 px-5 py-4 mb-6">
            <p class="text-xs font-medium text-red-600 tracking-widest uppercase mb-2">Please fix the following errors</p>
            <ul class="text-xs text-red-500 space-y-1">
                @foreach($errors->all() as $error)
                    <li>— {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 px-5 py-3 mb-6 text-xs text-red-600 font-medium">
            {{ session('error') }}
        </div>
        @endif

        {{-- Booking summary banner --}}
        <div class="bg-white border border-stone-200 mb-4 px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-0.5">Editing Booking</p>
                <p class="font-serif text-xl text-stone-800">{{ $booking->guest->full_name }}</p>
                <p class="text-xs text-stone-400 mt-0.5">
                    Room {{ $booking->room->room_number }} · {{ $booking->room->roomType->name }}
                </p>
            </div>
            <div class="text-right">
                <span class="bg-primary-light text-primary text-xs px-2 py-0.5 font-medium">Active</span>
                <p class="text-xs text-stone-400 mt-1">
                    #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                </p>
            </div>
        </div>

        {{-- Warning --}}
        <div class="bg-amber-50 border-l-4 border-amber-400 px-5 py-3 mb-6">
            <p class="text-xs text-amber-700 font-medium">
                ⚠ Editing will recalculate the total price based on the new duration and the room's current rates.
                Existing payments are not affected.
            </p>
        </div>

        <form method="POST" action="{{ route('bookings.update', $booking) }}" id="edit-form">
            @csrf
            @method('PUT')

            {{-- Dates & Duration --}}
            <div class="bg-white border border-stone-200 mb-4">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Dates & Duration</p>
                </div>
                <div class="px-6 py-5 space-y-4">

                    {{-- Check-in --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Check-in Date <span class="text-red-400">*</span>
                        </label>
                        <input type="date"
                               name="check_in"
                               id="check_in"
                               value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}"
                               oninput="recalculate()"
                               class="w-full border {{ $errors->has('check_in') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 focus:outline-none focus:border-primary">
                        @error('check_in')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Duration type + value --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                                Duration Type <span class="text-red-400">*</span>
                            </label>
                            <select name="duration_type"
                                    id="duration_type"
                                    onchange="recalculate()"
                                    class="w-full border {{ $errors->has('duration_type') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                                <option value="daily"   {{ old('duration_type', $booking->duration_type) === 'daily'   ? 'selected' : '' }}>Daily</option>
                                <option value="weekly"  {{ old('duration_type', $booking->duration_type) === 'weekly'  ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('duration_type', $booking->duration_type) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                            </select>
                            @error('duration_type')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                                Duration Value <span class="text-red-400">*</span>
                            </label>
                            <input type="number"
                                   name="duration_value"
                                   id="duration_value"
                                   value="{{ old('duration_value', $booking->duration_value) }}"
                                   min="1"
                                   oninput="recalculate()"
                                   class="w-full border {{ $errors->has('duration_value') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 focus:outline-none focus:border-primary">
                            @error('duration_value')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Computed check-out preview --}}
                    <div class="grid grid-cols-2 gap-px bg-stone-200 border border-stone-200">
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">Check-out (calculated)</p>
                            <p class="text-xs font-medium text-stone-700" id="preview-checkout">
                                {{ $booking->check_out->format('d M Y') }}
                            </p>
                        </div>
                        <div class="bg-stone-50 px-4 py-3">
                            <p class="text-xs text-stone-400 mb-0.5">New Total Price</p>
                            <p class="font-serif text-xl text-stone-800" id="preview-total">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Discount --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Discount</label>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <select name="discount_type"
                                        id="discount_type"
                                        onchange="recalculate()"
                                        class="w-full border {{ $errors->has('discount_type') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                                    <option value="none"       {{ old('discount_type', $booking->discount_type) === 'none'       ? 'selected' : '' }}>No Discount</option>
                                    <option value="percentage" {{ old('discount_type', $booking->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="fixed"      {{ old('discount_type', $booking->discount_type) === 'fixed'      ? 'selected' : '' }}>Fixed (Rp)</option>
                                </select>
                                @error('discount_type')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div id="discount-value-wrapper" class="{{ old('discount_type', $booking->discount_type) === 'none' ? 'invisible' : '' }}">
                                <input type="number"
                                    name="discount_value"
                                    id="discount_value"
                                    value="{{ old('discount_value', $booking->discount_value) }}"
                                    min="0"
                                    placeholder="0"
                                    oninput="recalculate()"
                                    class="w-full border {{ $errors->has('discount_value') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 focus:outline-none focus:border-primary">
                                @error('discount_value')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white border border-stone-200 mb-6">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Notes</p>
                </div>
                <div class="px-6 py-5">
                    <textarea name="notes"
                              rows="3"
                              placeholder="Internal notes about this booking…"
                              class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none">{{ old('notes', $booking->notes) }}</textarea>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Save Changes
                </button>
                <a href="{{ route('bookings.show', $booking) }}"
                   class="border border-stone-300 text-stone-600 px-6 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Room type pricing from the server
const prices = {
    daily:   {{ $booking->room->roomType->price_daily   ?? 0 }},
    weekly:  {{ $booking->room->roomType->price_weekly  ?? 0 }},
    monthly: {{ $booking->room->roomType->price_monthly ?? 0 }},
};

// Discount info to apply to preview
const discountType  = '{{ $booking->discount_type }}';
const discountValue = {{ $booking->discount_value ?? 0 }};

function addDuration(dateStr, type, value) {
    const d = new Date(dateStr);
    if (type === 'daily')   d.setDate(d.getDate() + value);
    if (type === 'weekly')  d.setDate(d.getDate() + value * 7);
    if (type === 'monthly') d.setMonth(d.getMonth() + value);
    return d;
}

function formatDate(d) {
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function formatRp(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}

function recalculate() {
    const checkIn     = document.getElementById('check_in').value;
    const durType     = document.getElementById('duration_type').value;
    const durVal      = parseInt(document.getElementById('duration_value').value) || 0;
    const discType    = document.getElementById('discount_type').value;
    const discVal     = parseFloat(document.getElementById('discount_value').value) || 0;

    if (!checkIn || durVal < 1) return;

    const checkOut   = addDuration(checkIn, durType, durVal);
    const unitPrice  = prices[durType] || 0;
    let   totalPrice = unitPrice * durVal;

    let discountAmount = 0;
    if (discType === 'percentage') {
        discountAmount = totalPrice * (discVal / 100);
    } else if (discType === 'fixed') {
        discountAmount = Math.min(discVal, totalPrice);
    }

    const finalPrice = totalPrice - discountAmount;
    document.getElementById('preview-checkout').textContent = formatDate(checkOut);
    document.getElementById('preview-total').textContent    = formatRp(finalPrice);

    // Show/hide discount value input
    const wrapper = document.getElementById('discount-value-wrapper');
    wrapper.classList.toggle('invisible', discType === 'none');
}

// Init on load
recalculate();
</script>
@endpush