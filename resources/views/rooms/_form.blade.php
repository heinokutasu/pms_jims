<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kamar <span class="text-red-500">*</span></label>
    <select name="room_type_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">-- Pilih Tipe Kamar --</option>
        @foreach($roomTypes as $rt)
        <option value="{{ $rt->id }}" {{ old('room_type_id', $room->room_type_id ?? '') == $rt->id ? 'selected' : '' }}>
            {{ $rt->name }} (Rp {{ number_format($rt->price_monthly, 0, ',', '.') }}/bln)
        </option>
        @endforeach
    </select>
    @error('room_type_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Kamar <span class="text-red-500">*</span></label>
    <input type="text" name="room_number" value="{{ old('room_number', $room->room_number ?? '') }}" required
           placeholder="Contoh: 101, A-02"
           class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    @error('room_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
    <select name="status" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @if(isset($room) && $room->activeBooking()->exists())
            {{-- Room has active tenant: can only toggle between occupied and maintenance --}}
            <option value="occupied"    {{ old('status', $room->status) === 'occupied'    ? 'selected' : '' }}>Terisi</option>
            <option value="maintenance" {{ old('status', $room->status) === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
            <p class="text-xs text-slate-400 mt-1">Kamar memiliki penyewa aktif. Untuk mengosongkan, lakukan check-out dari menu Penyewaan.</p>
        @else
            {{-- No active tenant: can only toggle between available and maintenance --}}
            <option value="available"   {{ old('status', $room->status ?? 'available') === 'available'   ? 'selected' : '' }}>Kosong</option>
            <option value="maintenance" {{ old('status', $room->status ?? '') === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
        @endif
    </select>
    @if(isset($room) && $room->activeBooking()->exists())
    <p class="text-xs text-slate-400 mt-1">
        Penyewa aktif: <span class="font-medium text-slate-600">{{ $room->activeBooking->guest->full_name }}</span>.
        Untuk mengosongkan kamar, lakukan check-out dari menu Penyewaan.
    </p>
    @endif
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
    <textarea name="notes" rows="2" placeholder="Keterangan tambahan (opsional)"
              class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes', $room->notes ?? '') }}</textarea>
</div>
