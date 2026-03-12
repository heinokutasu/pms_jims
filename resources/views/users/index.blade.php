@extends('layouts.app')
@section('title', 'Users')
@section('subheading', 'System')
@section('heading', 'Users')

@section('action')
    <a href="{{ route('users.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
        + New User
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mx-8 mt-6 bg-primary-light border-l-4 border-primary px-5 py-3 text-xs text-primary font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mx-8 mt-6 bg-red-50 border-l-4 border-red-400 px-5 py-3 text-xs text-red-600 font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="px-8 py-6">

        {{-- KPI Strip --}}
        @php
            $totalUsers   = $users->count();
            $adminCount   = $users->filter(fn($u) => $u->isAdmin())->count();
            $financeCount = $users->where('role', 'finance')->count();
        @endphp
        <div class="grid grid-cols-3 gap-px bg-stone-200 border border-stone-200 mb-6">
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Users</p>
                <p class="font-serif text-3xl text-stone-800">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Admin</p>
                <p class="font-serif text-3xl text-primary">{{ $adminCount }}</p>
            </div>
            <div class="bg-white px-5 py-4">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Finance</p>
                <p class="font-serif text-3xl text-stone-800">{{ $financeCount }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="border border-stone-200 bg-white">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Name</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Email</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Role</th>
                        <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-medium">Registered</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($users as $user)
                    @php
                        $roleBadge = match($user->role) {
                            'super_admin' => 'bg-stone-800 text-white',
                            'admin'       => 'bg-primary-light text-primary',
                            'finance'     => 'bg-blue-50 text-blue-600',
                            default       => 'bg-stone-100 text-stone-500',
                        };
                        $roleLabel = match($user->role) {
                            'super_admin' => 'Super Admin',
                            'admin'       => 'Admin',
                            'finance'     => 'Finance',
                            default       => ucfirst($user->role),
                        };
                        $isMe = $user->id === auth()->id();
                    @endphp
                    <tr class="hover:bg-stone-50 transition-colors">

                        {{-- Name --}}
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-stone-800">{{ $user->name }}</span>
                                @if($isMe)
                                    <span class="text-xs bg-stone-100 text-stone-400 px-1.5 py-0.5">You</span>
                                @endif
                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="px-5 py-3.5 text-stone-500">{{ $user->email }}</td>

                        {{-- Role --}}
                        <td class="px-5 py-3.5">
                            <span class="{{ $roleBadge }} text-xs px-2 py-0.5 font-medium">
                                {{ $roleLabel }}
                            </span>
                        </td>

                        {{-- Registered --}}
                        <td class="px-5 py-3.5 text-stone-400">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-4">
                                @if(!$user->isSuperAdmin())
                                    <a href="{{ route('users.edit', $user) }}"
                                       class="text-xs text-stone-400 hover:text-primary tracking-widest uppercase">
                                        Edit
                                    </a>
                                    @if(!$isMe)
                                    <button onclick="openDeleteModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                            class="text-xs text-stone-400 hover:text-red-500 tracking-widest uppercase">
                                        Delete
                                    </button>
                                    @endif
                                @else
                                    <span class="text-xs text-stone-300 tracking-widest uppercase">Protected</span>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <p class="text-sm text-stone-400 tracking-wide">No users found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- ── Delete Modal ─────────────────────────────────────────────── --}}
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
                <span class="font-medium text-stone-800" id="delete-user-name">—</span>?
                This action cannot be undone.
            </p>
        </div>

        <div class="px-6 pb-6 flex gap-3">
            <button onclick="document.getElementById('delete-modal').classList.add('hidden')"
                    class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                Cancel
            </button>
            <form id="delete-form" method="POST" action="" class="flex-1">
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
@endsection

@push('scripts')
<script>
function openDeleteModal(id, name) {
    document.getElementById('delete-user-name').textContent = name;
    document.getElementById('delete-form').action = '{{ url("users") }}/' + id;
    document.getElementById('delete-modal').classList.remove('hidden');
}
</script>
@endpush