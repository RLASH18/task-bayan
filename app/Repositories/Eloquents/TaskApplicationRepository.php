<?php

namespace App\Repositories\Eloquents;

use App\Models\TaskApplication;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskApplicationRepository extends BaseRepository implements TaskApplicationRepositoryInterface
{
    public function __construct(TaskApplication $taskApplication)
    {
        parent::__construct($taskApplication);
    }

    public function getForTask(int $taskId): Collection
    {
        return $this->query()
            ->where('task_id', $taskId)
            ->with('freelancer')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function hasFreelancerApplied(int $taskId, int $freelancerId): bool
    {
        return $this->query()
            ->where('task_id', $taskId)
            ->where('freelancer_id', $freelancerId)
            ->exists();
    }
}
