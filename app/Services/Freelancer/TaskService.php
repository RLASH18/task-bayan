<?php

namespace App\Services\Freelancer;

use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo
    ) {}

    /**
     * Get a list of available tasks for freelancers with optional filtering.
     */
    public function browse(array $filters = [])
    {
        return $this->taskRepo->getBrowseTasks($filters);
    }
}
