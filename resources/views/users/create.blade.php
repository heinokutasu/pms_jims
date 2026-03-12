@extends('layouts.app')
@section('title', 'New User')
@section('subheading', 'System')
@section('heading', 'New User')

@section('action')
    <a href="{{ route('users.index') }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-2xl px-8 py-6">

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

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            @include('users._form') {{-- $user is null here --}}

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Create User
                </button>
                <a href="{{ route('users.index') }}"
                   class="border border-stone-300 text-stone-600 px-6 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>
@endsection