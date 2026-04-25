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
     * List all applications for a given task.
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
}
