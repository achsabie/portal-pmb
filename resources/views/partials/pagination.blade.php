@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-2 pt-2">
        @if ($paginator->onFirstPage())
            <span class="inline-flex min-h-[40px] items-center justify-center px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-lg opacity-50 cursor-not-allowed" aria-disabled="true">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-[40px] items-center justify-center px-4 py-2 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Sebelumnya
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex min-h-[40px] items-center justify-center px-2 text-on-surface-variant font-label text-label-lg">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center px-3 py-2 rounded border border-primary-container bg-primary-container text-on-primary font-label text-label-lg tabular-nums">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center px-3 py-2 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg tabular-nums hover:bg-surface-container-low transition-colors duration-state-change">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-[40px] items-center justify-center px-4 py-2 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Berikutnya
            </a>
        @else
            <span class="inline-flex min-h-[40px] items-center justify-center px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label text-label-lg opacity-50 cursor-not-allowed" aria-disabled="true">
                Berikutnya
            </span>
        @endif
    </nav>
@endif
