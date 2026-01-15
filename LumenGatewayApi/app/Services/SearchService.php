<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class SearchService
{
    use ConsumesExternalService;

    /**
     * The base uri to be used to consume the search service
     * @var string
     */
    public $baseUri;

    /**
     * The secret to be used to consume the search service
     * @var string
     */
    public $secret;

    public function __construct()
    {
        $this->baseUri = config('services.search.base_uri');
        $this->secret = config('services.search.secret');
        
        if (empty($this->baseUri)) {
            throw new \RuntimeException('SEARCH_SERVICE_BASE_URL is not configured in .env file');
        }
    }

    /**
     * Perform general search
     * @return string
     */
    public function search($params)
    {
        return $this->performRequest('GET', '/search', $params);
    }

    /**
     * Search books
     * @return string
     */
    public function searchBooks($params)
    {
        return $this->performRequest('GET', '/search/books', $params);
    }

    /**
     * Search authors
     * @return string
     */
    public function searchAuthors($params)
    {
        return $this->performRequest('GET', '/search/authors', $params);
    }

    /**
     * Get suggestions
     * @return string
     */
    public function suggestions($params)
    {
        return $this->performRequest('GET', '/search/suggestions', $params);
    }

    /**
     * Get popular
     * @return string
     */
    public function popular($params = [])
    {
        return $this->performRequest('GET', '/search/popular', $params);
    }
}
