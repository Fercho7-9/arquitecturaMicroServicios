<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use App\Services\SearchService;
use App\Services\BookService;
use App\Services\AuthorService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SearchController extends Controller
{
    use ApiResponser;

    private $searchService;
    private $bookService;
    private $authorService;
    private $categoryService;

    public function __construct(
        SearchService $searchService,
        BookService $bookService,
        AuthorService $authorService,
        CategoryService $categoryService
    ) {
        $this->searchService = $searchService;
        $this->bookService = $bookService;
        $this->authorService = $authorService;
        $this->categoryService = $categoryService;
    }

    /**
     * General search endpoint
     * @return Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = $request->query('q', '');
        $filters = [
            'category' => $request->query('category', ''),
            'sort' => $request->query('sort', 'title'),
            'page' => $request->query('page', 1),
            'limit' => $request->query('limit', 15),
        ];

        $results = $this->searchService->search($query, $filters);

        return $this->successResponse($results);
    }

    /**
     * Search books only
     * @return Illuminate\Http\Response
     */
    public function searchBooks(Request $request)
    {
        $query = $request->query('q', '');
        $filters = [
            'category' => $request->query('category', ''),
            'price_min' => $request->query('price_min', ''),
            'price_max' => $request->query('price_max', ''),
            'rating_min' => $request->query('rating_min', ''),
            'sort' => $request->query('sort', 'title'),
            'page' => $request->query('page', 1),
            'limit' => $request->query('limit', 15),
        ];

        $results = $this->searchService->searchBooks($query, $filters);

        return $this->successResponse($results);
    }

    /**
     * Search authors only
     * @return Illuminate\Http\Response
     */
    public function searchAuthors(Request $request)
    {
        $query = $request->query('q', '');
        $filters = [
            'page' => $request->query('page', 1),
            'limit' => $request->query('limit', 15),
        ];

        $results = $this->searchService->searchAuthors($query, $filters);

        return $this->successResponse($results);
    }

    /**
     * Get search suggestions
     * @return Illuminate\Http\Response
     */
    public function suggestions(Request $request)
    {
        $query = $request->query('q', '');

        if (strlen($query) < 2) {
            return $this->successResponse([]);
        }

        $suggestions = $this->searchService->getSuggestions($query);

        return $this->successResponse($suggestions);
    }

    /**
     * Get popular searches/books
     * @return Illuminate\Http\Response
     */
    public function popular(Request $request)
    {
        $limit = $request->query('limit', 10);

        $popular = $this->searchService->getPopular($limit);

        return $this->successResponse($popular);
    }
}
