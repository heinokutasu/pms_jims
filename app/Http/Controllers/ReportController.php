<?php

namespace App\Http\Controllers;

use App\Models\{Payment, PettyCash, Booking};
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->integer('month', now()->month);
        $year  = $request->integer('year', now()->year);

        $income = Payment::whereMonth('payment_date', $month)
                         ->whereYear('payment_date', $year)
                         ->with('booking.guest', 'booking.room')
                         ->get();

        $expenses = PettyCash::where('status', 'approved')
                             ->whereMonth('approved_at', $month)
                             ->whereYear('approved_at', $year)
                             ->with('items', 'submitter', 'approver')
                             ->get();

        $totalIncome   = $income->sum('amount');
        $totalExpenses = $expenses->sum('total_amount');
        $netIncome     = $totalIncome - $totalExpenses;

        // Monthly breakdown for chart (last 12 months)
        $chartData = collect();
        for ($i = 11; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $inc = Payment::whereMonth('payment_date', $d->month)
                          ->whereYear('payment_date', $d->year)
                          ->sum('amount');
            $exp = PettyCash::where('status', 'approved')
                            ->whereMonth('approved_at', $d->month)
                            ->whereYear('approved_at', $d->year)
                            ->sum('total_amount');
            $chartData->push([
                'label'    => $d->format('M Y'),
                'income'   => (float)$inc,
                'expenses' => (float)$exp,
            ]);
        }

        $months = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => Carbon::create(null, $m)->translatedFormat('F')
        ]);
        $years  = range(now()->year - 2, now()->year);

        return view('reports.index', compact(
            'income', 'expenses', 'totalIncome', 'totalExpenses',
            'netIncome', 'month', 'year', 'months', 'years', 'chartData'
        ));
    }
}
