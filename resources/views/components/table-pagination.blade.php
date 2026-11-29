@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="mt-4 flex items-center justify-between" aria-label="Paginering">
        <p class="sr-only">Pagina {{ $paginator->currentPage() }} van {{ $paginator->lastPage() }}</p>

        <div class="flex gap-1">
            @if ($paginator->onFirstPage())
                <span aria-label="Vorige pagina" aria-disabled="true" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-white text-sm text-gray-400 cursor-not-allowed">&lt;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" aria-label="Vorige pagina" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-white text-sm text-gray-800 hover:bg-gray-100">&lt;</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-gray-100 text-sm text-gray-800">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-white text-sm text-gray-800 hover:bg-gray-100">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" aria-label="Volgende pagina" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-white text-sm text-gray-800 hover:bg-gray-100">&gt;</a>
            @else
                <span aria-label="Volgende pagina" aria-disabled="true" class="flex h-7 w-7 items-center justify-center border border-gray-500 bg-white text-sm text-gray-400 cursor-not-allowed">&gt;</span>
            @endif
        </div>
    </nav>
@endif
