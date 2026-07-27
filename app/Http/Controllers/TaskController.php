<?php

namespace App\Http\Controllers;

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo,
        protected CategoryRepositoryInterface $categoryRepo
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $filters = [
            'search' => $request->query('search'),
            'location' => $request->query('location'),
            'category' => $request->query('category'),
            'min_budget' => $request->query('min_budget'),
        ];

        $tasks = $this->taskRepo->getBrowseTasks($filters);

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'html' => view('pages.tasks.partials.task-list', compact('tasks'))->render(),
                'total' => $tasks->total(),
            ]);
        }

        $categories = $this->categoryRepo->getActive();

        return view('pages.tasks.index', compact('tasks', 'categories', 'filters'));
    }

    public function show(int|string $id): View
    {
        $task = $this->taskRepo->find((int) $id);

        if (! $task || $task->status !== TaskStatus::Open || $task->ai_moderation_status !== AiModerationStatus::Approved) {
            abort(404);
        }

        $task->load(['category', 'customer']);

        return view('pages.tasks.show', compact('task'));
    }
}
