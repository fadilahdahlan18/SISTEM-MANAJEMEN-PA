<div class="px-5 py-3.5 border-t border-[#EFECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[12.5px] text-stone-500">
    <div>
        Menampilkan <span class="font-medium text-stone-700">{{ $paginator->firstItem() ?? 0 }}</span> - <span class="font-medium text-stone-700">{{ $paginator->lastItem() ?? 0 }}</span> dari <span class="font-medium text-stone-700">{{ $paginator->total() }}</span> data
    </div>

    @if($paginator->hasPages())
        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();
            $pages = [];
            for ($i = 1; $i <= $last; $i++) {
                if ($i === 1 || $i === $last || abs($i - $current) <= 1 || ($current <= 3 && $i <= 4) || ($current >= $last - 2 && $i >= $last - 3)) {
                    $pages[] = $i;
                }
            }
            $pages = array_values(array_unique($pages));
        @endphp
        <nav class="flex items-center gap-1.5" aria-label="Pagination">
            @if($paginator->onFirstPage())
                <span class="w-8 h-8 rounded-lg border border-[#E7E3DC] bg-stone-50 text-stone-300 flex items-center justify-center">&lsaquo;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 flex items-center justify-center transition-colors">&lsaquo;</a>
            @endif

            @php $prev = null; @endphp
            @foreach($pages as $page)
                @if($prev !== null && $page - $prev > 1)
                    <span class="w-8 h-8 flex items-center justify-center text-stone-400">...</span>
                @endif

                @if($page === $current)
                    <span class="w-8 h-8 rounded-lg bg-[#5A4232] text-white font-semibold flex items-center justify-center text-xs">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 font-medium flex items-center justify-center text-xs transition-colors">{{ $page }}</a>
                @endif

                @php $prev = $page; @endphp
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 flex items-center justify-center transition-colors">&rsaquo;</a>
            @else
                <span class="w-8 h-8 rounded-lg border border-[#E7E3DC] bg-stone-50 text-stone-300 flex items-center justify-center">&rsaquo;</span>
            @endif
        </nav>
    @endif
</div>
