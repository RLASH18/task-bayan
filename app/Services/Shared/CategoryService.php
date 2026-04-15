<?php

namespace App\Services\Shared;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepo
    ) {}

    /**
     * Retrieve all active categories.
     */
    public function getAllActive()
    {
        return $this->categoryRepo->getActive();
    }
}
