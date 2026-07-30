<?php

namespace App\Repositories\Contracts;

use App\Enums\SubmissionStatus;
use App\Models\TaskSubmission;
use Illuminate\Support\Collection;

interface TaskSubmissionRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find a task submission by ID with eager loaded freelancer and task relations.
     */
    public function findWithRelations(int $id): ?TaskSubmission;

    /**
     * Get all submissions for a specific task.
     */
    public function getForTask(int $taskId): Collection;

    /**
     * Get the latest submission for a specific task.
     */
    public function getLatestForTask(int $taskId): ?TaskSubmission;

    /**
     * Get paginated submissions for tasks owned by a client, optionally filtered by status.
     */
    public function getPaginatedForClient(int $clientId, ?string $status = null, int $perPage = 6): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    /**
     * Update the status and client feedback of a submission.
     */
    public function updateStatus(int $id, SubmissionStatus $status, ?string $clientFeedback = null): bool;
}
