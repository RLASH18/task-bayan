<?php

namespace App\Repositories\Eloquents;

use App\Enums\ApplicationStatus;
use App\Models\TaskApplication;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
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
            ->where('status', '!=', ApplicationStatus::Withdrawn)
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

    public function getForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->when($status && strtolower($status) !== 'all', fn($q) => $q->where('status', ApplicationStatus::from($status)))
            ->with('task')
            ->latest()
            ->paginate($perPage);
    }

    public function withdraw(int $id, int $freelancerId): bool
    {
        return $this->query()
            ->where('id', $id)
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Pending)
            ->update(['status' => ApplicationStatus::Withdrawn]) > 0;
    }

    public function getActiveJobs(int $freelancerId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Accepted)
            ->with('task.customer')
            ->latest()
            ->paginate($perPage);
    }
}
