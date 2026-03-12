@extends('layouts.app')
@section('title', 'Petty Cash')
@section('subheading', 'Finance')
@section('heading', 'Petty Cash')

@section('action')
    {{-- Status filter tabs --}}
    <div class="flex gap-px border border-stone-200">
        @php
            $filters = ['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];
            $current = request('status', 'all');
        @endphp
        @foreach($filters as $value => $label)
        <a href="{{ route('petty-cash.index', $value !== 'all' ? ['status' => $value] : []) }}"
           class="px-5 py-2 text-xs tracking-widest uppercase relative {{ $current === $value ? 'bg-primary text-white' : 'bg-white text-stone-500 hover:bg-stone-50' }}">
            {{ $label }}
            @if($value === 'pending')
                @php $pendingCount = \App\Models\PettyCash::where('status', 'pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-1.5 {{ $current === 'pending' ? 'bg-white text-primary' : 'bg-amber-100 text-amber-600' }} text-xs font-medium px-1.5 py-0.5 leading-none">
                        {{ $pendingCount }}
                    </span>
                @endif
            @endif
        </a>
        @endforeach
    </div>

    @if(auth()->user()->isAdmin())
    <a href="{{ route('petty-cash.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        + New Request
    </a>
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

    <div class="px-8 py-6">

        {{-- KPI Strip --}}
        @php
            $all          = \App\Models\PettyCash::all();
            $kpiPending   = $all->where('status', 'pending')->count();
            $kpiApproved  = $all->where('status', 'approved')->sum('total_amount');
            $kpiRejected  = $all->where('status', 'rejected')->count();
            $kpiThisMonth = \App\Models\PettyCash::where('status', 'approved')
                                ->whereMonth('approved_at', now()->month)
                                ->whereYear('approved_at', now()->year)
                                ->sum('total_amount');
        @endphp
        <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200 mb-6">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Awaiting Approval</p>
                <p class="font-serif text-3xl {{ $kpiPending > 0 ? 'text-amber-500' : 'text-stone-800' }}">
                    {{ $kpiPending }}
                </p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Approved</p>
                <p class="font-serif text-2xl text-primary">Rp {{ number_format($kpiApproved, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">This Month</p>
                <p class="font-serif text-2xl text-stone-800">Rp {{ number_format($kpiThisMonth, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Rejected</p>
                <p class="font-serif text-3xl text-red-400">{{ $kpiRejected }}</p>
            </div>
        </div>

        {{-- Results bar --}}
        <div class="flex items-center justify-between mb-4">
            <p class="text-xs text-stone-400">
                {{ $pettyCashes->total() }} request{{ $pettyCashes->total() !== 1 ? 's' : '' }}
                @if(request('status'))
                    — <span class="text-stone-600 font-medium">{{ ucfirst(request('status')) }}</span>
                @endif
            </p>
            <p class="text-xs text-stone-400">Page {{ $pettyCashes->currentPage() }} of {{ $pettyCashes->lastPage() }}</p>
        </div>

        {{-- Table --}}
        <div class="border border-stone-200 bg-white">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">#</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Title</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Submitted By</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Submitted</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Approved By</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Status</th>
                        <th class="text-right px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Amount</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($pettyCashes as $pc)
                    @php
                        $badgeClass = match($pc->status_color) {
                            'amber' => 'bg-amber-50 text-amber-600',
                            'green' => 'bg-primary-light text-primary',
                            'red'   => 'bg-red-50 text-red-500',
                            default => 'bg-stone-100 text-stone-500',
                        };
                    @endphp
                    <tr class="hover:bg-stone-50 transition-colors {{ $pc->isPending() ? 'bg-amber-50 bg-opacity-40' : '' }}">

                        {{-- ID --}}
                        <td class="px-5 py-3.5 text-stone-400 font-mono">
                            #{{ str_pad($pc->id, 4, '0', STR_PAD_LEFT) }}
                        </td>

                        {{-- Title --}}
                        <td class="px-5 py-3.5">
                            <a href="{{ route('petty-cash.show', $pc) }}"
                               class="font-medium text-stone-800 hover:text-primary">
                                {{ $pc->title }}
                            </a>
                            @if($pc->isRejected() && $pc->rejection_reason)
                                <p class="text-red-400 mt-0.5 truncate max-w-xs">{{ $pc->rejection_reason }}</p>
                            @endif
                        </td>

                        {{-- Submitted by --}}
                        <td class="px-5 py-3.5 text-stone-600">
                            {{ $pc->submitter?->name ?? '—' }}
                        </td>

                        {{-- Submitted at --}}
                        <td class="px-5 py-3.5 text-stone-400 whitespace-nowrap">
                            {{ $pc->created_at->format('d M Y') }}
                        </td>

                        {{-- Approved by --}}
                        <td class="px-5 py-3.5 text-stone-500">
                            @if($pc->approver)
                                <span>{{ $pc->approver->name }}</span>
                                @if($pc->approved_at)
                                    <p class="text-stone-400 mt-0.5">{{ $pc->approved_at->format('d M Y') }}</p>
                                @endif
                            @else
                                <span class="text-stone-300">—</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-3.5">
                            <span class="{{ $badgeClass }} text-xs px-2 py-0.5 font-medium whitespace-nowrap">
                                {{ $pc->status_label }}
                            </span>
                        </td>

                        {{-- Amount --}}
                        <td class="px-5 py-3.5 text-right font-medium text-stone-800 whitespace-nowrap">
                            Rp {{ number_format($pc->total_amount, 0, ',', '.') }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-3">
                                {{-- Finance: approve/reject pending --}}
                                @if($pc->isPending() && auth()->user()->role === 'finance')
                                    <button onclick="openApproveModal({{ $pc->id }}, '{{ addslashes($pc->title) }}')"
                                            class="text-xs text-primary hover:underline tracking-widest uppercase">
                                        Review
                                    </button>
                                @endif

                                <a href="{{ route('petty-cash.show', $pc) }}"
                                   class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                                    View →
                                </a>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <p class="text-sm text-stone-400 tracking-wide">
                                @if(request('status'))
                                    No {{ request('status') }} requests found.
                                @else
                                    No petty cash requests yet.
                                @endif
                            </p>
                            @if(request('status'))
                                <a href="{{ route('petty-cash.index') }}"
                                   class="text-xs text-primary hover:underline mt-2 inline-block">View all</a>
                            @elseif(auth()->user()->isAdmin())
                                <a href="{{ route('petty-cash.create') }}"
                                   class="text-xs text-primary hover:underline mt-2 inline-block">Submit first request →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                {{-- Page total --}}
                @if($pettyCashes->isNotEmpty())
                <tfoot>
                    <tr class="border-t-2 border-stone-200 bg-stone-50">
                        <td colspan="6" class="px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                            Page Total <span class="normal-case">(approved only)</span>
                        </td>
                        <td class="px-5 py-3 text-right text-xs font-medium text-stone-800">
                            Rp {{ number_format($pettyCashes->where('status', 'approved')->sum('total_amount'), 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        {{-- Pagination --}}
        @if($pettyCashes->hasPages())
        <div class="flex items-center justify-between mt-5">
            <p class="text-xs text-stone-400">
                Showing {{ $pettyCashes->firstItem() }}–{{ $pettyCashes->lastItem() }} of {{ $pettyCashes->total() }}
            </p>
            <div class="flex gap-px border border-stone-200">
                @if($pettyCashes->onFirstPage())
                    <span class="px-5 py-2 text-xs text-stone-300 bg-white cursor-not-allowed">← Prev</span>
                @else
                    <a href="{{ $pettyCashes->previousPageUrl() }}" class="px-5 py-2 text-xs text-stone-500 bg-white hover:bg-stone-50">← Prev</a>
                @endif

                @foreach($pettyCashes->getUrlRange(max(1, $pettyCashes->currentPage() - 2), min($pettyCashes->lastPage(), $pettyCashes->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}"
                       class="px-5 py-2 text-xs {{ $page == $pettyCashes->currentPage() ? 'bg-primary text-white' : 'text-stone-500 bg-white hover:bg-stone-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($pettyCashes->hasMorePages())
                    <a href="{{ $pettyCashes->nextPageUrl() }}" class="px-5 py-2 text-xs text-stone-500 bg-white hover:bg-stone-50">Next →</a>
                @else
                    <span class="px-5 py-2 text-xs text-stone-300 bg-white cursor-not-allowed">Next →</span>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>

{{-- ── Approve / Reject Modal (finance only) ───────────────────── --}}
@if(auth()->user()->role === 'finance')
<div id="approve-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">

    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Finance Review</p>
            <h3 class="font-serif text-xl text-stone-800" id="modal-title">—</h3>
        </div>

        <div class="px-6 py-5 space-y-4">
            <p class="text-xs text-stone-500">Choose an action for this petty cash request.</p>

            {{-- Rejection reason (shown when reject is selected) --}}
            <div id="rejection-field" class="hidden">
                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                    Rejection Reason <span class="text-red-400">*</span>
                </label>
                <textarea id="rejection-reason-input"
                          name="rejection_reason"
                          rows="3"
                          placeholder="Explain why this request is rejected…"
                          class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none"></textarea>
            </div>
        </div>

        <div class="px-6 pb-6 space-y-2">
            {{-- Approve form --}}
            <form id="approve-form" method="POST" action="#">
                @csrf
                <button type="submit"
                        class="w-full bg-primary text-white py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Approve Request
                </button>
            </form>

            {{-- Reject form --}}
            <form id="reject-form" method="POST" action="#" onsubmit="return injectReason()">
                @csrf
                <input type="hidden" name="rejection_reason" id="rejection-reason-hidden">
                <button type="button"
                        onclick="toggleReject()"
                        id="reject-btn"
                        class="w-full border border-red-300 text-red-500 py-2 text-xs tracking-widest uppercase hover:bg-red-50">
                    Reject Request
                </button>
                <button type="submit"
                        id="reject-confirm-btn"
                        class="hidden w-full bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Confirm Rejection
                </button>
            </form>

            <button onclick="document.getElementById('approve-modal').classList.add('hidden'); resetModal()"
                    class="w-full border border-stone-200 text-stone-500 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function openApproveModal(id, title) {
    const base = '{{ url("petty-cash") }}/' + id;
    document.getElementById('modal-title').textContent  = title;
    document.getElementById('approve-form').action      = base + '/approve';
    document.getElementById('reject-form').action       = base + '/reject';
    resetModal();
    document.getElementById('approve-modal').classList.remove('hidden');
}

function toggleReject() {
    document.getElementById('rejection-field').classList.remove('hidden');
    document.getElementById('reject-btn').classList.add('hidden');
    document.getElementById('reject-confirm-btn').classList.remove('hidden');
}

function injectReason() {
    const reason = document.getElementById('rejection-reason-input').value.trim();
    if (!reason) {
        alert('Please provide a rejection reason.');
        return false;
    }
    document.getElementById('rejection-reason-hidden').value = reason;
    return true;
}

function resetModal() {
    document.getElementById('rejection-field').classList.add('hidden');
    document.getElementById('reject-btn').classList.remove('hidden');
    document.getElementById('reject-confirm-btn').classList.add('hidden');
    document.getElementById('rejection-reason-input').value = '';
}
</script>
@endpush