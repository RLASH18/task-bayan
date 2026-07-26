<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo,
        protected CategoryRepositoryInterface $categoryRepo
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'location' => $request->query('location'),
            'category' => $request->query('category'),
            'min_budget' => $request->query('min_budget'),
        ];

        $tasks = $this->taskRepo->getBrowseTasks($filters);
        $categories = $this->categoryRepo->getActive();

        return view('pages.tasks.index', compact('tasks', 'categories', 'filters'));
    }

    /**
     * Display a specific task details page.
     */
    public function show(int|string $id): View
    {
        $task = $this->taskRepo->find((int) $id);

        if (! $task) {
            abort(404);
        }

        $task->load(['category', 'customer']);

        return view('pages.tasks.show', compact('task'));
    }
}
