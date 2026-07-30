<?php

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('My Tasks')] class extends Component {
    use WithPagination;

    #[Url(as: 'status')]
    public ?string $selectedStatus = null;

    public function updatedSelectedStatus()
    {
        $this->resetPage();
    }

    public function selectStatus(?string $status = null)
    {
        $this->selectedStatus = $status;
        $this->resetPage();
    }

    #[Computed]
    public function allTasks()
    {
        return app(TaskRepositoryInterface::class)->getForClient(auth()->id());
    }

    #[Computed]
    public function tasks()
    {
        return app(TaskRepositoryInterface::class)->getPaginatedForClient(
            clientId: auth()->id(),
            filters: ['status' => $this->selectedStatus],
            perPage: 6
        );
    }

    #[Computed]
    public function openCount(): int
    {
        return $this->allTasks->where('status', TaskStatus::Open)->count();
    }

    #[Computed]
    public function inProgressCount(): int
    {
        return $this->allTasks->where('status', TaskStatus::InProgress)->count();
    }

    #[Computed]
    public function underReviewCount(): int
    {
        return $this->allTasks->where('status', TaskStatus::UnderReview)->count();
    }

    #[Computed]
    public function revisionCount(): int
    {
        return $this->allTasks->where('status', TaskStatus::RevisionRequested)->count();
    }

    #[Computed]
    public function completedCount(): int
    {
        return $this->allTasks->where('status', TaskStatus::Completed)->count();
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Task List Header --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 sm:gap-8">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span
                            class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Client Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Task Management') }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Your Tasks,') }} <span class="text-secondary-500">{{ __('Simplified.') }}</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Overview of your current projects. Monitor status, review applications, and keep your workflow moving.') }}
                    </p>
                </div>
                <div class="flex-shrink-0 flex w-full sm:w-auto">
                    <flux:button variant="primary"
                        class="w-full sm:w-auto bg-secondary-500 hover:bg-secondary-600 border-none shadow-lg shadow-secondary-500/20 text-white px-6 py-3.5 sm:px-8 sm:py-4 rounded-xl sm:rounded-2xl font-bold transition-all hover:scale-105 flex items-center justify-center gap-2"
                        :href="route('client.tasks.create')" wire:navigate icon="plus">
                        {{ __('Post New Task') }}
                    </flux:button>
                </div>
            </div>
        </div>
        {{-- Design patterns --}}
        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-48 h-48 sm:w-64 sm:h-64 bg-primary-500/20 rounded-full blur-[60px] sm:blur-[80px] pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-36 h-36 sm:w-48 sm:h-48 bg-secondary-500/20 rounded-full blur-[40px] sm:blur-[60px] pointer-events-none">
        </div>
    </section>

    {{-- Status Filter Bar --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <button type="button"
            wire:click="selectStatus(null)"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => is_null($selectedStatus),
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => !is_null($selectedStatus),
            ])>
            <span>{{ __('All Tasks') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => is_null($selectedStatus),
                'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' => !is_null($selectedStatus),
            ])>
                {{ $this->allTasks->count() }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ TaskStatus::Open->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === TaskStatus::Open->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== TaskStatus::Open->value,
            ])>
            <span>{{ __('Open') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === TaskStatus::Open->value,
                'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300' => $selectedStatus !== TaskStatus::Open->value,
            ])>
                {{ $this->openCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ TaskStatus::InProgress->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === TaskStatus::InProgress->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== TaskStatus::InProgress->value,
            ])>
            <span>{{ __('In Progress') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === TaskStatus::InProgress->value,
                'bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300' => $selectedStatus !== TaskStatus::InProgress->value,
            ])>
                {{ $this->inProgressCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ TaskStatus::UnderReview->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === TaskStatus::UnderReview->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== TaskStatus::UnderReview->value,
            ])>
            <flux:icon.clock variant="mini" class="size-3.5" />
            <span>{{ __('Under Review') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === TaskStatus::UnderReview->value,
                'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300' => $selectedStatus !== TaskStatus::UnderReview->value,
            ])>
                {{ $this->underReviewCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ TaskStatus::RevisionRequested->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === TaskStatus::RevisionRequested->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== TaskStatus::RevisionRequested->value,
            ])>
            <flux:icon.arrow-path variant="mini" class="size-3.5" />
            <span>{{ __('Revision Requested') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === TaskStatus::RevisionRequested->value,
                'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300' => $selectedStatus !== TaskStatus::RevisionRequested->value,
            ])>
                {{ $this->revisionCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ TaskStatus::Completed->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === TaskStatus::Completed->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== TaskStatus::Completed->value,
            ])>
            ✓ <span>{{ __('Completed') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === TaskStatus::Completed->value,
                'bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200' => $selectedStatus !== TaskStatus::Completed->value,
            ])>
                {{ $this->completedCount }}
            </span>
        </button>
    </div>

    {{-- Tasks Grid --}}
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            @forelse ($this->tasks as $task)
                <flux:card wire:key="task-{{ $task->id }}"
                    @class([
                        'group relative overflow-hidden transition-all duration-300 p-4 sm:p-6',
                        'bg-slate-50/90 dark:bg-slate-900/40 border border-slate-200/80 dark:border-slate-800/80 opacity-80' => $task->status === TaskStatus::Completed,
                        'hover:shadow-xl border-slate-200/60 dark:border-slate-800/60 bg-white dark:bg-slate-900' => $task->status !== TaskStatus::Completed,
                    ])>
                    <div class="flex flex-col h-full space-y-3 sm:space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-2 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <flux:badge size="sm"
                                        class="bg-primary-50 text-primary-700 border-primary-100 font-bold uppercase tracking-tighter text-[9px] sm:text-[10px]">
                                        {{ $task->category->name }}
                                    </flux:badge>

                                    {{-- Task Status Badges --}}
                                    @if ($task->status === TaskStatus::Completed)
                                        <span class="px-2.5 py-0.5 bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-extrabold text-[10px] rounded-md uppercase tracking-wider flex items-center gap-1">
                                            ✓ {{ __('Completed') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::UnderReview)
                                        <span class="px-2.5 py-0.5 bg-amber-500 text-white font-black text-[10px] rounded-md uppercase tracking-wider animate-pulse flex items-center gap-1">
                                            <flux:icon.clock variant="mini" class="size-3" />
                                            {{ __('Under Review') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::RevisionRequested)
                                        <span class="px-2.5 py-0.5 bg-rose-600 text-white font-black text-[10px] rounded-md uppercase tracking-wider flex items-center gap-1">
                                            <flux:icon.arrow-path variant="mini" class="size-3" />
                                            {{ __('Revision Requested') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::InProgress)
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 font-bold text-[10px] rounded-md uppercase tracking-wider">
                                            {{ __('In Progress') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::Open)
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-bold text-[10px] rounded-md uppercase tracking-wider">
                                            {{ __('Open') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::Pending || $task->ai_moderation_status === AiModerationStatus::Pending)
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 font-bold text-[10px] rounded-md uppercase tracking-wider flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            {{ __('AI Moderation') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::Rejected || $task->ai_moderation_status === AiModerationStatus::Rejected)
                                        <span class="px-2 py-0.5 bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300 font-bold text-[10px] rounded-md uppercase tracking-wider" title="{{ $task->rejection_reason }}">
                                            {{ __('Rejected') }}
                                        </span>
                                    @endif
                                </div>

                                <flux:heading level="3"
                                    class="text-base sm:text-lg font-bold group-hover:text-primary-600 transition-colors leading-snug break-words">
                                    {{ $task->title }}
                                </flux:heading>
                            </div>

                            <div class="sm:text-right flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 dark:border-slate-800">
                                <p class="text-sm font-black text-slate-900 dark:text-white">
                                    ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}
                                </p>
                                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mt-0.5">
                                    {{ __('Est. Budget') }}</p>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed min-h-[2.5rem]">
                            {{ $task->description }}
                        </p>

                        @if ($task->status === TaskStatus::UnderReview)
                            <div class="pt-1">
                                <a href="{{ route('client.deliverables.index', ['task' => $task->id]) }}" wire:navigate
                                    class="w-full inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-extrabold text-xs py-2 rounded-xl shadow-md shadow-amber-500/20 transition-all cursor-pointer">
                                    <flux:icon.arrow-up-tray class="size-4 text-white" />
                                    <span>{{ __('Review Submitted Deliverable') }} &rarr;</span>
                                </a>
                            </div>
                        @elseif ($task->status === TaskStatus::RevisionRequested)
                            <div class="pt-1">
                                <a href="{{ route('client.deliverables.index', ['task' => $task->id]) }}" wire:navigate
                                    class="w-full inline-flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 active:scale-95 text-white font-extrabold text-xs py-2 rounded-xl shadow-md shadow-rose-600/20 transition-all cursor-pointer">
                                    <flux:icon.arrow-path class="size-4 text-white" />
                                    <span>{{ __('View Revision Request') }} &rarr;</span>
                                </a>
                            </div>
                        @endif

                        @if ($task->status === TaskStatus::Rejected && $task->rejection_reason)
                            <div class="p-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800/40 rounded-xl text-xs text-red-700 dark:text-red-300">
                                <strong>{{ __('Rejection Reason:') }}</strong> {{ $task->rejection_reason }}
                            </div>
                        @endif

                        <div
                            class="pt-3 sm:pt-4 mt-auto border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <flux:tooltip content="{{ __('See applications for this task') }}">
                                    <a href="{{ route('client.tasks.applications', $task->id) }}" wire:navigate
                                        class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 transition-colors hover:text-primary-600 group/link">
                                        <flux:icon.users variant="mini"
                                            class="size-3.5 group-hover/link:animate-pulse" />
                                        {{ $task->applications_count ?? 0 }} {{ __('APPS') }}
                                    </a>
                                </flux:tooltip>
                                <span
                                    class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 transition-colors group-hover:text-primary-500">
                                    <flux:icon.eye variant="mini" class="size-3.5" />
                                    {{ $task->views_count ?? 0 }} {{ __('VIEWS') }}
                                </span>
                            </div>

                            <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-tighter">
                                {{ $task->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </flux:card>
            @empty
                <div
                    class="col-span-full py-16 sm:py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl sm:rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800 px-4 text-center">
                    <div class="p-3.5 sm:p-4 bg-white dark:bg-slate-800 rounded-full shadow-lg mb-4 sm:mb-6">
                        <flux:icon.briefcase class="size-8 sm:size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ __('No tasks found') }}
                    </flux:heading>
                    <flux:subheading class="text-center max-w-xs mb-6 sm:mb-8 text-xs sm:text-sm">
                        {{ __('There are no tasks matching the selected status filter.') }}
                    </flux:subheading>
                    <flux:button variant="primary"
                        class="bg-primary-600 hover:bg-primary-700 text-white rounded-xl px-6 py-3 font-bold"
                        :href="route('client.tasks.create')" wire:navigate>
                        {{ __('Post New Task') }}
                    </flux:button>
                </div>
            @endforelse
        </div>

        {{-- Custom Compact Livewire Pagination --}}
        @if ($this->tasks->hasPages())
            <div class="pt-6 pb-8 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200/80 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    {{ __('Showing') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->tasks->firstItem() }}</span>-{{ $this->tasks->lastItem() }} {{ __('of') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->tasks->total() }}</span>
                </p>

                <div class="flex items-center gap-1.5 shrink-0">
                    {{-- Previous Button --}}
                    @if ($this->tasks->onFirstPage())
                        <button disabled type="button"
                            class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                            {{ __('Prev') }}
                        </button>
                    @else
                        <button type="button" wire:click="previousPage('page')" wire:loading.attr="disabled"
                            class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                            {{ __('Prev') }}
                        </button>
                    @endif

                    {{-- Page Number Buttons --}}
                    @for ($p = 1; $p <= $this->tasks->lastPage(); $p++)
                        @if ($p == $this->tasks->currentPage())
                            <span
                                class="shrink-0 size-8 inline-flex items-center justify-center rounded-xl bg-primary-600 text-white font-black text-xs shadow-md shadow-primary-500/20">
                                {{ $p }}
                            </span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $p }}, 'page')" wire:loading.attr="disabled"
                                class="shrink-0 size-8 inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all font-bold text-xs shadow-xs active:scale-95 disabled:opacity-50">
                                {{ $p }}
                            </button>
                        @endif
                    @endfor

                    {{-- Next Button --}}
                    @if ($this->tasks->hasMorePages())
                        <button type="button" wire:click="nextPage('page')" wire:loading.attr="disabled"
                            class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                            {{ __('Next') }}
                        </button>
                    @else
                        <button disabled type="button"
                            class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                            {{ __('Next') }}
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
