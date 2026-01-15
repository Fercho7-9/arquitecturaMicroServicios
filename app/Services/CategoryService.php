<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class CategoryService
{
    use ConsumesExternalService;

    public $baseUri;
    public $secret;

    public function __construct()
    {
        $this->baseUri = env('CATEGORIES_SERVICE_BASE_URL');
        $this->secret = env('CATEGORIES_SERVICE_SECRET');
    }

    /**
     * Get all categories from the categories service
     * @return array
     */
    public function obtainCategories()
    {
        if (empty($this->baseUri)) {
            return [];
        }

        try {
            return $this->performRequest('GET', '/categories');
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get a single category from the categories service
     * @return array
     */
    public function obtainCategory($category)
    {
        if (empty($this->baseUri)) {
            throw new \RuntimeException('CATEGORIES_SERVICE_BASE_URL is not configured');
        }

        return $this->performRequest('GET', "/categories/{$category}");
    }
}
