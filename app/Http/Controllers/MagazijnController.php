<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    public function index(Request $request)
    {
        $producten = Product::getMagazijnOverzichtPaginering(
            $this->paginationOffset($request),
            self::RECORDS_PER_PAGE
        );

        return view('magazijn.index', [
            'producten' => $this->paginateStoredProcedureResults(
                $producten,
                Product::getMagazijnOverzichtCount(),
                $request
            ),
        ]);
    }
}
