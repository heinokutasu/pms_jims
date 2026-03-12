<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->paginate(15);

        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->rules(),
            $this->messages()
        );

        RoomType::create($data);

        return redirect()->route('room-types.index')
            ->with('success', 'Room type added successfully.');
    }

    public function edit(RoomType $roomType)
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $data = $request->validate(
            $this->rules($roomType->id),
            $this->messages()
        );

        $roomType->update($data);

        return redirect()->route('room-types.index')
            ->with('success', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Cannot delete a room type that still has rooms assigned. Reassign or delete the rooms first.');
        }

        $name = $roomType->name;
        $roomType->delete();

        return redirect()->route('room-types.index')
            ->with('success', "Room type \"{$name}\" deleted successfully.");
    }

    // ─────────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────────

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('room_types', 'name')->ignore($ignoreId),
            ],
            'description'   => ['nullable', 'string', 'max:1000'],
            'price_daily'   => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'price_weekly'  => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'price_monthly' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'          => 'Room type name is required.',
            'name.unique'            => 'A room type with this name already exists.',
            'name.max'               => 'Name must not exceed 100 characters.',
            'description.max'        => 'Description must not exceed 1000 characters.',
            'price_daily.numeric'    => 'Daily rate must be a number.',
            'price_daily.min'        => 'Daily rate cannot be negative.',
            'price_weekly.numeric'   => 'Weekly rate must be a number.',
            'price_weekly.min'       => 'Weekly rate cannot be negative.',
            'price_monthly.required' => 'Monthly rate is required.',
            'price_monthly.numeric'  => 'Monthly rate must be a number.',
            'price_monthly.min'      => 'Monthly rate cannot be negative.',
        ];
    }
}