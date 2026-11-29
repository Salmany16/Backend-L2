<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected function paginateArray(array $items, Request $request, int $perPage = 4): LengthAwarePaginator
    {
        $total = count($items);
        $lastPage = max((int) ceil($total / $perPage), 1);
        $page = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);

        return new LengthAwarePaginator(
            array_slice($items, ($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }
}
