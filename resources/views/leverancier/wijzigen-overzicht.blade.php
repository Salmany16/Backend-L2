<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">

                <h1 class="text-2xl font-normal mb-6">
                    <u>Overzicht Leveranciers</u>
                </h1>

                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-black text-left text-base">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam</th>
                            <th class="border border-black p-2 font-normal">Contactpersoon</th>
                            <th class="border border-black p-2 font-normal">Leveranciernummer</th>
                            <th class="border border-black p-2 font-normal">Mobiel</th>
                            <th class="border border-black p-2 font-normal text-center">Leverancier Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leveranciers as $leverancier)
                            <tr>
                                <td class="border border-black p-2">{{ $leverancier->Naam }}</td>
                                <td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td>
                                <td class="border border-black p-2">{{ $leverancier->LeverancierNummer }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Mobiel }}</td>
                                <td class="border border-black p-2 text-center text-xl">
                                    <a href="{{ route('leverancier.details', $leverancier->Id) }}" title="Leverancier Details bekijken" class="hover:opacity-75">
                                        ✏️
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border border-black p-3 text-center text-gray-500">
                                    Geen leveranciers gevonden
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Server-side pagination (max 4 records per page) --}}
                <div class="mt-4 flex justify-between items-center">
                    <div class="sr-only">
                        Pagina {{ $leveranciers->currentPage() }} van {{ $leveranciers->lastPage() }}
                    </div>

                    <div class="flex gap-1">
                        @if ($leveranciers->onFirstPage())
                            <span aria-label="Vorige pagina" aria-disabled="true" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-white text-xs text-gray-400 cursor-not-allowed">&lt;</span>
                        @else
                            <a href="{{ $leveranciers->previousPageUrl() }}" aria-label="Vorige pagina" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-white text-xs text-gray-800 hover:bg-gray-100">&lt;</a>
                        @endif

                        @for ($i = 1; $i <= $leveranciers->lastPage(); $i++)
                            @if ($i == $leveranciers->currentPage())
                                <span aria-current="page" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-gray-100 text-xs text-gray-800">{{ $i }}</span>
                            @else
                                <a href="{{ $leveranciers->url($i) }}" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-white text-xs text-gray-800 hover:bg-gray-100">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($leveranciers->hasMorePages())
                            <a href="{{ $leveranciers->nextPageUrl() }}" aria-label="Volgende pagina" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-white text-xs text-gray-800 hover:bg-gray-100">&gt;</a>
                        @else
                            <span aria-label="Volgende pagina" aria-disabled="true" class="flex h-5 w-5 items-center justify-center border border-gray-500 bg-white text-xs text-gray-400 cursor-not-allowed">&gt;</span>
                        @endif
                    </div>

                    <a href="{{ route('dashboard') }}" class="inline-block border border-gray-500 bg-white px-3 py-1 text-xs text-gray-800 hover:bg-gray-100">
                        home
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
