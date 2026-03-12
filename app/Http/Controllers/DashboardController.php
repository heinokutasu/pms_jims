<?php

namespace App\Http\Controllers;

use App\Models\{Room, RoomType, Booking, Payment, PettyCash, Guest};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms       = Room::count();
        $availableRooms   = Room::where('status', 'available')->count();
        $occupiedRooms    = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $occupancyRate    = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        $roomTypes = RoomType::withCount('rooms')->get();
        $rooms     = Room::with('roomType')->orderBy('room_number')->get();

        $monthIncome   = Payment::whereMonth('payment_date', now()->month)
                                ->whereYear('payment_date', now()->year)
                                ->sum('amount');
        $monthExpenses = PettyCash::where('status', 'approved')
                                ->whereMonth('approved_at', now()->month)
                                ->whereYear('approved_at', now()->year)
                                ->sum('total_amount');

        $pendingPettyCash = PettyCash::where('status', 'pending')->count();

        $expiringBookings = Booking::with(['guest', 'room'])
            ->where('status', 'active')
            ->where('check_out', '<=', now()->addDays(3))
            ->orderBy('check_out')
            ->get();

        $unpaidBookings = Booking::with(['guest', 'room', 'payments'])
            ->where('status', 'active')
            ->get()
            ->filter(fn($b) => $b->remaining > 0)
            ->sortBy('check_out')
            ->take(8);

        return view('dashboard.index', compact(
            'totalRooms', 'availableRooms', 'occupiedRooms', 'maintenanceRooms',
            'occupancyRate', 'monthIncome', 'monthExpenses', 'pendingPettyCash',
            'expiringBookings', 'unpaidBookings', 'roomTypes', 'rooms'
        ));
    }
}
