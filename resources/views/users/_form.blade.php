{{-- resources/views/users/_form.blade.php --}}
{{-- Shared between create and edit. $user is null on create. --}}

{{-- Identity --}}
<div class="bg-white border border-stone-200 mb-4">
    <div class="px-6 py-4 border-b border-stone-100">
        <p class="text-xs tracking-widest uppercase text-stone-400">Account Details</p>
    </div>
    <div class="px-6 py-5 space-y-4">

        {{-- Name --}}
        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                Full Name <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $user->name ?? '') }}"
                   placeholder="Display name"
                   class="w-full border {{ $errors->has('name') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                Email Address <span class="text-red-400">*</span>
            </label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $user->email ?? '') }}"
                   placeholder="user@jimsresidence.com"
                   class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-1.5">
                Role <span class="text-red-400">*</span>
            </label>
            <select name="role"
                    class="w-full border {{ $errors->has('role') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-700 focus:outline-none focus:border-primary appearance-none">
                <option value="">— Select role —</option>
                <option value="admin"   {{ old('role', $user->role ?? '') === 'admin'   ? 'selected' : '' }}>Admin</option>
                <option value="finance" {{ old('role', $user->role ?? '') === 'finance' ? 'selected' : '' }}>Finance</option>
            </select>
            @error('role')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-stone-400 mt-1.5">
                Admin can manage bookings, rooms and guests.
                Finance can approve petty cash and view payment history.
            </p>
        </div>

    </div>
</div>

{{-- Password --}}
<div class="bg-white border border-stone-200 mb-4">
    <div class="px-6 py-4 border-b border-stone-100">
        <p class="text-xs tracking-widest uppercase text-stone-400">Password</p>
    </div>
    <div class="px-6 py-5 space-y-4">

        <div>
            <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                {{ isset($user) ? 'New Password' : 'Password' }}
                @if(!isset($user)) <span class="text-red-400">*</span> @endif
            </label>
            <input type="password"
                   name="password"
                   placeholder="{{ isset($user) ? 'Leave blank to keep current password' : 'Minimum 8 characters' }}"
                   class="w-full border {{ $errors->has('password') ? 'border-red-400' : 'border-stone-200' }} px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
            @error('password')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs tracking-widests uppercase text-stone-400 mb-1.5">
                Confirm Password
                @if(!isset($user)) <span class="text-red-400">*</span> @endif
            </label>
            <input type="password"
                   name="password_confirmation"
                   placeholder="Repeat password"
                   class="w-full border border-stone-200 px-4 py-2 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary">
        </div>

    </div>
</div>