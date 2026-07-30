<?php

namespace App\Repositories\Eloquents;

use App\Enums\AiModerationStatus;
use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\TaskApplication;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\UserInteractionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(
        Task $task,
        protected UserInteractionRepositoryInterface $userInteractionRepo
    ) {
        parent::__construct($task);
    }

    public function getForClient(int $clientId): Collection
    {
        return $this->query()
            ->where('client_id', $clientId)
            ->with('category')
            ->withCount(['applications' => function ($query) {
                $query->where('status', '!=', ApplicationStatus::Withdrawn);
            }])
            ->latest()
            ->get();
    }

    public function getPaginatedForClient(int $clientId, array $filters = [], int $perPage = 6): LengthAwarePaginator
    {
        $query = $this->query()
            ->where('client_id', $clientId)
            ->with('category')
            ->withCount(['applications' => function ($query) {
                $query->where('status', '!=', ApplicationStatus::Withdrawn);
            }]);

        if (! empty($filters['status'])) {
            $status = $filters['status'];
            if ($status === 'pending') {
                $query->where(function ($q) {
                    $q->where('status', TaskStatus::Pending)
                      ->orWhere('ai_moderation_status', AiModerationStatus::Pending);
                });
            } else {
                $query->where('status', $status);
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function getBrowseTasks(array $filters = []): LengthAwarePaginator
    {
        $query = $this->query()
            ->where('status', TaskStatus::Open)
            ->where('ai_moderation_status', AiModerationStatus::Approved)
            ->with(['category', 'client']);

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

    public function getPersonalizedBrowseTasks(int $freelancerId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $categoryScores = $this->userInteractionRepo->getCategoryScores($freelancerId, 30);

        $query = $this->query()
            ->where('status', TaskStatus::Open)
            ->where('ai_moderation_status', AiModerationStatus::Approved)
            ->with(['category', 'client']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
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

        if (! empty($categoryScores) && empty($filters['category'])) {
            $topCategoryIds = array_keys($categoryScores);

            $query->orderByRaw('CASE WHEN category_id IN (' . implode(',', $topCategoryIds) . ') THEN 0 ELSE 1 END')
                ->orderByDesc('created_at');
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function getRecommendedForFreelancer(int $freelancerId, int $limit = 4): Collection
    {
        $categoryScores = $this->userInteractionRepo->getCategoryScores($freelancerId, 30);

        $query = $this->query()
            ->where('status', TaskStatus::Open)
            ->where('ai_moderation_status', AiModerationStatus::Approved)
            ->with(['category', 'client']);

        if (! empty($categoryScores)) {
            $topCategoryIds = array_keys($categoryScores);

            $query->orderByRaw('CASE WHEN category_id IN (' . implode(',', $topCategoryIds) . ') THEN 0 ELSE 1 END')
                ->orderByDesc('created_at');
        } else {
            $query->latest();
        }

        return $query->take($limit)->get();
    }

    public function getDashboardStats(int $clientId): array
    {
        $tasks = $this->query()
            ->where('client_id', $clientId)
            ->withCount([
                'applications as total_applications',
                'applications as active_applications' => fn ($q) => $q->where('status', '!=', ApplicationStatus::Withdrawn),
            ])
            ->get();

        $activeTasks = $tasks->whereIn('status', [TaskStatus::Open, TaskStatus::InProgress])->count();
        $completedTasks = $tasks->where('status', TaskStatus::Completed)->count();
        $totalApps = $tasks->sum('total_applications');

        $totalSpent = TaskApplication::whereHas('task', fn ($q) => $q->where('client_id', $clientId))
            ->whereIn('status', [ApplicationStatus::Accepted, ApplicationStatus::Completed])
            ->sum('proposed_amount');

        if ($totalSpent == 0 && $completedTasks > 0) {
            $totalSpent = $tasks->where('status', TaskStatus::Completed)->sum('budget_max');
        }

        return [
            'active_tasks' => $activeTasks,
            'total_applications' => $totalApps,
            'completed_tasks' => $completedTasks,
            'total_spent' => (float) $totalSpent,
        ];
    }
}
