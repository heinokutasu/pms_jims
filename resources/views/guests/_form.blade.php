{{-- Identity --}}
<div class="bg-white border border-stone-200 mb-4">
    <div class="px-6 py-4 border-b border-stone-100">
        <p class="text-xs tracking-widest uppercase text-stone-400">Identity</p>
    </div>
    <div class="px-6 py-5 space-y-4">

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                Full Name <span class="text-red-400">*</span>
            </label>
            <input type="text" name="full_name"
                   value="{{ old('full_name', $guest->full_name ?? '') }}"
                   placeholder="As shown on ID"
                   class="w-full border {{ $errors->has('full_name') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('full_name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                KTP / ID Number
            </label>
            <input type="text" name="ktp_number"
                   value="{{ old('ktp_number', $guest->ktp_number ?? '') }}"
                   placeholder="National ID number"
                   class="w-full border {{ $errors->has('ktp_number') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary font-mono">
            @error('ktp_number')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                Nationality
            </label>
            <input type="text" name="nationality"
                   value="{{ old('nationality', $guest->nationality ?? '') }}"
                   placeholder="e.g. Indonesian, Japanese"
                   class="w-full border {{ $errors->has('nationality') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('nationality')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- Contact --}}
<div class="bg-white border border-stone-200 mb-4">
    <div class="px-6 py-4 border-b border-stone-100">
        <p class="text-xs tracking-widest uppercase text-stone-400">Contact</p>
    </div>
    <div class="px-6 py-5 space-y-4">

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Phone Number</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $guest->phone ?? '') }}"
                   placeholder="+62 812 xxxx xxxx"
                   class="w-full border {{ $errors->has('phone') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('phone')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email', $guest->email ?? '') }}"
                   placeholder="guest@email.com"
                   class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">Address</label>
            <textarea name="address" rows="3"
                      placeholder="Home address"
                      class="w-full border {{ $errors->has('address') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary resize-none">{{ old('address', $guest->address ?? '') }}</textarea>
            @error('address')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>