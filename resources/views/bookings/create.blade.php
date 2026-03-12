@extends('layouts.app')
@section('title', 'New Booking')
@section('subheading', 'Management')
@section('heading', 'New Booking')

@section('action')
    @php
        $backRoute = match(request('ref')) {
            'guest' => request('guest_id') ? route('guests.show', request('guest_id')) : route('bookings.index'),
            'room'  => request('room_id')  ? route('rooms.show',  request('room_id'))  : route('bookings.index'),
            'room_index'  => route('rooms.index'),
            default => route('bookings.index'),
        };
    @endphp
    <a href="{{ $backRoute }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-100">
        ← Back
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <form action="{{ route('bookings.store') }}" method="POST" id="booking-form">
        @csrf
        <div class="p-8">
            <div class="grid grid-cols-3 gap-6">

                <!-- Left: Form Fields -->
                <div class="col-span-2 space-y-6">

                    {{-- ── Validation error summary ── --}}
                    @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-400 px-5 py-4">
                        <p class="text-xs font-medium text-red-500 mb-2 tracking-wide uppercase">Please fix the following errors:</p>
                        <ul class="space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-xs text-red-400">— {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- ── Success message (e.g. after adding a guest) ── --}}
                    @if(session('success'))
                    <div class="bg-primary-light border-l-4 border-primary px-5 py-4">
                        <p class="text-xs text-primary font-medium">{{ session('success') }}</p>
                    </div>
                    @endif

                    <!-- ── Room ──────────────────────────────────────── -->
                    <div class="bg-white border {{ $errors->has('room_id') ? 'border-red-300' : 'border-stone-200' }}">
                        <div class="px-6 py-4 border-b {{ $errors->has('room_id') ? 'border-red-100' : 'border-stone-100' }}">
                            <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Room</p>
                        </div>
                        <div class="px-6 py-5">
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                                Select Room <span class="text-red-400">*</span>
                            </label>
                            <select name="room_id" id="room-select" onchange="updateSummary()"
                                class="w-full border px-3 py-2.5 text-sm bg-white text-stone-700 focus:outline-none appearance-none
                                       {{ $errors->has('room_id') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}">
                                <option value="">— Select a room —</option>
                                @foreach($rooms as $r)
                                <option value="{{ $r->id }}"
                                        data-type="{{ $r->roomType->name }}"
                                        data-daily="{{ $r->roomType->price_daily }}"
                                        data-weekly="{{ $r->roomType->price_weekly }}"
                                        data-monthly="{{ $r->roomType->price_monthly }}"
                                        {{ old('room_id', $selectedRoom?->id) == $r->id ? 'selected' : '' }}>
                                    Room {{ $r->room_number }} — {{ $r->roomType->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- ── Guest ─────────────────────────────────────── -->
                    <div class="bg-white border {{ $errors->has('guest_id') ? 'border-red-300' : 'border-stone-200' }}">
                        <div class="px-6 py-4 border-b {{ $errors->has('guest_id') ? 'border-red-100' : 'border-stone-100' }} flex items-center justify-between">
                            <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Guest</p>
                            <button type="button" onclick="toggleGuestModal()"
                                class="text-xs tracking-widests uppercase border border-primary text-primary px-3 py-1 hover:bg-primary-light">
                                + Add New Guest
                            </button>
                        </div>
                        <div class="px-6 py-5">
                            <div id="guest-search-section">
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                                    Search Guest <span class="text-red-400">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="guest-search"
                                           placeholder="Type name, email, or phone..."
                                           oninput="filterGuests(this.value)"
                                           autocomplete="off"
                                           class="w-full border px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none
                                                  {{ $errors->has('guest_id') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}"/>
                                    <div id="guest-dropdown"
                                         class="hidden absolute z-10 w-full bg-white border border-stone-200 border-t-0 max-h-48 overflow-y-auto shadow-sm">
                                    </div>
                                </div>

                                <input type="hidden" name="guest_id" id="guest-id"
                                       value="{{ old('guest_id', $selectedGuest?->id) }}"/>

                                {{-- Selected guest pill — shown server-side if available --}}
                                @php
                                    $oldGuestId = old('guest_id');
                                    $preGuest   = $selectedGuest
                                        ?? ($oldGuestId ? \App\Models\Guest::find($oldGuestId) : null);
                                @endphp
                                <div id="selected-guest"
                                     class="{{ $preGuest ? '' : 'hidden' }} mt-3 flex items-center justify-between bg-primary-light px-4 py-2.5">
                                    <div>
                                        <p class="text-xs font-medium text-primary" id="selected-guest-name">
                                            {{ $preGuest?->full_name }}
                                        </p>
                                        <p class="text-xs text-stone-500" id="selected-guest-meta">
                                            {{ collect([$preGuest?->email, $preGuest?->phone])->filter()->implode(' · ') }}
                                        </p>
                                    </div>
                                    <button type="button" onclick="clearGuest()"
                                            class="text-xs text-stone-400 hover:text-red-500 tracking-wide">Remove</button>
                                </div>

                                @error('guest_id')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- ── Stay Details ──────────────────────────────── -->
                    <div class="bg-white border {{ $errors->hasAny(['check_in','duration_type','duration_value']) ? 'border-red-300' : 'border-stone-200' }}">
                        <div class="px-6 py-4 border-b {{ $errors->hasAny(['check_in','duration_type','duration_value']) ? 'border-red-100' : 'border-stone-100' }}">
                            <p class="text-xs tracking-widests uppercase text-stone-500 font-medium">Stay Details</p>
                        </div>
                        <div class="px-6 py-5 grid grid-cols-3 gap-5">

                            <div>
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                                    Check-in Date <span class="text-red-400">*</span>
                                </label>
                                <input type="date" name="check_in" id="check-in"
                                       value="{{ old('check_in') }}"
                                       onchange="updateSummary()"
                                       class="w-full border px-3 py-2.5 text-sm bg-white text-stone-700 focus:outline-none
                                              {{ $errors->has('check_in') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}"/>
                                @error('check_in')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                                    Duration Type <span class="text-red-400">*</span>
                                </label>
                                <select name="duration_type" id="duration-type" onchange="updateSummary()"
                                    class="w-full border px-3 py-2.5 text-sm bg-white text-stone-700 focus:outline-none appearance-none
                                           {{ $errors->has('duration_type') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}">
                                    <option value="daily"   {{ old('duration_type', 'daily')   === 'daily'   ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly"  {{ old('duration_type')             === 'weekly'  ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('duration_type')             === 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('duration_type')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                                    Duration
                                    <span id="duration-unit-label" class="normal-case">(nights)</span>
                                    <span class="text-red-400">*</span>
                                </label>
                                <input type="number" name="duration_value" id="duration-value"
                                       value="{{ old('duration_value', 1) }}"
                                       min="1" max="365"
                                       onchange="updateSummary()" oninput="updateSummary()"
                                       class="w-full border px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none
                                              {{ $errors->has('duration_value') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}"/>
                                @error('duration_value')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Read-only unit rate display --}}
                        <div class="px-6 pb-5">
                            <div class="bg-stone-50 border border-stone-100 px-4 py-3 flex items-center justify-between">
                                <span class="text-xs tracking-widests uppercase text-stone-400">Unit Rate</span>
                                <span class="text-sm font-medium text-stone-700" id="unit-rate-display">— select a room —</span>
                            </div>
                            @error('duration_type')
                                {{-- also surfaces the "no rate configured" error here --}}
                            @enderror
                        </div>
                    </div>

                    <!-- ── Discount ───────────────────────────────────── -->
                    <div class="bg-white border {{ $errors->hasAny(['discount_type','discount_value']) ? 'border-red-300' : 'border-stone-200' }}">
                        <div class="px-6 py-4 border-b {{ $errors->hasAny(['discount_type','discount_value']) ? 'border-red-100' : 'border-stone-100' }}">
                            <p class="text-xs tracking-widests uppercase text-stone-500 font-medium">Discount</p>
                        </div>
                        <div class="px-6 py-5 grid grid-cols-2 gap-5">

                            <div>
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Discount Type</label>
                                <select name="discount_type" id="discount-type" onchange="handleDiscountType()"
                                    class="w-full border px-3 py-2.5 text-sm bg-white text-stone-700 focus:outline-none appearance-none
                                           {{ $errors->has('discount_type') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}">
                                    <option value="none"       {{ old('discount_type', 'none') === 'none'       ? 'selected' : '' }}>No Discount</option>
                                    <option value="percentage" {{ old('discount_type')         === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="fixed"      {{ old('discount_type')         === 'fixed'      ? 'selected' : '' }}>Fixed Amount (Rp)</option>
                                </select>
                                @error('discount_type')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="discount-value-wrap"
                                 class="{{ in_array(old('discount_type'), ['percentage','fixed']) ? '' : 'hidden' }}">
                                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5" id="discount-label">
                                    {{ old('discount_type') === 'percentage' ? 'Discount Percentage' : 'Discount Amount' }}
                                </label>
                                <div class="flex">
                                    <span id="discount-prefix"
                                          class="border border-r-0 border-stone-300 bg-stone-50 px-3 py-2.5 text-sm text-stone-400">
                                        {{ old('discount_type') === 'percentage' ? '%' : '$' }}
                                    </span>
                                    <input type="number" name="discount_value" id="discount-value-input"
                                           value="{{ old('discount_value') }}"
                                           placeholder="0" min="0" step="any"
                                           onchange="updateSummary()" oninput="updateSummary()"
                                           class="flex-1 border border-stone-300 px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none
                                                  {{ $errors->has('discount_value') ? 'border-red-400 focus:border-red-400' : 'border-stone-300 focus:border-primary' }}"/>
                                </div>
                                @error('discount_value')
                                    <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Show discount_value error even if field is hidden (e.g. % > 100 or fixed > total) --}}
                            @if($errors->has('discount_value') && !in_array(old('discount_type'), ['percentage','fixed']))
                            <div class="col-span-2">
                                <p class="text-xs text-red-400">{{ $errors->first('discount_value') }}</p>
                            </div>
                            @endif

                        </div>
                    </div>

                    <!-- ── Notes ─────────────────────────────────────── -->
                    <div class="bg-white border border-stone-200">
                        <div class="px-6 py-4 border-b border-stone-100">
                            <p class="text-xs tracking-widests uppercase text-stone-500 font-medium">Notes</p>
                        </div>
                        <div class="px-6 py-5">
                            <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Special Requests / Notes</label>
                            <textarea name="notes" rows="4"
                                      placeholder="e.g. VIP guest, extra pillows, high floor preference, airport transfer needed..."
                                      class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none
                                             {{ $errors->has('notes') ? 'border-red-400' : '' }}">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- ── Actions ────────────────────────────────────── -->
                    <div class="flex items-center justify-between pb-8">
                        <a href="{{ route('bookings.index') }}"
                           class="border border-stone-300 text-stone-600 px-6 py-2.5 text-xs tracking-widests uppercase hover:bg-stone-100">
                            Cancel
                        </a>
                        <button type="submit"
                                class="bg-primary text-white px-8 py-2.5 text-xs tracking-widests uppercase hover:bg-primary-dark">
                            Save Booking
                        </button>
                    </div>

                </div>

                <!-- ── Booking Summary ────────────────────────────────── -->
                <div class="col-span-1">
                    <div class="bg-white border border-stone-200 sticky top-8">
                        <div class="px-6 py-4 border-b border-stone-100 bg-primary">
                            <p class="text-xs tracking-widests uppercase text-green-300">Booking Summary</p>
                        </div>

                        <div class="px-6 py-5 border-b border-stone-100 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Room</span>
                                <span class="text-stone-700 font-medium" id="sum-room">—</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Type</span>
                                <span class="text-stone-700" id="sum-type">—</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Guest</span>
                                <span class="text-stone-700" id="sum-guest">
                                    {{ $preGuest?->full_name ?? '—' }}
                                </span>
                            </div>
                        </div>

                        <div class="px-6 py-5 border-b border-stone-100 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Check-in</span>
                                <span class="text-stone-700" id="sum-checkin">—</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Check-out</span>
                                <span class="text-stone-700" id="sum-checkout">—</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Duration</span>
                                <span class="text-stone-700" id="sum-duration">—</span>
                            </div>
                        </div>

                        <div class="px-6 py-5 border-b border-stone-100 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Unit Rate</span>
                                <span class="text-stone-700" id="sum-rate">—</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-stone-400">Subtotal</span>
                                <span class="text-stone-700" id="sum-subtotal">—</span>
                            </div>
                            <div class="flex justify-between text-xs" id="sum-discount-row" style="display:none!important">
                                <span class="text-stone-400">Discount</span>
                                <span class="text-primary" id="sum-discount">—</span>
                            </div>
                        </div>

                        <div class="px-6 py-5">
                            <div class="flex justify-between items-center">
                                <span class="text-xs tracking-widests uppercase text-stone-500">Total</span>
                                <span class="font-serif text-2xl text-stone-800" id="sum-total">—</span>
                            </div>
                        </div>

                        <div class="mx-6 mb-6 bg-primary-light border-l-4 border-primary px-4 py-3">
                            <p class="text-xs text-primary font-medium tracking-wide">Status: Active</p>
                            <p class="text-xs text-stone-500 mt-0.5">Booking will be set to active immediately upon saving.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- ── Add Guest Modal ──────────────────────────────────────────── -->
<div id="add-guest-modal" class="hidden fixed inset-0 bg-black bg-opacity-40 z-50 flex items-center justify-center">
    <div class="bg-white border border-stone-200 w-full max-w-lg">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
            <p class="font-serif text-xl text-stone-800">Add New Guest</p>
            <button type="button" onclick="toggleGuestModal()" class="text-stone-400 hover:text-stone-700 text-lg leading-none">✕</button>
        </div>
        <form action="{{ route('guests.store') }}" method="POST">
            @csrf
            {{-- Pass context so GuestController redirects back here --}}
            <input type="hidden" name="_from"    value="bookings.create"/>
            <input type="hidden" name="room_id"  value="{{ old('room_id', $selectedRoom?->id) }}"/>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Full Name <span class="text-red-400">*</span></label>
                        <input type="text" name="full_name" required placeholder="e.g. Ryo Tanaka"
                               class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary placeholder-stone-300"/>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">KTP / ID Number</label>
                        <input type="text" name="ktp_number" placeholder="e.g. 3271234567890001"
                               class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary placeholder-stone-300"/>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Phone</label>
                        <input type="text" name="phone" placeholder="+62 812 0000 0000"
                               class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary placeholder-stone-300"/>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Email</label>
                        <input type="email" name="email" placeholder="guest@example.com"
                               class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary placeholder-stone-300"/>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Nationality</label>
                        <input type="text" name="nationality" placeholder="e.g. Indonesian"
                               class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary placeholder-stone-300"/>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">Address</label>
                        <textarea name="address" rows="2" placeholder="Guest address..."
                                  class="w-full border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:border-primary resize-none placeholder-stone-300"></textarea>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-stone-100 flex justify-end gap-3">
                <button type="button" onclick="toggleGuestModal()"
                        class="border border-stone-300 text-stone-600 px-4 py-2 text-xs tracking-widests uppercase hover:bg-stone-50">Cancel</button>
                <button type="submit"
                        class="bg-primary text-white px-5 py-2 text-xs tracking-widests uppercase hover:bg-primary-dark">Save Guest</button>
            </div>
        </form>
    </div>
</div>
@endsection

@php
    $guestsJson = $guests->map(fn($g) => [
        'id'   => $g->id,
        'name' => $g->full_name,
        'meta' => collect([$g->email, $g->phone])->filter()->implode(' · '),
    ]);
@endphp

@push('scripts')
<script>
const guests    = {{ Illuminate\Support\Js::from($guestsJson) }};
const durLabels = { daily: 'nights', weekly: 'weeks', monthly: 'months' };

// ── Guest search ──────────────────────────────────────────────────
function filterGuests(val) {
    const dropdown = document.getElementById('guest-dropdown');
    if (!val.trim()) { dropdown.classList.add('hidden'); return; }

    const filtered = guests.filter(g =>
        g.name.toLowerCase().includes(val.toLowerCase()) ||
        g.meta.toLowerCase().includes(val.toLowerCase())
    );

    dropdown.innerHTML = filtered.length
        ? filtered.map(g => `
            <div class="px-4 py-2.5 text-sm hover:bg-stone-50 cursor-pointer border-b border-stone-100 last:border-0"
                 data-id="${g.id}" data-name="${g.name}" data-meta="${g.meta}"
                 onclick="selectGuest(this)">
                <p class="font-medium text-stone-700">${g.name}</p>
                <p class="text-xs text-stone-400">${g.meta}</p>
            </div>`).join('')
        : `<div class="px-4 py-3 text-xs text-stone-400 italic">No guests found. Use "+ Add New Guest" to create one.</div>`;

    dropdown.classList.remove('hidden');
}

function selectGuest(el) {
    const { id, name, meta } = el.dataset;
    document.getElementById('guest-id').value              = id;
    document.getElementById('guest-search').value          = '';
    document.getElementById('guest-dropdown').classList.add('hidden');
    document.getElementById('selected-guest-name').textContent = name;
    document.getElementById('selected-guest-meta').textContent = meta;
    document.getElementById('selected-guest').classList.remove('hidden');
    document.getElementById('sum-guest').textContent        = name;
}

function clearGuest() {
    document.getElementById('guest-id').value = '';
    document.getElementById('selected-guest').classList.add('hidden');
    document.getElementById('sum-guest').textContent = '—';
}

document.addEventListener('click', e => {
    if (!e.target.closest('#guest-search-section'))
        document.getElementById('guest-dropdown').classList.add('hidden');
});

// ── Guest modal ───────────────────────────────────────────────────
function toggleGuestModal() {
    document.getElementById('add-guest-modal').classList.toggle('hidden');
}

// ── Discount type toggle ──────────────────────────────────────────
function handleDiscountType() {
    const type   = document.getElementById('discount-type').value;
    const wrap   = document.getElementById('discount-value-wrap');
    const prefix = document.getElementById('discount-prefix');
    const label  = document.getElementById('discount-label');

    if (type === 'percentage') {
        wrap.classList.remove('hidden');
        prefix.textContent = '%';
        label.textContent  = 'Discount Percentage';
    } else if (type === 'fixed') {
        wrap.classList.remove('hidden');
        prefix.textContent = 'Rp';
        label.textContent  = 'Discount Amount';
    } else {
        wrap.classList.add('hidden');
        document.getElementById('discount-value-input').value = ''; // clear it
    }
    updateSummary();
}

// ── Duration label ────────────────────────────────────────────────
document.getElementById('duration-type').addEventListener('change', function () {
    document.getElementById('duration-unit-label').textContent = '(' + durLabels[this.value] + ')';
    updateSummary();
});

// ── Summary updater ───────────────────────────────────────────────
function updateSummary() {
    const roomSel   = document.getElementById('room-select');
    const opt       = roomSel.options[roomSel.selectedIndex];
    const durType   = document.getElementById('duration-type').value;
    const durValue  = parseInt(document.getElementById('duration-value').value) || 0;
    const checkin   = document.getElementById('check-in').value;
    const discType  = document.getElementById('discount-type').value;
    const discValue = parseFloat(document.getElementById('discount-value-input')?.value) || 0;

    const hasRoom  = opt && opt.value;
    const roomNum  = hasRoom ? opt.text.split(' — ')[0] : null;
    const roomType = hasRoom ? opt.dataset.type          : null;
    const unitRate = hasRoom ? parseFloat(opt.dataset[durType] || 0) : 0;

    document.getElementById('sum-room').textContent = roomNum  || '—';
    document.getElementById('sum-type').textContent = roomType || '—';
    document.getElementById('sum-rate').textContent = unitRate ? `${unitRate.toLocaleString()}` : '—';
    document.getElementById('unit-rate-display').textContent = unitRate
        ? `${unitRate.toLocaleString()} / ${durType.replace('ly', '')}`
        : '— select a room —';

    const fmt = d => d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    if (checkin && durValue) {
        const cin  = new Date(checkin);
        const cout = new Date(checkin);
        if      (durType === 'daily')   cout.setDate(cout.getDate() + durValue);
        else if (durType === 'weekly')  cout.setDate(cout.getDate() + durValue * 7);
        else if (durType === 'monthly') cout.setMonth(cout.getMonth() + durValue);

        document.getElementById('sum-checkin').textContent  = fmt(cin);
        document.getElementById('sum-checkout').textContent = fmt(cout);
        document.getElementById('sum-duration').textContent = `${durValue} ${durLabels[durType]}`;
    } else {
        document.getElementById('sum-checkin').textContent  = checkin ? fmt(new Date(checkin)) : '—';
        document.getElementById('sum-checkout').textContent = '—';
        document.getElementById('sum-duration').textContent = durValue ? `${durValue} ${durLabels[durType]}` : '—';
    }

    const subtotal = unitRate * durValue;
    document.getElementById('sum-subtotal').textContent = subtotal ? `${subtotal.toLocaleString()}` : '—';

    let discountAmount = 0;
    const discRow = document.getElementById('sum-discount-row');
    if (discType !== 'none' && discValue && subtotal) {
        discountAmount = discType === 'percentage'
            ? Math.round(subtotal * discValue / 100 * 100) / 100
            : Math.min(discValue, subtotal);
        document.getElementById('sum-discount').textContent = `-${discountAmount.toLocaleString()}`;
        discRow.style.removeProperty('display');
    } else {
        discRow.style.setProperty('display', 'none', 'important');
    }

    const total = subtotal - discountAmount;
    document.getElementById('sum-total').textContent = total > 0 ? `${total.toLocaleString()}` : '—';
}

// ── Init ──────────────────────────────────────────────────────────
updateSummary();
</script>
@endpush