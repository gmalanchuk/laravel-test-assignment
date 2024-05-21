<?php

namespace App\Services;

use Doctrine\ORM\Tools\Pagination\Paginator;
use Illuminate\Http\Request;

class PaginationService
{
    public function paginate($queryBuilder, Request $request, $pageSize = 10)
    {
        // Get the current page or 1
        $page = $request->query->getInt('page', 1);

        $paginator = new Paginator($queryBuilder);

        // Get the current page results
        $currentPageResults = array_slice($paginator->getIterator()->getArrayCopy(), ($page-1)*$pageSize, $pageSize);

        // Create a new Laravel collection from the results and return
        return collect($currentPageResults);
    }
}
