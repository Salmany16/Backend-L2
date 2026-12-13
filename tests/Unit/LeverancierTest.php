<?php

namespace Tests\Unit;

use App\Models\Leverancier;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LeverancierTest extends TestCase
{
    /**
     * The supplier count is returned as an integer.
     */
    public function test_supplier_count_is_returned_as_an_integer(): void
    {
        DB::expects('select')
            ->once()
            ->with('CALL sp_GetLeveranciersCount()')
            ->andReturn([(object) ['Totaal' => '7']]);

        expect(Leverancier::getCount())->toBe(7);
    }

    /**
     * A supplier lookup returns null when the stored procedure finds no record.
     */
    public function test_supplier_details_return_null_when_no_record_is_found(): void
    {
        DB::expects('select')
            ->once()
            ->with('CALL sp_GetLeverancierDetailsEnAdres(?)', [99])
            ->andReturn([]);

        expect(Leverancier::getDetailsEnAdres(99))->toBeNull();
    }
}
