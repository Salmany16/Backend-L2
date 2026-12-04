<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-gray-200/80 bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="mb-5 text-2xl font-normal text-gray-900">
                    <u>Overzicht Allergenen</u>
                </h1>

                <form method="GET" action="{{ route('allergenen.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="allergeen_id" class="text-sm font-medium text-gray-800">Allergeen:</label>
                        <select id="allergeen_id" name="allergeen_id" class="min-w-56 rounded border-gray-400 text-gray-900">
                            <option value="">Alle allergenen</option>
                            @foreach ($allergenen as $allergeen)
                                <option value="{{ $allergeen->Id }}" @selected((string) $selectedAllergeenId === (string) $allergeen->Id)>
                                    {{ $allergeen->Naam }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                        Maak selectie
                    </button>
                </form>

                @error('allergeen_id')
                    <p class="mb-4 text-sm text-red-700">{{ $message }}</p>
                @enderror

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 text-left text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Naam Product</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Naam Allergeen</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Omschrijving</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 font-bold text-gray-900">Aantal Aanwezig</th>
                                <th scope="col" class="border border-gray-200 px-4 py-2.5 text-center font-bold text-gray-900">Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-200 px-4 py-2 text-gray-900">{{ $product->ProductNaam }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-gray-900">{{ $product->AllergeenNaam }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-gray-900">{{ $product->Omschrijving }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-gray-900">{{ $product->AantalAanwezig ?? '-' }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-center">
                                        @if ($product->LeverancierId)
                                            <a
                                                href="{{ route('allergenen.leverancier', ['leverancierId' => $product->LeverancierId, 'allergeen_id' => $selectedAllergeenId]) }}"
                                                aria-label="Leveranciersgegevens voor {{ $product->ProductNaam }}"
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-gray-500 font-bold text-blue-700 hover:bg-gray-100"
                                            >?</a>
                                        @else
                                            <span aria-label="Geen leveranciersgegevens beschikbaar" class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-200 px-4 py-4 text-center italic text-gray-700">
                                        Geen producten met dit allergeen gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-simple-pagination :paginator="$producten" />

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="inline-block rounded bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">
                        Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
