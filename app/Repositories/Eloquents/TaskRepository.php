<?php

namespace App\Repositories\Eloquents;

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(Task $task)
    {
        parent::__construct($task);
    }

    public function getForCustomer(int $customerId): Collection
    {
        return $this->query()
            ->where('customer_id', $customerId)
            ->with('category')
            ->withCount(['applications' => function ($query) {
                $query->where('status', '!=', ApplicationStatus::Withdrawn);
            }])
            ->latest()
            ->get();
    }

    public function getBrowseTasks(array $filters = []): LengthAwarePaginator
    {
        $query = $this->query()
            ->with(['category', 'customer']);

        if (! empty($filters['search'])) {
            $query->where('title', 'ILIKE', "%{$filters['search']}%");
        }

        if (! empty($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        return $query->latest()->paginate(10);
    }

    public function getDashboardStats(int $customerId): array
    {
        $tasks = $this->query()
            ->where('customer_id', $customerId)
            ->withCount([
                'applications as total_applications',
                'applications as active_applications' => fn ($q) => $q->where('status', '!=', ApplicationStatus::Withdrawn),
            ])
            ->get();

        $activeTasks = $tasks->whereIn('status', [TaskStatus::Open, TaskStatus::InProgress])->count();
        $completedTasks = $tasks->where('status', TaskStatus::Completed)->count();
        $totalApps = $tasks->sum('total_applications');

        return [
            'active_tasks' => $activeTasks,
            'total_applications' => $totalApps,
            'completed_tasks' => $completedTasks,
            'total_spent' => 0, // Phase 2: payment integration
        ];
    }
}
