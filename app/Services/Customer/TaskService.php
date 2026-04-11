<?php

namespace App\Services\Customer;

use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo
    ) {}

    /**
     * List all tasks belonging to a specific customer.
     */
    public function listForCustomer(int $customerId)
    {
        return $this->taskRepo->getForCustomer($customerId);
    }

    /**
     * Create a new task for a customer.
     */
    public function createTask(array $data)
    {
        return $this->taskRepo->create($data);
    }
}
