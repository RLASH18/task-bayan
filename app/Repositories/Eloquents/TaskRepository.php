<?php

namespace App\Repositories\Eloquents;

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
}
