<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Allergeen extends Model
{
    use HasFactory;

    protected $table = 'Allergeen';

    protected $primaryKey = 'Id';

    public const CREATED_AT = 'DatumAangemaakt';

    public const UPDATED_AT = 'DatumGewijzigd';

    /**
     * Stored Procedure: sp_GetActieveAllergenen
     *
     * @return array<int, object>
     */
    public static function getActieveAllergenen(): array
    {
        return DB::select('CALL sp_GetActieveAllergenen()');
    }

    /**
     * Stored Procedure: sp_GetAllergenenOverzichtPaginering
     *
     * @return array<int, object>
     */
    public static function getOverzichtPaginering(?int $allergeenId, int $offset, int $limit): array
    {
        return DB::select('CALL sp_GetAllergenenOverzichtPaginering(?, ?, ?)', [$allergeenId, $offset, $limit]);
    }

    /**
     * Stored Procedure: sp_GetAllergenenOverzichtCount
     */
    public static function getOverzichtCount(?int $allergeenId): int
    {
        return (int) (DB::select('CALL sp_GetAllergenenOverzichtCount(?)', [$allergeenId])[0]->Totaal ?? 0);
    }

    /**
     * Stored Procedure: sp_GetAllergenenPerProduct
     */
    public static function getAllergenenVoorProduct(int $productId): array
    {
        return DB::select('CALL sp_GetAllergenenPerProduct(?)', [$productId]);
    }

    /**
     * Stored Procedure: sp_GetAllergenenPerProductPaginering
     */
    public static function getAllergenenVoorProductPaginering(int $productId, int $offset, int $limit): array
    {
        return DB::select('CALL sp_GetAllergenenPerProductPaginering(?, ?, ?)', [$productId, $offset, $limit]);
    }

    /**
     * Stored Procedure: sp_GetAllergenenPerProductCount
     */
    public static function getAllergenenVoorProductCount(int $productId): int
    {
        return (int) (DB::select('CALL sp_GetAllergenenPerProductCount(?)', [$productId])[0]->Totaal ?? 0);
    }
}
