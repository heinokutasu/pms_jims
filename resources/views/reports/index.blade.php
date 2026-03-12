@extends('layouts.app')
@section('title', 'Financial Report')
@section('subheading', 'Finance')
@section('heading', 'Financial Report')

@section('action')
    {{-- Month / Year picker --}}
    <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-px border border-stone-200">
        <select name="month"
                class="px-5 py-2 text-xs bg-white text-stone-700 border-r border-stone-200 focus:outline-none appearance-none">
            @foreach($months as $num => $name)
                <option value="{{ $num }}" {{ $num == $month ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        <select name="year"
                class="px-5 py-2 text-xs bg-white text-stone-700 border-r border-stone-200 focus:outline-none appearance-none">
            @foreach($years as $y)
                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
            View
        </button>
    </form>

    <a href="{{ route('reports.index') }}"
       class="border border-stone-200 text-stone-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        Reset
    </a>

@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="px-8 py-6 space-y-6">

        {{-- ── Period Label ─────────────────────────────────────── --}}
        @php
            $periodLabel = \Carbon\Carbon::create($year, $month)->format('F Y');
            $prevMonth   = \Carbon\Carbon::create($year, $month)->subMonth();
            $nextMonth   = \Carbon\Carbon::create($year, $month)->addMonth();
            $isCurrent   = $month == now()->month && $year == now()->year;
        @endphp

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index', ['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}"
                   class="border border-stone-200 text-stone-400 px-3 py-1 text-xs hover:bg-stone-50">← Prev</a>
                <p class="font-serif text-2xl text-stone-800">{{ $periodLabel }}</p>
                @if(!$isCurrent)
                <a href="{{ route('reports.index', ['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
                   class="border border-stone-200 text-stone-400 px-3 py-1 text-xs hover:bg-stone-50">Next →</a>
                @endif
            </div>
            <span class="text-xs text-stone-400">
                All figures in IDR
            </span>
        </div>

        {{-- ── Summary KPI Strip ────────────────────────────────── --}}
        @php
            $margin = $totalIncome > 0 ? round(($netIncome / $totalIncome) * 100, 1) : 0;
        @endphp
        <div class="grid grid-cols-4 gap-px bg-stone-200 border border-stone-200">
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Total Income</p>
                <p class="font-serif text-3xl text-primary">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-400 mt-1">{{ $income->count() }} transaction{{ $income->count() !== 1 ? 's' : '' }}</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Total Expenses</p>
                <p class="font-serif text-3xl text-red-400">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-400 mt-1">{{ $expenses->count() }} petty cash request{{ $expenses->count() !== 1 ? 's' : '' }}</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Net Income</p>
                <p class="font-serif text-3xl {{ $netIncome >= 0 ? 'text-stone-800' : 'text-red-500' }}">
                    {{ $netIncome < 0 ? '−' : '' }}Rp {{ number_format(abs($netIncome), 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-400 mt-1">Income minus expenses</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Profit Margin</p>
                <p class="font-serif text-3xl {{ $margin >= 0 ? 'text-stone-800' : 'text-red-500' }}">
                    {{ $margin }}<span class="text-xl">%</span>
                </p>
                <p class="text-xs text-stone-400 mt-1">{{ $margin >= 50 ? 'Healthy' : ($margin >= 0 ? 'Below target' : 'Operating loss') }}</p>
            </div>
        </div>

        {{-- ── 12-Month Chart ───────────────────────────────────── --}}
        <div class="bg-white border border-stone-200">
            <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">12-Month Trend</p>
                <div class="flex gap-4 text-xs text-stone-400">
                    <span class="flex items-center gap-1.5"><span class="inline-block w-2.5 h-2.5 bg-primary"></span>Income</span>
                    <span class="flex items-center gap-1.5"><span class="inline-block w-2.5 h-2.5 bg-red-400"></span>Expenses</span>
                    <span class="flex items-center gap-1.5"><span class="inline-block w-2.5 h-2.5 bg-stone-300"></span>Net</span>
                </div>
            </div>
            <div class="px-6 py-6">
                <canvas id="trend-chart" height="90"></canvas>
            </div>
        </div>

        {{-- ── Income / Expense side by side ───────────────────── --}}
        <div class="grid grid-cols-2 gap-6">

            {{-- Income Table --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Income</p>
                    <span class="text-xs font-medium text-primary">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
                @if($income->isNotEmpty())
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-stone-100 bg-stone-50">
                            <th class="px-5 py-3 text-left tracking-widests uppercase text-stone-400 font-medium">Date</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Guest</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Room</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Method</th>
                            <th class="px-5 py-3 text-right tracking-widest uppercase text-stone-400 font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($income->sortByDesc('payment_date') as $p)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3 text-stone-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($p->payment_date)->format('d M') }}
                            </td>
                            <td class="px-5 py-3 text-stone-700 font-medium">
                                {{ $p->booking?->guest?->full_name ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-stone-500">
                                {{ $p->booking?->room?->room_number ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-stone-500">
                                {{ $p->method_label ?? ucfirst($p->method ?? '—') }}
                            </td>
                            <td class="px-5 py-3 text-right font-medium
                                {{ $p->amount < 0 ? 'text-red-400' : 'text-primary' }} whitespace-nowrap">
                                {{ $p->amount < 0 ? '−' : '' }}Rp {{ number_format(abs($p->amount), 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-stone-200 bg-stone-50">
                            <td colspan="4" class="px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                                Total
                            </td>
                            <td class="px-5 py-3 text-right font-medium text-primary">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
                @else
                <div class="px-6 py-12 text-center">
                    <p class="text-sm text-stone-400">No income recorded for {{ $periodLabel }}.</p>
                </div>
                @endif
            </div>

            {{-- Expenses Table --}}
            <div class="bg-white border border-stone-200">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Expenses (Petty Cash)</p>
                    <span class="text-xs font-medium text-red-400">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
                </div>
                @if($expenses->isNotEmpty())
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-stone-100 bg-stone-50">
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Date</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Title</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">By</th>
                            <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Approved</th>
                            <th class="px-5 py-3 text-right tracking-widest uppercase text-stone-400 font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($expenses->sortByDesc('approved_at') as $e)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3 text-stone-400 whitespace-nowrap">
                                {{ $e->approved_at->format('d M') }}
                            </td>
                            <td class="px-5 py-3 font-medium text-stone-700">
                                <a href="{{ route('petty-cash.show', $e) }}" class="hover:text-primary">
                                    {{ $e->title }}
                                </a>
                                <p class="text-stone-400 font-normal">{{ $e->items->count() }} item{{ $e->items->count() !== 1 ? 's' : '' }}</p>
                            </td>
                            <td class="px-5 py-3 text-stone-500">{{ $e->submitter?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-stone-500">{{ $e->approver?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-right font-medium text-red-400 whitespace-nowrap">
                                Rp {{ number_format($e->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-stone-200 bg-stone-50">
                            <td colspan="4" class="px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                                Total
                            </td>
                            <td class="px-5 py-3 text-right font-medium text-red-400">
                                Rp {{ number_format($totalExpenses, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
                @else
                <div class="px-6 py-12 text-center">
                    <p class="text-sm text-stone-400">No expenses recorded for {{ $periodLabel }}.</p>
                </div>
                @endif
            </div>

        </div>

        {{-- ── Expense Breakdown by Item ────────────────────────── --}}
        @if($expenses->isNotEmpty())
        <div class="bg-white border border-stone-200">
            <div class="px-6 py-4 border-b border-stone-100">
                <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Expense Breakdown by Item</p>
            </div>
            @php
                $allItems = $expenses->flatMap(fn($e) => $e->items->map(fn($i) => [
                    'description' => $i->description,
                    'amount'      => $i->amount,
                    'petty_cash'  => $e->title,
                ]));
            @endphp
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50">
                        <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Request</th>
                        <th class="px-5 py-3 text-left tracking-widest uppercase text-stone-400 font-medium">Item Description</th>
                        <th class="px-5 py-3 text-right tracking-widest uppercase text-stone-400 font-medium">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($allItems->sortByDesc('amount') as $item)
                    <tr class="hover:bg-stone-50">
                        <td class="px-5 py-3 text-stone-400">{{ $item['petty_cash'] }}</td>
                        <td class="px-5 py-3 text-stone-700">{{ $item['description'] }}</td>
                        <td class="px-5 py-3 text-right text-stone-700 font-medium whitespace-nowrap">
                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-stone-200 bg-stone-50">
                        <td colspan="2" class="px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">
                            Total ({{ $allItems->count() }} items)
                        </td>
                        <td class="px-5 py-3 text-right font-medium text-red-400">
                            Rp {{ number_format($allItems->sum('amount'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif

        {{-- ── Income by Room ───────────────────────────────────── --}}
        @if($income->isNotEmpty())
        @php
            $byRoom = $income->groupBy(fn($p) => $p->booking?->room?->room_number ?? 'Unknown')
                             ->map(fn($group) => $group->sum('amount'))
                             ->sortByDesc(fn($v) => $v);
        @endphp
        <div class="bg-white border border-stone-200">
            <div class="px-6 py-4 border-b border-stone-100">
                <p class="text-xs tracking-widest uppercase text-stone-500 font-medium">Income by Room</p>
            </div>
            <div class="px-6 py-5 space-y-3">
                @foreach($byRoom as $roomNum => $amount)
                @php $pct = $totalIncome > 0 ? ($amount / $totalIncome) * 100 : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-stone-600 font-medium">Room {{ $roomNum }}</span>
                        <div class="flex items-center gap-3">
                            <span class="text-stone-400">{{ round($pct, 1) }}%</span>
                            <span class="text-primary font-medium">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-full bg-stone-100 h-1.5">
                        <div class="bg-primary h-1.5" style="width:{{ round($pct) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const chartData = @json($chartData);
const labels    = chartData.map(d => d.label);
const income    = chartData.map(d => d.income);
const expenses  = chartData.map(d => d.expenses);
const net       = chartData.map((d, i) => d.income - d.expenses);

const ctx = document.getElementById('trend-chart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label:           'Income',
                data:            income,
                backgroundColor: '#4b7c3b',
                borderWidth:     0,
                order:           2,
            },
            {
                label:           'Expenses',
                data:            expenses,
                backgroundColor: '#f87171',
                borderWidth:     0,
                order:           3,
            },
            {
                label:           'Net',
                data:            net,
                type:            'line',
                borderColor:     '#a8a29e',
                backgroundColor: 'transparent',
                pointBackgroundColor: '#a8a29e',
                pointRadius:     3,
                borderWidth:     1.5,
                tension:         0.3,
                order:           1,
            },
        ],
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => {
                        const val = ctx.parsed.y;
                        const prefix = val < 0 ? '−Rp ' : 'Rp ';
                        return ` ${ctx.dataset.label}: ${prefix}${Math.abs(val).toLocaleString('id-ID')}`;
                    },
                },
                backgroundColor: '#1c1917',
                titleColor:      '#a8a29e',
                bodyColor:       '#e7e5e4',
                padding:         10,
                cornerRadius:    0,
            },
        },
        scales: {
            x: {
                grid:  { display: false },
                ticks: { color: '#a8a29e', font: { size: 10 } },
            },
            y: {
                grid:  { color: '#f5f5f4' },
                ticks: {
                    color: '#a8a29e',
                    font:  { size: 10 },
                    callback: v => 'Rp ' + (v / 1000000).toFixed(1) + 'M',
                },
            },
        },
    },
});

// Highlight selected month bar
const selectedLabel = '{{ \Carbon\Carbon::create($year, $month)->format("M Y") }}';
const selectedIdx   = labels.indexOf(selectedLabel);
// Draw a subtle highlight marker via annotation is complex — instead we rely on tooltip
</script>
@endpush