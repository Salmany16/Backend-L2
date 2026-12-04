<?php

namespace Tests\Unit;

use App\Models\Allergeen;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AllergeenTest extends TestCase
{
    public function test_allergen_overview_uses_the_selected_filter_and_page_window(): void
    {
        $product = (object) [
            'ProductId' => 12,
            'ProductNaam' => 'Kruis Drop',
        ];

        DB::expects('select')
            ->once()
            ->with('CALL sp_GetAllergenenOverzichtPaginering(?, ?, ?)', [4, 4, 4])
            ->andReturn([$product]);

        expect(Allergeen::getOverzichtPaginering(4, 4, 4))->toBe([$product]);
    }

    public function test_allergen_overview_count_is_returned_as_an_integer_without_a_filter(): void
    {
        DB::expects('select')
            ->once()
            ->with('CALL sp_GetAllergenenOverzichtCount(?)', [null])
            ->andReturn([(object) ['Totaal' => '8']]);

        expect(Allergeen::getOverzichtCount(null))->toBe(8);
    }
}
