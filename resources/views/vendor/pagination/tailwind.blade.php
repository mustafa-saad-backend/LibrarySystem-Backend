{{-- ترقيم صفحات متناسق مع ألوان وهوية لوحة المكتبة. --}}
@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3" role="navigation" aria-label="Pagination Navigation">
        <p class="text-xs font-medium text-ink-500">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="cursor-default rounded-lg border border-ink-200 bg-[#faf9f5] px-3 py-2 text-xs text-ink-300">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-ink-200 bg-white px-3 py-2 text-xs font-semibold text-ink-700 transition-colors hover:border-brass-300 hover:bg-brass-50">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-xs text-ink-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="rounded-lg border border-[#173b32] bg-[#173b32] px-3 py-2 text-xs font-bold text-white shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="rounded-lg border border-ink-200 bg-white px-3 py-2 text-xs font-semibold text-ink-700 transition-colors hover:border-brass-300 hover:bg-brass-50">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-ink-200 bg-white px-3 py-2 text-xs font-semibold text-ink-700 transition-colors hover:border-brass-300 hover:bg-brass-50">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="cursor-default rounded-lg border border-ink-200 bg-[#faf9f5] px-3 py-2 text-xs text-ink-300">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>
    </nav>
@endif
