<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all tasks belonging to a specific customer.
     */
    public function getForCustomer(int $customerId): Collection;

    /**
     * Get available tasks matching specific filters (search, category slug).
     */
    public function getBrowseTasks(array $filters = []): LengthAwarePaginator;

    /**
     * Get aggregated dashboard stats (active tasks, applications, completions) for a customer.
     */
    public function getDashboardStats(int $customerId): array;
}
