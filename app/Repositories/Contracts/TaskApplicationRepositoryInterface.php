<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TaskApplicationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all non-withdrawn applications for a specific task.
     */
    public function getForTask(int $taskId): Collection;

    /**
     * Check if a specific freelancer has already applied to a task.
     */
    public function hasFreelancerApplied(int $taskId, int $freelancerId): bool;

    /**
     * Get paginated applications submitted by a specific freelancer, optionally filtered by status.
     */
    public function getForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Get all applications submitted by a specific freelancer.
     */
    public function getAllForFreelancer(int $freelancerId): Collection;

    /**
     * Withdraw a pending application submitted by a specific freelancer.
     */
    public function withdraw(int $id, int $freelancerId): bool;

    /**
     * Get paginated accepted (active/completed) jobs for a specific freelancer with optional status filtering.
     */
    public function getJobsForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 6): LengthAwarePaginator;

    /**
     * Get all jobs (accepted/completed) for a specific freelancer.
     */
    public function getAllJobsForFreelancer(int $freelancerId): Collection;

    /**
     * Get paginated accepted (active) jobs for a specific freelancer.
     */
    public function getActiveJobs(int $freelancerId, int $perPage = 10): LengthAwarePaginator;

    /**
     * Mark an accepted job as completed with a completion note.
     */
    public function markComplete(int $id, int $freelancerId, string $note): bool;

    /**
     * Request a deadline extension for an active job.
     */
    public function requestExtension(int $id, int $freelancerId, int $days, string $reason): bool;

    /**
     * Get the most recent non-withdrawn applications across all tasks owned by a client.
     */
    public function getRecentForClient(int $clientId, int $limit = 5): Collection;

    /**
     * Get aggregated dashboard stats for a freelancer.
     */
    public function getDashboardStats(int $freelancerId): array;

    /**
     * Get the most recent applications for a freelancer.
     */
    public function getRecentForFreelancer(int $freelancerId, int $limit = 5): Collection;
}
