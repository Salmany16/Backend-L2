<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected const RECORDS_PER_PAGE = 4;

    /**
     * @param  array<int, object>  $items
     */
    protected function paginateStoredProcedureResults(array $items, int $total, Request $request): LengthAwarePaginator
    {
        $page = $this->currentPaginationPage($request);
        $query = $request->query();
        unset($query['page']);

        return new LengthAwarePaginator(
            $items,
            $total,
            self::RECORDS_PER_PAGE,
            $page,
            [
                'path' => $request->url(),
                'query' => $query,
            ]
        );
    }

    protected function paginationOffset(Request $request): int
    {
        return ($this->currentPaginationPage($request) - 1) * self::RECORDS_PER_PAGE;
    }

    private function currentPaginationPage(Request $request): int
    {
        return max(1, (int) $request->query('page', 1));
    }
}
