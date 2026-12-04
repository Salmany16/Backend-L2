<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AllergeenController extends Controller
{
    public function index(Request $request): View
    {
        $allergenen = Allergeen::getActieveAllergenen();
        $validAllergeenIds = array_map(
            static fn (object $allergeen): int => (int) $allergeen->Id,
            $allergenen
        );
        $validated = $request->validate([
            'allergeen_id' => ['nullable', 'integer', Rule::in($validAllergeenIds)],
        ], [
            'allergeen_id.in' => 'Selecteer een geldig allergeen.',
        ]);
        $allergeenId = isset($validated['allergeen_id']) ? (int) $validated['allergeen_id'] : null;
        $totaalProducten = Allergeen::getOverzichtCount($allergeenId);

        $producten = Allergeen::getOverzichtPaginering(
            $allergeenId,
            $this->paginationOffset($request),
            self::RECORDS_PER_PAGE
        );

        return view('allergenen.index', [
            'allergenen' => $allergenen,
            'producten' => $this->paginateStoredProcedureResults($producten, $totaalProducten, $request),
            'selectedAllergeenId' => $allergeenId,
        ]);
    }

    public function showLeverancier(int $leverancierId): View
    {
        $leverancier = Leverancier::getDetailsEnAdres($leverancierId);
        abort_if(! $leverancier, 404);

        return view('allergenen.leverancier', [
            'leverancier' => $leverancier,
        ]);
    }

    public function show(Request $request, int $productId)
    {
        $product = Product::getById($productId);
        abort_if(! $product, 404);

        $allergenen = Allergeen::getAllergenenVoorProductPaginering(
            $productId,
            $this->paginationOffset($request),
            self::RECORDS_PER_PAGE
        );
        $totaalAllergenen = Allergeen::getAllergenenVoorProductCount($productId);
        $heeftAllergenen = $totaalAllergenen > 0;

        return view('allergeen.show', [
            'product' => $product,
            'allergenen' => $this->paginateStoredProcedureResults($allergenen, $totaalAllergenen, $request),
            'heeftAllergenen' => $heeftAllergenen,
            'geenAllergenenMelding' => $heeftAllergenen ? '' : 'In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken',
        ]);
    }
}
