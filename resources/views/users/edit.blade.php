@extends('layouts.app')
@section('title', 'Edit User')
@section('subheading', 'System')
@section('heading', 'Edit User')

@section('action')
    <a href="{{ route('users.index') }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>

    {{-- Delete button — not for own account --}}
    @if($user->id !== auth()->id())
    <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
            class="border border-red-300 text-red-500 px-5 py-2 text-xs tracking-widest uppercase hover:bg-red-50">
        Delete User
    </button>
    @endif
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-2xl px-8 py-6">

        {{-- Flash / validation errors --}}
        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 px-5 py-3 mb-6 text-xs text-red-600 font-medium">
            {{ session('error') }}
        </div>
        @endif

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

        {{-- Current user info banner --}}
        <div class="bg-white border border-stone-200 mb-4 px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-0.5">Editing</p>
                <p class="font-serif text-xl text-stone-800">{{ $user->name }}</p>
                <p class="text-xs text-stone-400 mt-0.5">{{ $user->email }}</p>
            </div>
            <div class="text-right">
                @php
                    $roleBadge = match($user->role) {
                        'admin'   => 'bg-primary-light text-primary',
                        'finance' => 'bg-blue-50 text-blue-600',
                        default   => 'bg-stone-100 text-stone-500',
                    };
                    $roleLabel = match($user->role) {
                        'admin'   => 'Admin',
                        'finance' => 'Finance',
                        default   => ucfirst($user->role),
                    };
                @endphp
                <span class="{{ $roleBadge }} text-xs px-2 py-0.5 font-medium">{{ $roleLabel }}</span>
                <p class="text-xs text-stone-400 mt-1">Since {{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            @include('users._form') {{-- $user passed automatically --}}

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Save Changes
                </button>
                <a href="{{ route('users.index') }}"
                   class="border border-stone-300 text-stone-600 px-6 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>

{{-- ── Delete Modal ─────────────────────────────────────────────── --}}
@if($user->id !== auth()->id())
<div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) this.classList.add('hidden')">

    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-red-400 mb-1">Danger Zone</p>
            <h3 class="font-serif text-xl text-stone-800">Delete User</h3>
        </div>

        <div class="px-6 py-5">
            <p class="text-sm text-stone-600 leading-relaxed">
                Are you sure you want to delete
                <span class="font-medium text-stone-800">{{ $user->name }}</span>?
                This action cannot be undone.
            </p>
        </div>

        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('users.destroy', $user) }}" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-red-500 text-white py-2 text-xs tracking-widest uppercase hover:bg-red-600">
                    Delete
                </button>
            </form>
        </div>

    </div>
</div>
@endif
@endsection