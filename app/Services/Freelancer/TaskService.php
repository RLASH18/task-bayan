<?php

namespace App\Services\Freelancer;

use App\Enums\ApplicationStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo,
        protected TaskApplicationRepositoryInterface $taskAppRepo,
    ) {}

    /**
     * Submit an application for a task with default status and payload mapping.
     */
    public function submitApplication(int $taskId, int $freelancerId, array $data)
    {
        return $this->taskAppRepo->create([
            'task_id' => $taskId,
            'freelancer_id' => $freelancerId,
            'proposed_amount' => $data['proposed_amount'],
            'proposed_duration_days' => $data['proposed_duration_days'],
            'cover_letter' => $data['cover_letter'],
            'status' => ApplicationStatus::Pending,
        ]);
    }
}

