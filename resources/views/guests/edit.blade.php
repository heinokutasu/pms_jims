@extends('layouts.app')
@section('title', $guest->full_name)
@section('subheading', 'Edit Guest')
@section('heading', $guest->full_name)

@section('action')
    <a href="{{ route('guests.show', $guest) }}"
       class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-50">
        ← Back
    </a>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto">
    <div class="max-w-2xl px-8 py-6">

        {{-- Validation error summary --}}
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

        <form method="POST" action="{{ route('guests.update', $guest) }}">
            @csrf
            @method('PUT')
            @include('guests._form')  {{-- $guest is passed from controller --}}
            <div class="flex gap-3">
                <button type="submit" class="bg-primary text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Update Guest
                </button>
            </div>
        </form>
    </div>
</div>
@endsection