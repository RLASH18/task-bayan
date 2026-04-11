<?php

namespace App\Services\Customer;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepo
    ) {}

    /**
     * Retrieve all active categories for customer selection.
     */
    public function getAllActive()
    {
        return $this->categoryRepo->getActive();
    }
}
