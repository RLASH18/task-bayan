<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface TaskApplicationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all applications for a specific task.
     */
    public function getForTask(int $taskId): Collection;
}
