<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * Get all records
     */
    public function all(): Collection;

    /**
     * Get paginated records
     */
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a record by ID
     */
    public function find(int|string $id): ?Model;

    /**
     * Create a new record
     */
    public function create(array $data): Model;

    /**
     * Update a record by ID
     */
    public function update(int|string $id, array $data): bool;

    /**
     * Delete a record by ID
     */
    public function delete(int|string $id): bool;

    /**
     * Get query builder instance
     */
    public function query(): Builder;
}
