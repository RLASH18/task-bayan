<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all tasks belonging to a specific client.
     */
    public function getForClient(int $clientId): Collection;

    /**
     * Get available tasks matching specific filters (search, category slug).
     */
    public function getBrowseTasks(array $filters = []): LengthAwarePaginator;

    /**
     * Get aggregated dashboard stats (active tasks, applications, completions) for a client.
     */
    public function getDashboardStats(int $clientId): array;
}
