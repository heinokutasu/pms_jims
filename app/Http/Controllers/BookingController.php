<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Room, Guest, RoomType, Payment, User};
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['room', 'guest', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->whereHas('guest', fn($q) => $q->where('full_name', 'like', "%$s%"))
                ->orWhereHas('room',  fn($q) => $q->where('room_number', 'like', "%$s%"));
            });
        }

        if ($request->filled('check_in_from')) {
            $query->whereDate('check_in', '>=', $request->check_in_from);
        }

        if ($request->filled('check_in_to')) {
            $query->whereDate('check_in', '<=', $request->check_in_to);
        }

        $bookings = $query->latest('id')->paginate(30)->withQueryString();
        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $rooms    = Room::with('roomType')->where('status', 'available')->orderBy('room_number')->get();
        $guests   = Guest::orderBy('full_name')->get();

        $selectedRoom  = $request->filled('room_id') ? Room::with('roomType')->find($request->room_id) : null;
        $selectedGuest = $request->filled('guest_id') ? Guest::find($request->guest_id) : null;
        return view('bookings.create', compact('rooms', 'guests', 'selectedRoom', 'selectedGuest'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'guest_id'       => 'required|exists:guests,id',
            'check_in'       => 'required|date',
            'duration_type'  => 'required|in:daily,weekly,monthly',
            'duration_value' => 'required|integer|min:1|max:365',
            'discount_type'  => 'required|in:none,percentage,fixed',
            'discount_value' => 'nullable|required_unless:discount_type,none|numeric|min:0',
            'notes'          => 'nullable|string|max:1000',
        ], [
            'room_id.required'        => 'Please select a room.',
            'room_id.exists'          => 'Selected room does not exist.',
            'guest_id.required'       => 'Please select or add a guest.',
            'guest_id.exists'         => 'Selected guest does not exist.',
            'check_in.required'       => 'Check-in date is required.',
            'check_in.date'           => 'Check-in date is not a valid date.',
            'duration_type.required'  => 'Please select a duration type.',
            'duration_type.in'        => 'Duration type must be daily, weekly, or monthly.',
            'duration_value.required' => 'Please enter a duration.',
            'duration_value.integer'  => 'Duration must be a whole number.',
            'duration_value.min'      => 'Duration must be at least 1.',
            'duration_value.max'      => 'Duration cannot exceed 365.',
            'discount_type.required'  => 'Please select a discount type.',
            'discount_type.in'        => 'Invalid discount type selected.',
            'discount_value.required_unless' => 'Discount amount is required when a discount type is selected.',
            'discount_value.numeric'  => 'Discount amount must be a number.',
            'discount_value.min'      => 'Discount amount cannot be negative.',
            'notes.max'               => 'Notes cannot exceed 1000 characters.',
        ]);

        $room = Room::with('roomType')->findOrFail($request->room_id);

        // Room availability check
        if (!$room->isAvailable()) {
            return back()
                ->withInput()
                ->withErrors(['room_id' => "Room {$room->room_number} is no longer available. Please select another room."]);
        }

        // Percentage discount cannot exceed 100
        if ($request->discount_type === 'percentage' && $request->discount_value > 100) {
            return back()
                ->withInput()
                ->withErrors(['discount_value' => 'Percentage discount cannot exceed 100%.']);
        }

        $durationValue = (int) $request->duration_value;
        $checkIn       = Carbon::parse($request->check_in);
        $checkOut      = match($request->duration_type) {
            'daily'   => $checkIn->copy()->addDays($durationValue),
            'weekly'  => $checkIn->copy()->addWeeks($durationValue),
            'monthly' => $checkIn->copy()->addMonths($durationValue),
        };

        $unitPrice  = $room->roomType->getPriceFor($request->duration_type);

        // Sanity check — room type must have a price for the selected duration type
        if (!$unitPrice || $unitPrice <= 0) {
            return back()
                ->withInput()
                ->withErrors(['duration_type' => "This room type does not have a {$request->duration_type} rate configured."]);
        }

        $totalPrice     = $unitPrice * $durationValue;
        $discountType   = $request->discount_type;
        $discountValue  = $discountType !== 'none' ? (float) $request->discount_value : 0;
        $discountAmount = match($discountType) {
            'percentage' => round($totalPrice * ($discountValue / 100), 2),
            'fixed'      => min($discountValue, $totalPrice),
            default      => 0,
        };

        // Fixed discount cannot exceed total price
        if ($discountType === 'fixed' && $request->discount_value > $totalPrice) {
            return back()
                ->withInput()
                ->withErrors(['discount_value' => "Fixed discount cannot exceed the total price of Rp " . number_format($totalPrice, 0, ',', '.') . "."]);
        }

        $booking = Booking::create([
            'room_id'         => $request->room_id,
            'guest_id'        => $request->guest_id,
            'user_id'         => auth()->id(),
            'check_in'        => $checkIn->toDateString(),
            'check_out'       => $checkOut->toDateString(),
            'duration_type'   => $request->duration_type,
            'duration_value'  => $durationValue,
            'total_price'     => $totalPrice,
            'discount_type'   => $discountType,
            'discount_value'  => $discountValue,
            'discount_amount' => $discountAmount,
            'status'          => 'active',
            'notes'           => $request->notes ?? null,
        ]);

        $room->update(['status' => 'occupied']);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Booking for {$booking->guest->full_name} in Room {$room->room_number} has been created successfully.");
    }

    public function show(Booking $booking)
    {
        $booking->load('room.roomType', 'guest', 'payments.user', 'user');
        return view('bookings.show', compact('booking'));
    }

    public function checkout(Booking $booking)
    {
        if ($booking->status !== 'active') {
            return back()->with('error', 'This booking is no longer active.');
        }

        if (!$booking->is_fully_paid) {
            $remaining = number_format($booking->remaining, 0, ',', '.');
            return back()->with('error',
                "Check-out failed! There are still outstanding payments of Rp {$remaining}. Please settle the payment first."
            );
        }

        $booking->update(['status' => 'completed']);
        $booking->room->update(['status' => 'available']);

        return redirect()->route('bookings.show', $booking)
                         ->with('success', 'Check-out successful. Room is now available.');
    }
    
    public function cancel(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
            'refund_amount'       => 'nullable|numeric|min:0',
            'refund_method' => 'nullable|in:cash,transfer',
            'refund_reference'    => 'nullable|string|max:100',
        ]);

        if ($booking->status !== 'active') {
            return back()->with('error', 'Only active bookings can be cancelled.');
        }

        $refundAmount = (float)($data['refund_amount'] ?? 0);

        if ($refundAmount > 0 && empty($data['refund_method'])) {
            return back()->withInput()->withErrors(['refund_method' => 'Payment method is required for a refund.']);
        }

        if ($refundAmount > $booking->total_paid) {
            return back()->withInput()->with('error',
                'Refund amount cannot exceed the total amount paid (Rp ' .
                number_format($booking->total_paid, 0, ',', '.') . ').'
            );
        }

        $booking->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $data['cancellation_reason'],
            'refund_amount'       => $refundAmount,
            'cancelled_at'        => now(),
            'cancelled_by'        => auth()->id(),
        ]);

        // Record refund as a negative payment entry
        if ($refundAmount > 0) {
            Payment::create([
                'booking_id'       => $booking->id,
                'user_id'          => auth()->id(),
                'amount'           => -$refundAmount, // negative = money going out
                'payment_method'   => $data['refund_method'],
                'payment_date'     => today()->toDateString(),
                'reference_number' => $data['refund_reference'] ?? null,
                'notes'            => 'REFUND — ' . $data['cancellation_reason'],
            ]);
        }

        $booking->room->update(['status' => 'available']);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Booking cancelled.' . ($refundAmount > 0 ? ' Refund Rp ' . number_format($refundAmount, 0, ',', '.') . ' has been recorded.' : ''));
    }

    public function edit(Booking $booking)
    {
        if ($booking->status !== 'active') {
            return redirect()->route('bookings.show', $booking)
                            ->with('error', 'Only active bookings can be edited.');
        }
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        if ($booking->status !== 'active') {
            return back()->with('error', 'Only active bookings can be edited.');
        }

        $data = $request->validate([
            'check_in'       => 'required|date',
            'duration_type'  => 'required|in:daily,weekly,monthly',
            'duration_value' => 'required|integer|min:1',
            'discount_type'  => 'required|in:none,percentage,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        // Percentage cap
        if ($data['discount_type'] === 'percentage' && $data['discount_value'] > 100) {
            return back()->withInput()->withErrors(['discount_value' => 'Percentage discount cannot exceed 100%.']);
        }

        $durationValue  = (int) $data['duration_value'];
        $checkIn        = Carbon::parse($data['check_in']);
        $checkOut       = match($data['duration_type']) {
            'daily'   => $checkIn->copy()->addDays($durationValue),
            'weekly'  => $checkIn->copy()->addWeeks($durationValue),
            'monthly' => $checkIn->copy()->addMonths($durationValue),
        };

        $unitPrice      = $booking->room->roomType->getPriceFor($data['duration_type']);
        $totalPrice     = $unitPrice * $durationValue;
        $discountType   = $data['discount_type'];
        $discountValue  = $discountType !== 'none' ? (float) $data['discount_value'] : 0;
        $discountAmount = match($discountType) {
            'percentage' => round($totalPrice * ($discountValue / 100), 2),
            'fixed'      => min($discountValue, $totalPrice),
            default      => 0,
        };

        $booking->update([
            'check_in'        => $checkIn->toDateString(),
            'check_out'       => $checkOut->toDateString(),
            'duration_type'   => $data['duration_type'],
            'duration_value'  => $durationValue,
            'total_price'     => $totalPrice,
            'discount_type'   => $discountType,
            'discount_value'  => $discountValue,
            'discount_amount' => $discountAmount,
            'notes'           => $data['notes'] ?? $booking->notes,
        ]);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Booking data successfully updated.');
    }

    public function invoice_preview(Booking $booking)
    {
        $booking->load('room.roomType', 'guest', 'payments.user', 'user');
        return view('invoices.preview', compact('booking'));
    }

}
