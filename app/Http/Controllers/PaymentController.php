<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Payment};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.guest', 'booking.room', 'user']);

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }
        if ($request->filled('from')) {
            $query->whereDate('payment_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('payment_date', '<=', $request->to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('booking.guest', fn($q) => $q->where('full_name', 'like', "%$s%"))
                ->orWhereHas('booking.room',  fn($q) => $q->where('room_number', 'like', "%$s%"));
            });
        }

        $totalFiltered = (clone $query)->sum('amount'); // ← clone before paginate
        $payments      = $query->latest('payment_date')->paginate(20)->withQueryString();

        return view('payments.index', compact('payments', 'totalFiltered'));
    }
    
    public function store(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'amount'           => 'required|numeric|min:1000',
            'payment_method'   => 'required|in:cash,transfer',
            'payment_date'     => 'required|date|before_or_equal:today',
            'reference_number' => 'nullable|string|max:100',
            'notes'            => 'nullable|string|max:500',
        ], [
            'amount.required'              => 'Payment amount is required.',
            'amount.numeric'               => 'Payment amount must be a number.',
            'amount.min'                   => 'Minimum payment is Rp 1,000.',
            'payment_method.required'      => 'Please select a payment method.',
            'payment_method.in'            => 'Payment method must be cash or bank transfer.',
            'payment_date.required'        => 'Payment date is required.',
            'payment_date.before_or_equal' => 'Payment date cannot be in the future.',
        ]);

        if ($booking->status !== 'active') {
            return back()->with('error', 'Payments can only be recorded for active bookings.');
        }

        if ($booking->is_fully_paid) {
            return back()->with('error', 'This booking is already fully paid.');
        }

        if ((float) $data['amount'] > $booking->remaining) {
            return back()->withInput()->with('error',
                'Amount exceeds the remaining balance of Rp ' . number_format($booking->remaining, 0, ',', '.') . '.'
            );
        }

        Payment::create([
            'booking_id'       => $booking->id,
            'user_id'          => auth()->id(),
            'amount'           => $data['amount'],
            'payment_method'   => $data['payment_method'],
            'payment_date'     => $data['payment_date'],
            'reference_number' => $data['reference_number'] ?? null,
            'notes'            => $data['notes'] ?? null,
        ]);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Payment of Rp ' . number_format($data['amount'], 0, ',', '.') . ' recorded successfully.');
    }

    public function destroy(Payment $payment)
    {
        $booking = $payment->booking;

        if ($booking->status !== 'active') {
            return back()->with('error', 'Payments on inactive bookings cannot be deleted.');
        }

        if ($payment->amount < 0) {
            return back()->with('error', 'Refund records cannot be deleted directly.');
        }

        $payment->delete();

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Payment record deleted.');
    }

    public function invoice(Booking $booking)
    {
        $booking->load('room.roomType', 'guest', 'payments.user', 'user');
        $pdf = Pdf::loadView('invoices.pdf', compact('booking'))
                  ->setPaper('a4', 'portrait');
        $filename = 'Invoice-' . $booking->id . '-' . str_replace(' ', '-', $booking->guest->full_name) . '.pdf';
        return $pdf->download($filename);
    }

}
