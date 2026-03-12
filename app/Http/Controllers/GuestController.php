<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::withCount('bookings')->with('bookings');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%$s%")
                ->orWhere('ktp_number', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%");
            });
        }

        $guests = $query->latest()->paginate(15)->withQueryString();

        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ktp_number'  => 'nullable|string|max:20|unique:guests,ktp_number',
            'full_name'   => 'required|string|max:150',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:100',
            'address'     => 'nullable|string',
            'nationality' => 'nullable|string|max:100',
        ], [
            'full_name.required'   => 'Guest name is required.',
            'ktp_number.unique'    => 'A guest with this KTP / ID number already exists.',
            'email.email'          => 'Please enter a valid email address.',
        ]);

        // Trim string fields
        $data = array_map(fn($v) => is_string($v) ? trim($v) : $v, $data);

        // Treat empty KTP as null to avoid unique constraint issues
        $data['ktp_number'] = $data['ktp_number'] ?: null;

        $guest = Guest::create($data);

        return redirect()->route('guests.show', $guest)
                        ->with('success', "Guest {$guest->full_name} has been added successfully.");
    }

    public function show(Guest $guest)
    {
        $guest->load('bookings.room.roomType', 'bookings.payments');
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $data = $request->validate([
            'ktp_number'  => 'nullable|string|max:20|unique:guests,ktp_number,' . $guest->id,
            'full_name'   => 'required|string|max:150',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:100',
            'address'     => 'nullable|string',
            'nationality' => 'nullable|string|max:100',
        ], [
            'full_name.required' => 'Guest name is required.',
            'ktp_number.unique'  => 'A guest with this KTP / ID number already exists.',
        ]);

        $data['ktp_number'] = $data['ktp_number'] ?: null;
        $guest->update($data);

        return redirect()->route('guests.show', $guest)
                        ->with('success', "{$guest->full_name}'s details have been updated.");
    }

    public function destroy(Guest $guest)
    {
        if ($guest->bookings()->exists()) {
            return back()->with('error', 'Cannot delete guest with booking history.');
        }
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Guest has been deleted.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $guests = Guest::where('full_name',  'like', "%$query%")
                    ->orWhere('ktp_number','like', "%$query%")
                    ->orWhere('phone',     'like', "%$query%")
                    ->limit(10)
                    ->get()
                    ->map(fn($g) => [
                        'id'   => $g->id,
                        'name' => $g->full_name,
                        'meta' => implode(' · ', array_filter([
                            $g->ktp_number,
                            $g->phone,
                            $g->email,
                        ])),
                    ]);

        return response()->json($guests);
    }
}
