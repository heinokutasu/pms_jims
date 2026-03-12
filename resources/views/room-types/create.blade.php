@extends('layouts.app')
@section('title', 'Add Room Type')
@section('subheading', 'Room Types')
@section('heading', 'Add Room Type')

@section('action')
    <a href="{{ route('room-types.index') }}"
       class="border border-stone-200 text-stone-500 px-5 py-2 text-xs tracking-widest uppercase hover:border-stone-400 transition-colors">
        ← Back
    </a>
@endsection

@section('content')
<div class="overflow-y-auto p-8 flex-1">
    <div class="max-w-2xl">

        <form method="POST" action="{{ route('room-types.store') }}">
            @csrf

            {{-- Name --}}
            <div class="border border-stone-200 mb-px">
                <div class="px-6 py-5 border-b border-stone-100 bg-stone-50">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Basic Info</p>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-500 mb-2">
                            Room Type Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="e.g. Single, Standard, Deluxe, Studio"
                               class="w-full border px-4 py-2.5 text-sm focus:outline-none focus:border-primary transition-colors
                                      {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-stone-200' }}"/>
                        @error('name')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-500 mb-2">Description</label>
                        <textarea name="description" rows="3"
                                  placeholder="1 Single Bed | Air Conditioning | Private Bathroom | Flat-screen TV | Capacity: 1 Person | Room Size: 25m²"
                                  class="w-full border px-4 py-2.5 text-sm focus:outline-none focus:border-primary resize-none transition-colors
                                         {{ $errors->has('description') ? 'border-red-300 bg-red-50' : 'border-stone-200' }}">{{ old('description') }}</textarea>
                        <p class="text-xs text-stone-400 mt-1.5">Separate features with a pipe character &nbsp;<code class="bg-stone-100 px-1.5 py-0.5">|</code></p>
                        @error('description')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                        @enderror

                        {{-- Live feature preview --}}
                        <div id="feature-preview" class="hidden mt-3">
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Preview</p>
                            <div id="feature-tags" class="flex flex-wrap gap-1.5"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pricing --}}
            <div class="border border-stone-200 mb-6">
                <div class="px-6 py-5 border-b border-stone-100 bg-stone-50">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Pricing</p>
                </div>
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-500 mb-2">Daily Rate</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-stone-400">Rp</span>
                                <input type="number" name="price_daily" value="{{ old('price_daily') }}"
                                       placeholder="0" min="0" step="1000"
                                       class="w-full border pl-9 pr-4 py-2.5 text-sm focus:outline-none focus:border-primary transition-colors
                                              {{ $errors->has('price_daily') ? 'border-red-300 bg-red-50' : 'border-stone-200' }}"/>
                            </div>
                            <p class="text-xs text-stone-400 mt-1">Leave blank if not offered</p>
                            @error('price_daily')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-500 mb-2">Weekly Rate</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-stone-400">Rp</span>
                                <input type="number" name="price_weekly" value="{{ old('price_weekly') }}"
                                       placeholder="0" min="0" step="1000"
                                       class="w-full border pl-9 pr-4 py-2.5 text-sm focus:outline-none focus:border-primary transition-colors
                                              {{ $errors->has('price_weekly') ? 'border-red-300 bg-red-50' : 'border-stone-200' }}"/>
                            </div>
                            <p class="text-xs text-stone-400 mt-1">Leave blank if not offered</p>
                            @error('price_weekly')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-500 mb-2">
                                Monthly Rate <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-stone-400">Rp</span>
                                <input type="number" name="price_monthly" value="{{ old('price_monthly') }}"
                                       placeholder="0" min="0" step="1000" required
                                       class="w-full border pl-9 pr-4 py-2.5 text-sm focus:outline-none focus:border-primary transition-colors
                                              {{ $errors->has('price_monthly') ? 'border-red-300 bg-red-50' : 'border-stone-200' }}"/>
                            </div>
                            @error('price_monthly')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Price preview --}}
                    <div id="price-preview" class="hidden border border-stone-100 bg-stone-50 px-5 py-4">
                        <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Rate Summary</p>
                        <div class="space-y-1.5 text-xs" id="price-lines"></div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4">
                <button type="submit"
                        class="bg-primary text-white px-8 py-2.5 text-xs tracking-widest uppercase hover:bg-primary-dark transition-colors">
                    Save Room Type
                </button>
                <a href="{{ route('room-types.index') }}"
                   class="text-xs tracking-widest uppercase text-stone-400 hover:text-stone-600 transition-colors">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Feature tag preview
const descInput = document.querySelector('textarea[name="description"]');
const preview   = document.getElementById('feature-preview');
const tagsEl    = document.getElementById('feature-tags');

function renderTags(val) {
    const features = val.split('|').map(s => s.trim()).filter(Boolean);
    if (!features.length) { preview.classList.add('hidden'); return; }
    preview.classList.remove('hidden');
    tagsEl.innerHTML = features.map(f =>
        `<span class="bg-stone-100 border border-stone-200 text-stone-600 text-xs px-2.5 py-1">${f}</span>`
    ).join('');
}
descInput.addEventListener('input', () => renderTags(descInput.value));
if (descInput.value) renderTags(descInput.value); // on validation fail repopulate

// Price preview
const inputs = ['price_daily','price_weekly','price_monthly'];
const labels = { price_daily: 'Daily / night', price_weekly: 'Weekly / 7 nights', price_monthly: 'Monthly' };

function renderPrices() {
    const lines = inputs
        .map(n => ({ label: labels[n], val: document.querySelector(`[name="${n}"]`).value }))
        .filter(x => x.val > 0);
    const el = document.getElementById('price-preview');
    if (!lines.length) { el.classList.add('hidden'); return; }
    el.classList.remove('hidden');
    document.getElementById('price-lines').innerHTML = lines.map(x =>
        `<div class="flex justify-between">
            <span class="text-stone-400 uppercase tracking-widest">${x.label}</span>
            <span class="font-medium text-stone-700">Rp ${parseInt(x.val).toLocaleString('id-ID')}</span>
        </div>`
    ).join('');
}
inputs.forEach(n => document.querySelector(`[name="${n}"]`).addEventListener('input', renderPrices));
renderPrices();
</script>
@endpush