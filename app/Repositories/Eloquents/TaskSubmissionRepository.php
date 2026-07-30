<?php

namespace App\Repositories\Eloquents;

use App\Enums\SubmissionStatus;
use App\Models\TaskSubmission;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;
use Illuminate\Support\Collection;

class TaskSubmissionRepository extends BaseRepository implements TaskSubmissionRepositoryInterface
{
    public function __construct(TaskSubmission $model)
    {
        parent::__construct($model);
    }

    public function getForTask(int $taskId): Collection
    {
        return $this->query()
            ->with(['freelancer', 'task'])
            ->where('task_id', $taskId)
            ->latest()
            ->get();
    }

    public function findWithRelations(int $id): ?TaskSubmission
    {
        /** @var TaskSubmission|null */
        return $this->query()
            ->with(['freelancer', 'task'])
            ->find($id);
    }

    public function getLatestForTask(int $taskId): ?TaskSubmission
    {
        /** @var TaskSubmission|null */
        return $this->query()
            ->with(['freelancer', 'task'])
            ->where('task_id', $taskId)
            ->latest()
            ->first();
    }

    public function getPaginatedForClient(int $clientId, ?string $status = null, int $perPage = 6): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->query()
            ->whereHas('task', fn ($q) => $q->where('client_id', $clientId))
            ->when($status, fn ($q) => $q->where('status', SubmissionStatus::from($status)))
            ->with(['freelancer', 'task.category'])
            ->latest()
            ->paginate($perPage);
    }

    public function updateStatus(int $id, SubmissionStatus $status, ?string $clientFeedback = null): bool
    {
        return $this->update($id, [
            'status' => $status,
            'client_feedback' => $clientFeedback,
        ]);
    }
}
