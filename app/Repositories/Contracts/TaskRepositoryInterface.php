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
     * Get paginated tasks for a specific client with optional status filtering.
     */
    public function getPaginatedForClient(int $clientId, array $filters = [], int $perPage = 6): LengthAwarePaginator;

    /**
     * Get available tasks matching specific filters (search, category slug).
     */
    public function getBrowseTasks(array $filters = []): LengthAwarePaginator;

    /**
     * Get personalized smart feed tasks for a freelancer based on interaction history.
     */
    public function getPersonalizedBrowseTasks(int $freelancerId, array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Get top recommended tasks for a freelancer dashboard based on interaction history.
     */
    public function getRecommendedForFreelancer(int $freelancerId, int $limit = 4): Collection;

    /**
     * Get aggregated dashboard stats (active tasks, applications, completions) for a client.
     */
    public function getDashboardStats(int $clientId): array;
}
