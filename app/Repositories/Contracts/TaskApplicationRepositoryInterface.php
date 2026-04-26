<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TaskApplicationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all applications for a specific task.
     */
    public function getForTask(int $taskId): Collection;

    /**
     * Check if a specific freelancer has already applied for a task.
     */
    public function hasFreelancerApplied(int $taskId, int $freelancerId): bool;

    /**
     * Get applications for a freelancer with pagination
     */
    public function getForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Withdraw an application
     */
    public function withdraw(int $id, int $freelancerId): bool;

    /**
     * Get active jobs for a freelancer
     */
    public function getActiveJobs(int $freelancerId, int $perPage = 10): LengthAwarePaginator;

    public function markComplete(int $id, int $freelancerId, string $note): bool;

    public function requestExtension(int $id, int $freelancerId, int $days, string $reason): bool;
}
