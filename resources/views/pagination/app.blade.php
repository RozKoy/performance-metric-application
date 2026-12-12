@if ($paginator->hasPages())
    <nav class="flex flex-col items-center justify-between gap-3 sm:flex-row" aria-label="{{ __('word.pagination') }}" role="navigation">
        <p class="text-muted-foreground text-sm">
            {{ __('message.common.pagination', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="text-muted-foreground inline-flex h-9 cursor-not-allowed items-center rounded-md border px-3 text-sm opacity-50">
                    {{ __('word.previous') }}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="hover:bg-accent hover:text-accent-foreground inline-flex h-9 items-center rounded-md border px-3 text-sm transition-colors" rel="prev">
                    {{ __('word.previous') }}
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="text-muted-foreground inline-flex h-9 min-w-9 items-center justify-center px-2 text-sm">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="bg-primary text-primary-foreground inline-flex h-9 min-w-9 items-center justify-center rounded-md px-2 text-sm font-medium" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="hover:bg-accent hover:text-accent-foreground inline-flex h-9 min-w-9 items-center justify-center rounded-md border px-2 text-sm transition-colors">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="hover:bg-accent hover:text-accent-foreground inline-flex h-9 items-center rounded-md border px-3 text-sm transition-colors" rel="next">
                    {{ __('word.next') }}
                </a>
            @else
                <span class="text-muted-foreground inline-flex h-9 cursor-not-allowed items-center rounded-md border px-3 text-sm opacity-50">
                    {{ __('word.next') }}
                </span>
            @endif
        </div>
    </nav>
@endif
