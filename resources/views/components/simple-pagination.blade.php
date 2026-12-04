@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Paginering" class="mt-4 flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="inline-flex min-w-8 justify-center border border-gray-500 bg-white px-2 py-1 text-sm text-gray-400">
                &laquo;
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-w-8 justify-center border border-gray-500 bg-white px-2 py-1 text-sm text-gray-800 hover:bg-gray-100">
                &laquo;
            </a>
        @endif

        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span aria-current="page" class="inline-flex min-w-8 justify-center border border-gray-500 bg-gray-200 px-2 py-1 text-sm text-gray-800">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}" class="inline-flex min-w-8 justify-center border border-gray-500 bg-white px-2 py-1 text-sm text-gray-800 hover:bg-gray-100">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-w-8 justify-center border border-gray-500 bg-white px-2 py-1 text-sm text-gray-800 hover:bg-gray-100">
                &raquo;
            </a>
        @else
            <span aria-disabled="true" class="inline-flex min-w-8 justify-center border border-gray-500 bg-white px-2 py-1 text-sm text-gray-400">
                &raquo;
            </span>
        @endif

        <span class="ml-2 text-sm text-gray-700">
            Pagina {{ $paginator->currentPage() }} van {{ $paginator->lastPage() }}
        </span>
    </nav>
@endif
