<?php

namespace App\Repositories\Eloquents;

use App\Enums\AiModerationStatus;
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
            ->where('status', TaskStatus::Open)
            ->where('ai_moderation_status', AiModerationStatus::Approved)
            ->with(['category', 'customer']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['location'])) {
            $query->where('location', 'like', "%{$filters['location']}%");
        }

        if (! empty($filters['category'])) {
            $categories = (array) $filters['category'];
            $query->whereHas('category', function ($q) use ($categories) {
                $q->where(function ($subQuery) use ($categories) {
                    $slugs = array_values(array_filter($categories, fn ($val) => ! is_numeric($val)));
                    $ids = array_values(array_filter($categories, fn ($val) => is_numeric($val)));

                    if (! empty($slugs)) {
                        $subQuery->whereIn('slug', $slugs);
                    }

                    if (! empty($ids)) {
                        if (! empty($slugs)) {
                            $subQuery->orWhereIn('id', array_map('intval', $ids));
                        } else {
                            $subQuery->whereIn('id', array_map('intval', $ids));
                        }
                    }
                });
            });
        }

        if (! empty($filters['min_budget'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('budget_max', '>=', $filters['min_budget'])
                  ->orWhere('budget_min', '>=', $filters['min_budget']);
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
