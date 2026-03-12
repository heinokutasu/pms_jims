@extends('layouts.app')
@section('title', 'Edit Room ' . $room->room_number)
@section('subheading', 'Rooms')
@section('heading', 'Edit Room ' . $room->room_number)

@section('action')
    <a href="{{ route('rooms.show', $room) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
    @if(!$room->bookings()->exists())
    <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
            class="border border-red-300 text-red-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-red-50">
        Delete Room
    </button>
    @endif
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-xl px-8 py-6">

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-400 px-5 py-4 mb-6">
            <p class="text-xs font-medium text-red-600 tracking-widest uppercase mb-2">Please fix the following errors</p>
            <ul class="text-xs text-red-500 space-y-1">
                @foreach($errors->all() as $error)
                    <li>— {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 px-5 py-3 mb-6 text-xs text-red-600 font-medium">
            {{ session('error') }}
        </div>
        @endif

        {{-- Current room info banner --}}
        @php $activeBooking = $room->bookings->where('status', 'active')->first(); @endphp
        <div class="bg-white border border-stone-200 mb-4 px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-0.5">Editing</p>
                <p class="font-serif text-xl text-stone-800">Room {{ $room->room_number }}</p>
                <p class="text-xs text-stone-400 mt-0.5">{{ $room->roomType->name }}</p>
            </div>
            @if($activeBooking)
            <div class="text-right">
                <span class="bg-red-50 text-red-500 text-xs px-2 py-0.5 font-medium">Occupied</span>
                <p class="text-xs text-stone-400 mt-1">{{ $activeBooking->guest->full_name }}</p>
            </div>
            @else
            <span class="bg-primary-light text-primary text-xs px-2 py-0.5 font-medium">
                {{ ucfirst($room->status) }}
            </span>
            @endif
        </div>

        <form method="POST" action="{{ route('rooms.update', $room) }}">
            @csrf
            @method('PUT')

            <div class="bg-white border border-stone-200 mb-4">
                <div class="px-6 py-4 border-b border-stone-100">
                    <p class="text-xs tracking-widest uppercase text-stone-400">Room Details</p>
                </div>
                <div class="px-6 py-5 space-y-4">

                    {{-- Room Number --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Room Number <span class="text-red-400">*</span>
                        </label>
                        <input type="text"
                               name="room_number"
                               value="{{ old('room_number', $room->room_number) }}"
                               placeholder="e.g. 101, A2, Deluxe-1"
                               class="w-full border {{ $errors->has('room_number') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
                        @error('room_number')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Room Type --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Room Type <span class="text-red-400">*</span>
                        </label>
                        <select name="room_type_id"
                                class="w-full border {{ $errors->has('room_type_id') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                            <option value="">— Select type —</option>
                            @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}"
                                    {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                                — Rp {{ number_format($type->price_monthly, 0, ',', '.') }}/mo
                            </option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                            Status <span class="text-red-400">*</span>
                        </label>
                        <select name="status"
                                class="w-full border {{ $errors->has('status') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                            <option value="available"   {{ old('status', $room->status) === 'available'   ? 'selected' : '' }}>Available</option>
                            <option value="occupied"    {{ old('status', $room->status) === 'occupied'    ? 'selected' : '' }}
                                {{ !$activeBooking ? 'disabled' : '' }}>
                                Occupied {{ !$activeBooking ? '(no active booking)' : '' }}
                            </option>
                            <option value="maintenance" {{ old('status', $room->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        @if($activeBooking)
                        <p class="text-xs text-amber-600 mt-1.5">
                            ⚠ This room has an active tenant. Status can only be set to Occupied or Maintenance.
                            To mark as Available, check out the guest first.
                        </p>
                        @endif
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Notes</label>
                        <textarea name="notes"
                                  rows="3"
                                  placeholder="Internal notes about this room…"
                                  class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none">{{ old('notes', $room->notes) }}</textarea>
                    </div>

                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Save Changes
                </button>
                <a href="{{ route('rooms.show', $room) }}"
                   class="border border-stone-300 text-stone-600 px-6 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

{{-- ── Delete Modal ─────────────────────────────────────────────── --}}
@if(!$room->bookings()->exists())
<div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">
        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Danger Zone</p>
            <h3 class="font-serif text-xl text-stone-800">Delete Room {{ $room->room_number }}</h3>
        </div>
        <div class="px-6 py-5">
            <p class="text-sm text-stone-600 leading-relaxed">
                Are you sure you want to delete
                <span class="font-medium text-stone-800">Room {{ $room->room_number }}</span>?
                This cannot be undone.
            </p>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Delete Room
                </button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection