<?php

namespace App\Services\Customer;

use App\Enums\ApplicationStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;

class TaskApplicationService
{
    public function __construct(
        protected TaskApplicationRepositoryInterface $taskAppRepo
    ) {}

    /**
     * List all non-withdrawn applications for a given task.
     */
    public function listForTask(int $taskId)
    {
        return $this->taskAppRepo->getForTask($taskId);
    }

    /**
     * Update the status of a specific task application.
     */
    public function updateStatus(int $applicationId, ApplicationStatus $status)
    {
        return $this->taskAppRepo->update($applicationId, ['status' => $status->value]);
    }

    /**
     * Get the most recent applications across all tasks owned by a customer.
     */
    public function recentForCustomer(int $customerId, int $limit = 5)
    {
        return $this->taskAppRepo->getRecentForCustomer($customerId, $limit);
    }
}
