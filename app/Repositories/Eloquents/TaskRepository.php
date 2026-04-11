<?php

namespace App\Repositories\Eloquents;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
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
}
