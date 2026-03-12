<?php

namespace App\Http\Controllers;

use App\Models\{Room, RoomType};
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType', 'activeBooking.guest');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        $rooms     = $query->orderBy('room_number')->get(); // ← add ->get()
        $roomTypes = RoomType::orderBy('name')->get();

        return view('rooms.index', compact('rooms', 'roomTypes'));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('name')->get();
        return view('rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|max:20|unique:rooms,room_number',
            'status'       => 'required|in:available,occupied,maintenance',
            'notes'        => 'nullable|string',
        ]);

        Room::create($data);
        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function show(Room $room)
    {
        $room->load('roomType', 'activeBooking.guest', 'bookings.guest', 'bookings.payments');
        return view('rooms.show', compact('room'));
    }
    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|max:20|unique:rooms,room_number,' . $room->id,
            'status'       => 'required|in:available,occupied,maintenance',
            'notes'        => 'nullable|string',
        ]);

        $hasActiveBooking = $room->activeBooking()->exists();

        if ($hasActiveBooking) {
            // Room has active tenant — only allow toggling between occupied/maintenance
            if ($data['status'] === 'available') {
                return back()->with('error', 'This room has an active tenant. Please check-out the tenant first.');
            }
        } else {
            // No active booking — should not be manually set to occupied
            if ($data['status'] === 'occupied') {
                return back()->with('error', 'This room does not have an active tenant. Please create a new booking through the Check-in menu.');
            }
        }

        $room->update($data);
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->exists()) {
            return back()->with('error', 'This room has booking history and cannot be deleted.');
        }
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
