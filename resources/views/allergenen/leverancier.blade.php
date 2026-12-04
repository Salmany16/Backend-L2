<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-gray-200/80 bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="mb-6 text-2xl font-normal text-gray-900">
                    <u>Overzicht leverancier gegevens</u>
                </h1>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] border-collapse border border-gray-200 text-left text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Naam Leverancier</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Contactpersoon</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Mobiel</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Stad</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Straat</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Huisnummer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->Naam }}</td>
                                <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->ContactPersoon }}</td>
                                <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->Mobiel }}</td>
                                @if ($leverancier->ContactId === null)
                                    <td colspan="3" class="border border-gray-200 px-4 py-3 text-gray-700">
                                        Er zijn geen adresgegevens bekend
                                    </td>
                                @else
                                    <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->Stad }}</td>
                                    <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->Straatnaam }}</td>
                                    <td class="border border-gray-200 px-4 py-3 text-gray-900">{{ $leverancier->Huisnummer }}</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-between gap-3">
                    <a
                        href="{{ route('allergenen.index', ['allergeen_id' => request()->query('allergeen_id')]) }}"
                        class="inline-block rounded border border-gray-500 bg-white px-4 py-2 text-gray-800 hover:bg-gray-100"
                    >Terug</a>
                    <a href="{{ route('dashboard') }}" class="inline-block rounded border border-gray-500 bg-white px-4 py-2 text-gray-800 hover:bg-gray-100">
                        Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
