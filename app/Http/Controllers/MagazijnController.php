<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    public function index(Request $request)
    {
        return view('magazijn.index', [
            'producten' => $this->paginateArray(Product::getMagazijnOverzicht(), $request),
        ]);
    }
}
