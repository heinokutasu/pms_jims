@extends('layouts.app')
@section('title', $pettyCash->title)
@section('subheading', 'Petty Cash')
@section('heading', $pettyCash->title)

@section('action')
    <a href="{{ route('petty-cash.index') }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>

    {{-- Finance: approve / reject if pending --}}
    @if(auth()->user()->role === 'finance' && $pettyCash->isPending())
        <button onclick="document.getElementById('reject-modal').classList.remove('hidden')"
                class="border border-red-300 text-red-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-red-50">
            Reject
        </button>
        <form method="POST" action="{{ route('petty-cash.approve', $pettyCash) }}" class="inline">
            @csrf
            <button type="submit"
                    class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                Approve
            </button>
        </form>
    @endif

    {{-- Submitter: delete if pending and own request --}}
    @if($pettyCash->isPending() && $pettyCash->submitted_by === auth()->id())
        <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
                class="border border-stone-300 text-stone-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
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
        $badgeClass = match($pettyCash->status_color) {
            'amber' => 'bg-amber-50 text-amber-600',
            'green' => 'bg-primary-light text-primary',
            'red'   => 'bg-red-50 text-red-500',
            default => 'bg-stone-100 text-stone-500',
        };
    @endphp

    <div class="px-8 py-6 grid grid-cols-3 gap-6">

        {{-- ── Left: Meta info ─────────────────────────────────── --}}
        <div class="col-span-1 space-y-4">

            {{-- Status card --}}
            <div class="bg-white border border-stone-200">
                <div class="bg-primary px-6 py-5">
                    <p class="text-xs tracking-widest uppercase text-green-300 mb-1">Request</p>
                    <p class="font-serif text-2xl text-white leading-snug">{{ $pettyCash->title }}</p>
                    <div class="mt-3">
                        <span class="{{ $badgeClass }} text-xs px-2 py-0.5 font-medium">
                            {{ $pettyCash->status_label }}
                        </span>
                    </div>
                </div>
                <div class="px-6 py-5 space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Reference</span>
                        <span class="text-stone-700 font-mono">#{{ str_pad($pettyCash->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Submitted By</span>
                        <span class="text-stone-700">{{ $pettyCash->submitter?->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-400">Submitted On</span>
                        <span class="text-stone-700">{{ $pettyCash->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    @if($pettyCash->approver)
                    <div class="pt-2 border-t border-stone-100 space-y-3">
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">
                                {{ $pettyCash->isApproved() ? 'Approved By' : 'Rejected By' }}
                            </span>
                            <span class="text-stone-700">{{ $pettyCash->approver->name }}</span>
                        </div>
                        @if($pettyCash->approved_at)
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-400">
                                {{ $pettyCash->isApproved() ? 'Approved On' : 'Rejected On' }}
                            </span>
                            <span class="text-stone-700">{{ $pettyCash->approved_at->format('d M Y, H:i') }}</span>
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="pt-2 border-t border-stone-100 flex justify-between text-xs items-center">
                        <span class="text-stone-400">Total Amount</span>
                        <span class="font-serif text-xl text-stone-800">
                            Rp {{ number_format($pettyCash->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Rejection reason --}}
            @if($pettyCash->isRejected() && $pettyCash->rejection_reason)
            <div class="bg-red-50 border border-red-200 border-l-4 border-l-red-400 px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-red-400 font-medium mb-2">Rejection Reason</p>
                <p class="text-xs text-red-600 leading-relaxed">{{ $pettyCash->rejection_reason }}</p>
            </div>
            @endif

            {{-- Pending notice for submitter --}}
            @if($pettyCash->isPending())
            <div class="bg-amber-50 border border-amber-200 border-l-4 border-l-amber-400 px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-amber-600 font-medium mb-1">Awaiting Review</p>
                <p class="text-xs text-amber-600 leading-relaxed">
                    This request is waiting for finance approval.
                </p>
            </div>
            @endif

        </div>

        {{-- ── Right: Items table ───────────────────────────────── --}}
        <div class="col-span-2">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-4">Line Items</p>

            <div class="bg-white border border-stone-200">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-stone-200 bg-stone-50">
                            <th class="text-left px-6 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                                Description
                            </th>
                            <th class="text-right px-6 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                                Amount
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($pettyCash->items as $item)
                        <tr>
                            <td class="px-6 py-3.5 text-stone-700">{{ $item->description }}</td>
                            <td class="px-6 py-3.5 text-right text-stone-700 font-medium">
                                Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-stone-400 text-sm italic">
                                No items recorded.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-stone-200 bg-stone-50">
                            <td class="px-6 py-4 text-xs tracking-widest uppercase text-stone-500 font-medium">
                                Total
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-serif text-2xl text-stone-800">
                                    Rp {{ number_format($pettyCash->total_amount, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Finance action banner (only on pending) --}}
            @if(auth()->user()->role === 'finance' && $pettyCash->isPending())
            <div class="mt-4 bg-amber-50 border border-amber-200 px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-amber-700 tracking-widest uppercase">Action Required</p>
                    <p class="text-xs text-amber-600 mt-0.5">
                        This request is pending your review.
                    </p>
                </div>
                <div class="flex gap-2">
                    <button onclick="document.getElementById('reject-modal').classList.remove('hidden')"
                            class="border border-red-300 text-red-500 px-4 py-1.5 text-xs tracking-widest uppercase hover:bg-red-50">
                        Reject
                    </button>
                    <form method="POST" action="{{ route('petty-cash.approve', $pettyCash) }}">
                        @csrf
                        <button type="submit"
                                class="bg-primary text-white px-4 py-1.5 text-xs tracking-widest uppercase hover:bg-primary-dark">
                            Approve
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

{{-- ── Reject Modal ─────────────────────────────────────────────── --}}
@if(auth()->user()->role === 'finance' && $pettyCash->isPending())
<div id="reject-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">

    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Finance Review</p>
            <h3 class="font-serif text-xl text-stone-800">Reject Request</h3>
        </div>

        <form method="POST" action="{{ route('petty-cash.reject', $pettyCash) }}">
            @csrf

            <div class="px-6 py-5">
                <p class="text-xs text-stone-500 mb-4">
                    You are rejecting <span class="font-medium text-stone-700">{{ $pettyCash->title }}</span>.
                    Please provide a reason.
                </p>
                <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                    Rejection Reason <span class="text-red-400">*</span>
                </label>
                <textarea name="rejection_reason"
                          rows="4"
                          placeholder="Explain why this request is rejected…"
                          class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none">{{ old('rejection_reason') }}</textarea>
                @error('rejection_reason')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="px-6 pb-6 flex gap-3">
                <button type="button"
                        onclick="document.getElementById('reject-modal').classList.add('hidden')"
                        class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Cancel
                </button>
                <button type="submit"
                        class="flex-1 bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Confirm Rejection
                </button>
            </div>
        </form>

    </div>
</div>
@endif

{{-- ── Delete Modal ─────────────────────────────────────────────── --}}
@if($pettyCash->isPending() && $pettyCash->submitted_by === auth()->id())
<div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">

    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Warning</p>
            <h3 class="font-serif text-xl text-stone-800">Delete Request</h3>
        </div>

        <div class="px-6 py-5">
            <p class="text-sm text-stone-600 leading-relaxed">
                Are you sure you want to delete
                <span class="font-medium text-stone-800">{{ $pettyCash->title }}</span>?
                This cannot be undone.
            </p>
        </div>

        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('petty-cash.destroy', $pettyCash) }}" class="flex-1">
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
@endif

{{-- Auto-open reject modal if validation failed --}}
@if($errors->has('rejection_reason'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('reject-modal')?.classList.remove('hidden');
    });
</script>
@endif
@endsection