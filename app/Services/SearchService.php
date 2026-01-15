<?php

namespace App\Services;

class SearchService
{
    private $books;
    private $authors;
    private $cache = [];

    public function __construct(BookService $bookService, AuthorService $authorService)
    {
        $this->bookService = $bookService;
        $this->authorService = $authorService;
    }

    /**
     * Perform a general search across books and authors
     * @return array
     */
    public function search($query, $filters = [])
    {
        try {
            $books = $this->searchBooks($query, $filters);
            $authors = $this->searchAuthors($query, $filters);

            return [
                'books' => $books,
                'authors' => $authors,
            ];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Search books with filters
     * @return array
     */
    public function searchBooks($query, $filters = [])
    {
        try {
            $books = $this->bookService->obtainBooks();

            if (!is_array($books)) {
                $books = [];
            }

            $results = array_filter($books, function ($book) use ($query, $filters) {
                // Text search
                $matchesQuery = empty($query) || 
                    (isset($book['title']) && stripos($book['title'], $query) !== false) ||
                    (isset($book['description']) && stripos($book['description'], $query) !== false);

                if (!$matchesQuery) {
                    return false;
                }

                // Category filter
                if (!empty($filters['category']) && isset($book['category_id'])) {
                    if ($book['category_id'] != $filters['category']) {
                        return false;
                    }
                }

                return true;
            });

            // Sorting
            if (!empty($filters['sort'])) {
                $results = $this->sortResults($results, $filters['sort']);
            }

            // Pagination
            if (!empty($filters['page']) && !empty($filters['limit'])) {
                $results = $this->paginate($results, $filters['page'], $filters['limit']);
            }

            return array_values($results);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Search authors with filters
     * @return array
     */
    public function searchAuthors($query, $filters = [])
    {
        try {
            $authors = $this->authorService->obtainAuthors();

            if (!is_array($authors)) {
                $authors = [];
            }

            $results = array_filter($authors, function ($author) use ($query) {
                return empty($query) || 
                    (isset($author['name']) && stripos($author['name'], $query) !== false) ||
                    (isset($author['biography']) && stripos($author['biography'], $query) !== false);
            });

            // Pagination
            if (!empty($filters['page']) && !empty($filters['limit'])) {
                $results = $this->paginate($results, $filters['page'], $filters['limit']);
            }

            return array_values($results);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get search suggestions
     * @return array
     */
    public function getSuggestions($query)
    {
        try {
            $books = $this->bookService->obtainBooks();
            $authors = $this->authorService->obtainAuthors();

            $suggestions = [];

            // Suggestions from books
            if (is_array($books)) {
                foreach ($books as $book) {
                    if (isset($book['title']) && stripos($book['title'], $query) === 0) {
                        $suggestions[] = [
                            'type' => 'book',
                            'text' => $book['title'],
                            'id' => $book['id'] ?? null,
                        ];
                    }
                }
            }

            // Suggestions from authors
            if (is_array($authors)) {
                foreach ($authors as $author) {
                    if (isset($author['name']) && stripos($author['name'], $query) === 0) {
                        $suggestions[] = [
                            'type' => 'author',
                            'text' => $author['name'],
                            'id' => $author['id'] ?? null,
                        ];
                    }
                }
            }

            return array_slice($suggestions, 0, 10);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get popular searches
     * @return array
     */
    public function getPopular($limit = 10)
    {
        try {
            $books = $this->bookService->obtainBooks();

            if (!is_array($books)) {
                return [];
            }

            // Sort by some popularity metric (simulated)
            usort($books, function ($a, $b) {
                $aRating = $a['rating'] ?? 0;
                $bRating = $b['rating'] ?? 0;
                return $bRating <=> $aRating;
            });

            return array_slice($books, 0, $limit);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Sort results by specified field
     * @return array
     */
    private function sortResults($results, $sort)
    {
        $direction = 'asc';
        $field = $sort;

        if (strpos($sort, '-') === 0) {
            $direction = 'desc';
            $field = substr($sort, 1);
        }

        usort($results, function ($a, $b) use ($field, $direction) {
            $aValue = $a[$field] ?? '';
            $bValue = $b[$field] ?? '';

            $comparison = $aValue <=> $bValue;

            return $direction === 'desc' ? -$comparison : $comparison;
        });

        return $results;
    }

    /**
     * Paginate results
     * @return array
     */
    private function paginate($results, $page, $limit)
    {
        $offset = ($page - 1) * $limit;
        return array_slice($results, $offset, $limit);
    }
}
