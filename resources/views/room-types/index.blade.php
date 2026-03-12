@extends('layouts.app')
@section('title', 'Room Types')
@section('subheading', 'Management')
@section('heading', 'Room Types')

@section('action')
    <a href="{{ route('room-types.create') }}"
       class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark transition-colors">
        + Add Type
    </a>
@endsection

@section('content')
<div class="overflow-y-auto p-8 flex-1">

    {{-- Flash --}}
    @if(session('success'))
    <div class="mb-6 border border-primary-light bg-primary-light px-5 py-3 text-sm text-primary flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-primary opacity-60 hover:opacity-100 text-lg leading-none">×</button>
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-600 flex items-center justify-between">
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="opacity-60 hover:opacity-100 text-lg leading-none">×</button>
    </div>
    @endif

    {{-- KPI Strip --}}
    <div class="grid grid-cols-3 gap-px bg-stone-200 border border-stone-200 mb-8">
        <div class="bg-white px-5 py-4">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Total Types</p>
            <p class="font-serif text-3xl text-stone-800">{{ $roomTypes->total() }}</p>
        </div>
        <div class="bg-white px-5 py-4">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">With Daily Rate</p>
            <p class="font-serif text-3xl text-stone-800">{{ $roomTypes->getCollection()->whereNotNull('price_daily')->count() }}</p>
        </div>
        <div class="bg-white px-5 py-4">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">With Weekly Rate</p>
            <p class="font-serif text-3xl text-stone-800">{{ $roomTypes->getCollection()->whereNotNull('price_weekly')->count() }}</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="border border-stone-200">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-200 bg-stone-50">
                    <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Name</th>
                    <th class="text-left px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Description</th>
                    <th class="text-right px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Daily</th>
                    <th class="text-right px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Weekly</th>
                    <th class="text-right px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Monthly</th>
                    <th class="text-center px-5 py-3 text-xs tracking-widest uppercase text-stone-400 font-normal">Rooms</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($roomTypes as $type)
                <tr class="hover:bg-stone-50 transition-colors group">
                    <td class="px-5 py-4">
                        <p class="font-medium text-stone-800">{{ $type->name }}</p>
                    </td>
                    <td class="px-5 py-4 max-w-xs">
                        @if($type->description)
                            @php $features = array_filter(array_map('trim', explode('|', $type->description))); @endphp
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice($features, 0, 3) as $f)
                                <span class="bg-stone-100 text-stone-500 text-xs px-2 py-0.5">{{ $f }}</span>
                                @endforeach
                                @if(count($features) > 3)
                                <span class="text-stone-400 text-xs py-0.5">+{{ count($features) - 3 }} more</span>
                                @endif
                            </div>
                        @else
                            <span class="text-stone-300 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right text-stone-500 text-xs">
                        {{ $type->price_daily ? 'Rp ' . number_format($type->price_daily, 0, ',', '.') : '—' }}
                    </td>
                    <td class="px-5 py-4 text-right text-stone-500 text-xs">
                        {{ $type->price_weekly ? 'Rp ' . number_format($type->price_weekly, 0, ',', '.') : '—' }}
                    </td>
                    <td class="px-5 py-4 text-right font-medium text-stone-800 text-xs">
                        Rp {{ number_format($type->price_monthly, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="bg-stone-100 text-stone-600 text-xs px-2.5 py-1">{{ $type->rooms_count }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('room-types.edit', $type) }}"
                               class="text-xs tracking-widest uppercase text-stone-400 hover:text-primary transition-colors">Edit</a>
                            <div class="w-px h-3 bg-stone-200"></div>
                            <button onclick="openDelete({{ $type->id }}, '{{ addslashes($type->name) }}', {{ $type->rooms_count }})"
                                    class="text-xs tracking-widest uppercase text-stone-400 hover:text-red-500 transition-colors">Delete</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center text-stone-400 text-sm">
                        No room types yet. <a href="{{ route('room-types.create') }}" class="text-primary underline">Add one</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($roomTypes->hasPages())
    <div class="mt-5 flex items-center gap-2">
        <div class="flex gap-px border border-stone-200">
            @if($roomTypes->onFirstPage())
                <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">← Prev</span>
            @else
                <a href="{{ $roomTypes->previousPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">← Prev</a>
            @endif
            @foreach($roomTypes->getUrlRange(max(1, $roomTypes->currentPage()-2), min($roomTypes->lastPage(), $roomTypes->currentPage()+2)) as $page => $url)
                <a href="{{ $url }}" class="px-4 py-1.5 text-xs {{ $page == $roomTypes->currentPage() ? 'bg-primary text-white' : 'text-stone-500 bg-white hover:bg-stone-50' }}">{{ $page }}</a>
            @endforeach
            @if($roomTypes->hasMorePages())
                <a href="{{ $roomTypes->nextPageUrl() }}" class="px-4 py-1.5 text-xs text-stone-500 bg-white hover:bg-stone-50">Next →</a>
            @else
                <span class="px-4 py-1.5 text-xs text-stone-300 bg-white cursor-not-allowed">Next →</span>
            @endif
        </div>
        <p class="text-xs text-stone-400">{{ $roomTypes->firstItem() }}–{{ $roomTypes->lastItem() }} of {{ $roomTypes->total() }}</p>
    </div>
    @endif

</div>

{{-- ── Delete Modal ──────────────────────────────────────────────── --}}
<div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target===this) closeDelete()">
    <div class="absolute inset-0 bg-stone-900 opacity-40"></div>
    <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">
        <div class="px-6 pt-6 pb-4 border-b border-stone-100">
            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Confirm Delete</p>
            <h3 class="font-serif text-xl text-stone-900">Delete Room Type</h3>
        </div>
        <div class="px-6 py-5">
            <p class="text-sm text-stone-600" id="delete-msg">Are you sure?</p>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="closeDelete()"
                    class="flex-1 border border-stone-200 text-stone-500 py-2 text-xs tracking-widest uppercase hover:bg-stone-50 transition-colors">
                Cancel
            </button>
            <form id="delete-form" method="POST">
                @csrf @method('DELETE')
                <button type="submit"
                        class="flex-1 bg-red-500 text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-red-600 transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openDelete(id, name, roomCount) {
    const msg = roomCount > 0
        ? `Cannot delete <strong>${name}</strong> — it still has ${roomCount} room(s) assigned. Remove the rooms first.`
        : `Delete <strong>${name}</strong>? This cannot be undone.`;
    document.getElementById('delete-msg').innerHTML = msg;
    document.getElementById('delete-form').action = `/room-types/${id}`;

    // Disable submit if has rooms
    document.getElementById('delete-form').querySelector('button').disabled = roomCount > 0;
    document.getElementById('delete-form').querySelector('button').classList.toggle('opacity-40', roomCount > 0);

    document.getElementById('delete-modal').classList.remove('hidden');
}
function closeDelete() {
    document.getElementById('delete-modal').classList.add('hidden');
}
</script>
@endpush