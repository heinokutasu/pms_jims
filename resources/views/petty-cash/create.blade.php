@extends('layouts.app')
@section('title', 'New Petty Cash Request')
@section('subheading', 'Finance')
@section('heading', 'New Request')

@section('action')
    <a href="{{ route('petty-cash.index') }}"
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

        <form method="POST" action="{{ route('petty-cash.store') }}" id="petty-cash-form">
            @csrf

            {{-- Title --}}
            <div class="bg-white border border-stone-200 mb-4">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Request Details</p>
                </div>
                <div class="px-6 py-5">
                    <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                        Title <span class="text-red-400">*</span>
                    </label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="e.g. Office Supplies March 2026"
                           class="w-full border {{ $errors->has('title') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
                    @error('title')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Line Items --}}
            <div class="bg-white border border-stone-200 mb-4">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Items</p>
                    <button type="button"
                            onclick="addItem()"
                            class="text-xs tracking-widest uppercase text-primary hover:text-primary-dark">
                        + Add Item
                    </button>
                </div>

                <div id="items-container" class="divide-y divide-stone-100">
                    {{-- Restored items on validation failure --}}
                    @if(old('items'))
                        @foreach(old('items') as $i => $item)
                        <div class="item-row px-6 py-4 flex items-start gap-3">
                            <div class="flex-1">
                                <input type="text"
                                       name="items[{{ $i }}][description]"
                                       value="{{ $item['description'] ?? '' }}"
                                       placeholder="Item description"
                                       class="w-full border {{ $errors->has("items.$i.description") ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary mb-1">
                                @error("items.$i.description")
                                    <p class="text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="w-44">
                                <div class="flex items-center border {{ $errors->has("items.$i.amount") ? 'border-red-400' : 'border-stone-200' }} bg-white">
                                    <span class="px-3 py-2 text-xs text-stone-400 border-r border-stone-200 bg-stone-50">Rp</span>
                                    <input type="number"
                                           name="items[{{ $i }}][amount]"
                                           value="{{ $item['amount'] ?? '' }}"
                                           placeholder="0"
                                           min="1"
                                           oninput="recalcTotal()"
                                           class="flex-1 px-3 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none w-full">
                                </div>
                                @error("items.$i.amount")
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="button"
                                    onclick="removeItem(this)"
                                    class="mt-2 text-stone-300 hover:text-red-400 text-lg leading-none flex-shrink-0">
                                ×
                            </button>
                        </div>
                        @endforeach
                    @else
                        {{-- Default: one empty row --}}
                        <div class="item-row px-6 py-4 flex items-start gap-3">
                            <div class="flex-1">
                                <input type="text"
                                       name="items[0][description]"
                                       placeholder="Item description"
                                       class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
                            </div>
                            <div class="w-44">
                                <div class="flex items-center border border-stone-200 bg-white">
                                    <span class="px-3 py-2 text-xs text-stone-400 border-r border-stone-200 bg-stone-50">Rp</span>
                                    <input type="number"
                                           name="items[0][amount]"
                                           placeholder="0"
                                           min="1"
                                           oninput="recalcTotal()"
                                           class="flex-1 px-3 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none w-full">
                                </div>
                            </div>
                            <button type="button"
                                    onclick="removeItem(this)"
                                    class="mt-2 text-stone-300 hover:text-red-400 text-lg leading-none flex-shrink-0">
                                ×
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Total --}}
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50 flex justify-between items-center">
                    <span class="text-xs tracking-widest uppercase text-stone-400">Total</span>
                    <span class="font-serif text-xl text-stone-800" id="total-display">Rp 0</span>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Submit Request
                </button>
                <a href="{{ route('petty-cash.index') }}"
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
let itemIndex = {{ old('items') ? count(old('items')) : 1 }};

function addItem() {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.className = 'item-row px-6 py-4 flex items-start gap-3';
    div.innerHTML = `
        <div class="flex-1">
            <input type="text"
                   name="items[${itemIndex}][description]"
                   placeholder="Item description"
                   class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
        </div>
        <div class="w-44">
            <div class="flex items-center border border-stone-200 bg-white">
                <span class="px-3 py-2 text-xs text-stone-400 border-r border-stone-200 bg-stone-50">Rp</span>
                <input type="number"
                       name="items[${itemIndex}][amount]"
                       placeholder="0"
                       min="1"
                       oninput="recalcTotal()"
                       class="flex-1 px-3 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none w-full">
            </div>
        </div>
        <button type="button"
                onclick="removeItem(this)"
                class="mt-2 text-stone-300 hover:text-red-400 text-lg leading-none flex-shrink-0">×</button>
    `;
    container.appendChild(div);
    itemIndex++;
    div.querySelector('input[type="text"]').focus();
}

function removeItem(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length <= 1) return; // keep at least one row
    btn.closest('.item-row').remove();
    recalcTotal();
}

function recalcTotal() {
    const inputs = document.querySelectorAll('.item-row input[type="number"]');
    let total = 0;
    inputs.forEach(i => total += parseFloat(i.value) || 0);
    document.getElementById('total-display').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}

// Init total from restored old values
recalcTotal();
</script>
@endpush