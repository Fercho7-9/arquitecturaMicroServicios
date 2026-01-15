<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\SearchService;

class SearchController extends Controller
{
    use ApiResponser;

    /**
     * The service to consume the search service
     * @var SearchService
     */
    public $searchService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * General search
     * @return Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $params = $request->all();
        return $this->successResponse($this->searchService->search($params));
    }

    /**
     * Search books
     * @return Illuminate\Http\Response
     */
    public function searchBooks(Request $request)
    {
        $params = $request->all();
        return $this->successResponse($this->searchService->searchBooks($params));
    }

    /**
     * Search authors
     * @return Illuminate\Http\Response
     */
    public function searchAuthors(Request $request)
    {
        $params = $request->all();
        return $this->successResponse($this->searchService->searchAuthors($params));
    }

    /**
     * Search suggestions
     * @return Illuminate\Http\Response
     */
    public function suggestions(Request $request)
    {
        $params = $request->all();
        return $this->successResponse($this->searchService->suggestions($params));
    }

    /**
     * Popular searches
     * @return Illuminate\Http\Response
     */
    public function popular(Request $request)
    {
        $params = $request->all();
        return $this->successResponse($this->searchService->popular($params));
    }
}
