<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all tasks for a specific customer.
     */
    public function getForCustomer(int $customerId): Collection;
}
