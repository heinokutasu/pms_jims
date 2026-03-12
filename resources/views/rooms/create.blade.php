@extends('layouts.app')
@section('title', 'Add Room')
@section('subheading', 'Rooms')
@section('heading', 'Add Room')

@section('action')
    <a href="{{ route('rooms.index') }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-xl px-8 py-6">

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

        <form method="POST" action="{{ route('rooms.store') }}">
            @csrf

            <div class="bg-white border border-stone-200 mb-4">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Room Details</p>
                </div>
                <div class="px-6 py-5 space-y-4">

                    {{-- Room Number --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Room Number <span class="text-red-400">*</span>
                        </label>
                        <input type="text"
                               name="room_number"
                               value="{{ old('room_number') }}"
                               placeholder="e.g. 101, A2, Deluxe-1"
                               class="w-full border {{ $errors->has('room_number') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
                        @error('room_number')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Room Type --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Room Type <span class="text-red-400">*</span>
                        </label>
                        <select name="room_type_id"
                                id="room_type_select"
                                onchange="updatePricePreview(this)"
                                class="w-full border {{ $errors->has('room_type_id') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                            <option value="">— Select type —</option>
                            @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}"
                                    data-daily="{{ $type->price_daily }}"
                                    data-weekly="{{ $type->price_weekly }}"
                                    data-monthly="{{ $type->price_monthly }}"
                                    {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror

                        {{-- Price preview --}}
                        <div id="price-preview" class="hidden mt-3 grid grid-cols-3 gap-px bg-stone-200 border border-stone-200">
                            <div class="bg-stone-50 px-3 py-2 text-center">
                                <p class="text-xs text-stone-400 mb-0.5">Daily</p>
                                <p class="text-xs font-medium text-stone-700" id="preview-daily">—</p>
                            </div>
                            <div class="bg-stone-50 px-3 py-2 text-center">
                                <p class="text-xs text-stone-400 mb-0.5">Weekly</p>
                                <p class="text-xs font-medium text-stone-700" id="preview-weekly">—</p>
                            </div>
                            <div class="bg-stone-50 px-3 py-2 text-center">
                                <p class="text-xs text-stone-400 mb-0.5">Monthly</p>
                                <p class="text-xs font-medium text-primary" id="preview-monthly">—</p>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Initial Status <span class="text-red-400">*</span>
                        </label>
                        <div class="flex gap-px border border-stone-200">
                            @foreach(['available' => 'Available', 'maintenance' => 'Maintenance'] as $val => $lbl)
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="status" value="{{ $val }}"
                                       {{ old('status', 'available') === $val ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="text-center px-4 py-2 text-xs tracking-widest uppercase
                                            peer-checked:{{ $val === 'available' ? 'bg-primary text-white' : 'bg-amber-400 text-white' }}
                                            text-stone-500 bg-white hover:bg-stone-50 transition-colors">
                                    {{ $lbl }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('status')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-stone-400 mt-1.5">
                            New rooms cannot be created as Occupied — create a booking after adding the room.
                        </p>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Notes</label>
                        <textarea name="notes"
                                  rows="3"
                                  placeholder="Internal notes, e.g. floor, view, special features…"
                                  class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Add Room
                </button>
                <a href="{{ route('rooms.index') }}"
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
function formatRp(val) {
    if (!val) return '—';
    return 'Rp ' + parseInt(val).toLocaleString('id-ID');
}

function updatePricePreview(select) {
    const opt = select.options[select.selectedIndex];
    const preview = document.getElementById('price-preview');
    if (!opt || !opt.value) {
        preview.classList.add('hidden');
        return;
    }
    document.getElementById('preview-daily').textContent   = formatRp(opt.dataset.daily);
    document.getElementById('preview-weekly').textContent  = formatRp(opt.dataset.weekly);
    document.getElementById('preview-monthly').textContent = formatRp(opt.dataset.monthly);
    preview.classList.remove('hidden');
}

// Init on page load if old value is set (after validation failure)
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('room_type_select');
    if (select.value) updatePricePreview(select);
});
</script>
@endpush