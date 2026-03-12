@if ($paginator->hasPages())
<div class="px-6 py-4 border-t border-stone-100 flex items-center justify-between">
    <p class="text-xs text-stone-400">
        Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        <span class="text-stone-300 mx-1">·</span>
        {{ $paginator->total() }} data
    </p>
    <div class="flex gap-px">

        {{-- Prev --}}
        @if($paginator->onFirstPage())
            <span class="px-3 py-1.5 text-xs border border-stone-200 text-stone-300 cursor-not-allowed">
                Prev
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="px-3 py-1.5 text-xs border border-stone-200 text-stone-600 hover:bg-stone-50 transition">
                Prev
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach($elements as $element)
            {{-- Dots --}}
            @if(is_string($element))
                <span class="px-3 py-1.5 text-xs border border-stone-200 text-stone-400">
                    {{ $element }}
                </span>
            @endif

            {{-- Page links --}}
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $paginator->currentPage())
                        <span class="px-3 py-1.5 text-xs border border-primary bg-primary text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-1.5 text-xs border border-stone-200 text-stone-600 hover:bg-stone-50 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="px-3 py-1.5 text-xs border border-stone-200 text-stone-600 hover:bg-stone-50 transition">
                Next
            </a>
        @else
            <span class="px-3 py-1.5 text-xs border border-stone-200 text-stone-300 cursor-not-allowed">
                Next
            </span>
        @endif

    </div>
</div>
@endif