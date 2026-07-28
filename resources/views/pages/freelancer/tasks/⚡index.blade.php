<?php

use App\Livewire\Forms\Freelancer\TaskApplicationForm;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\UserInteractionRepositoryInterface;
use App\Services\Freelancer\TaskService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Browse Tasks')] class extends Component {
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public ?int $selectedTaskId = null;

    public TaskApplicationForm $form;

    public bool $showApplyModal = false;
    public bool $showMobileDetailModal = false;

    /**
     * Initialize the component and auto-select the first task.
     */
    public function mount()
    {
        $this->autoSelectFirstTask();
    }

    /**
     * Handle task selection and log click interaction for algorithm via UserInteractionRepository.
     */
    public function selectTask(int $id)
    {
        $this->selectedTaskId = $id;
        $this->showMobileDetailModal = true;

        try {
            app(UserInteractionRepositoryInterface::class)->recordInteraction(auth()->id(), $id, 'click');
        } catch (\Throwable $e) {
            // Ignore interaction tracking errors
        }
    }

    /**
     * Open the application modal with task defaults.
     */
    public function startApplication(TaskApplicationRepositoryInterface $taskAppRepo)
    {
        if (! $this->selectedTask) {
            return;
        }

        if ($taskAppRepo->hasFreelancerApplied($this->selectedTask->id, auth()->id())) {
            Flux::toast(variant: 'danger', text: __('You have already applied for this task.'));
            return;
        }

        $this->form->proposed_amount = $this->selectedTask->budget_max;
        $this->form->proposed_duration_days = $this->selectedTask->duration_days;
        $this->showApplyModal = true;
    }

    /**
     * Submit the freelancer proposal and log high-weight application interaction via UserInteractionRepository.
     */
    public function submit(TaskService $taskService): void
    {
        $this->validate();

        $taskService->submitApplication(
            $this->selectedTask->id,
            auth()->id(),
            $this->form->toArray()
        );

        try {
            app(UserInteractionRepositoryInterface::class)->recordInteraction(auth()->id(), $this->selectedTask->id, 'apply');
        } catch (\Throwable $e) {
            // Ignore interaction tracking errors
        }

        $this->showApplyModal = false;

        Flux::toast(variant: 'success', text: __('Application successfully submitted!'));

        $this->form->resetForm();
    }

    /**
     * Auto-select the first available task from the current list.
     */
    protected function autoSelectFirstTask()
    {
        $firstTask = $this->tasks->first();

        if ($firstTask) {
            $this->selectedTaskId = $firstTask->id;
        }
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'category'])) {
            $this->resetPage();
            $this->autoSelectFirstTask();
        }
    }

    #[Computed]
    public function tasks()
    {
        return app(TaskRepositoryInterface::class)->getPersonalizedBrowseTasks(auth()->id(), [
            'search' => $this->search,
            'category' => $this->category,
        ]);
    }

    #[Computed]
    public function selectedTask()
    {
        if (! $this->selectedTaskId) {
            return $this->tasks->first();
        }

        // Find in current collection to avoid extra queries
        return $this->tasks->firstWhere('id', $this->selectedTaskId) ?? $this->tasks->first();
    }

    #[Computed]
    public function categories()
    {
        return app(CategoryRepositoryInterface::class)->getActive();
    }
}; ?>

<div class="space-y-6 sm:space-y-10 min-h-screen overflow-hidden">
    {{-- Hero Hub Header --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 sm:gap-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span
                            class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Opportunity Hub') }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Find Your Next,') }} <span class="text-secondary-500">{{ __('Big Win.') }}</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Explore high-quality tasks from across the platform. Filter by category, keywords, and find the perfect match for your skills.') }}
                    </p>
                </div>

                <div class="w-full lg:w-[380px] space-y-3">
                    <flux:input wire:model.live.debounce.300ms="search" placeholder="Search for opportunities..."
                        icon="magnifying-glass"
                        class="bg-white/10 backdrop-blur-md border-white/20 text-white placeholder:text-white/50 text-xs sm:text-sm" />

                    <flux:select wire:model.live="category"
                        class="bg-white/10 backdrop-blur-md border-white/20 text-white [&_select]:bg-transparent [&_select]:text-white focus-within:bg-primary-500/20 text-xs sm:text-sm">
                        <flux:select.option value="">{{ __('All Categories') }}</flux:select.option>
                        @foreach ($this->categories as $category)
                            <flux:select.option :value="$category->slug">{{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
            </div>
        </div>

        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-48 h-48 sm:w-64 sm:h-64 bg-primary-500/20 rounded-full blur-[60px] sm:blur-[80px] pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-36 h-36 sm:w-48 sm:h-48 bg-secondary-500/20 rounded-full blur-[40px] sm:blur-[60px] pointer-events-none">
        </div>
    </section>

    {{-- Main Split Layout Container --}}
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start relative">

        {{-- Left Panel: Condensed Task Stream --}}
        <div
            class="w-full lg:w-[420px] space-y-4 shrink-0 overflow-y-auto lg:h-[calc(100vh-100px)] lg:sticky lg:top-4 pr-0 lg:pr-2 custom-scrollbar">
            <div class="px-1 mb-2">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-0.5 leading-none">
                    Opportunities Found</p>
                <h4 class="text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300">{{ $this->tasks->total() }} available
                    projects</h4>
            </div>

            <div class="space-y-3 sm:space-y-4">
                @forelse ($this->tasks as $task)
                    <div wire:key="task-card-{{ $task->id }}" wire:click="selectTask({{ $task->id }})"
                        @class([
                            'relative p-4 sm:p-6 bg-white dark:bg-slate-900 border transition-all duration-300 cursor-pointer rounded-2xl group shadow-sm',
                            'border-primary-600 ring-2 ring-primary-600/20 shadow-md z-10' =>
                                $this->selectedTaskId === $task->id,
                            'border-slate-200/80 dark:border-slate-800 hover:shadow-md hover:border-slate-300 dark:hover:border-slate-700' =>
                                $this->selectedTaskId !== $task->id,
                        ])>

                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                {{-- Client Avatar --}}
                                <div
                                    class="shrink-0 size-10 sm:size-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-sm sm:text-lg font-black text-white shadow-md group-hover:scale-105 transition-transform">
                                    {{ substr($task->client->name, 0, 1) }}
                                </div>

                                <div class="flex-1 min-w-0 pr-2">
                                    <h3
                                        class="text-sm sm:text-lg font-bold text-slate-900 dark:text-white group-hover:text-primary-600 leading-tight mb-1 transition-colors break-words">
                                        {{ $task->title }}
                                    </h3>
                                    <div class="space-y-0.5">
                                        <p
                                            class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-tighter truncate">
                                            {{ $task->client->name }}</p>
                                        <p
                                            class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest truncate">
                                            {{ $task->location ?? __('Remote') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-800">
                                <div
                                    class="px-2.5 py-1 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-[10px] font-black rounded-lg uppercase tracking-tight">
                                    ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    {{ $task->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="py-16 text-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 px-4">
                        <flux:icon.magnifying-glass class="size-8 text-slate-300 mx-auto mb-3" />
                        <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">No opportunities found</p>
                    </div>
                @endforelse
            </div>

            <div class="py-6">
                {{ $this->tasks->links() }}
            </div>
        </div>

        {{-- Right Panel: Deep-Dive Detail View (Desktop View) --}}
        <div class="hidden lg:block flex-1 w-full lg:sticky lg:top-4 lg:h-[calc(100vh-40px)]">
            @if ($this->selectedTask)
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl sm:rounded-3xl shadow-sm flex flex-col h-full overflow-hidden">

                    {{-- Header Section --}}
                    <div class="p-6 sm:p-8 border-b border-slate-100 dark:border-slate-800">
                        <div class="space-y-6">
                            <div class="space-y-3">
                                <h2
                                    class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white leading-tight tracking-tight break-words">
                                    {{ $this->selectedTask->title }}
                                </h2>
                                <div class="flex items-center flex-wrap gap-2 text-sm">
                                    <span
                                        class="text-primary-600 font-bold hover:underline cursor-pointer tracking-tight">{{ $this->selectedTask->client->name }}</span>
                                    <span class="text-slate-300 font-light">•</span>
                                    <span
                                        class="text-slate-600 dark:text-slate-400 font-medium tracking-tight">{{ $this->selectedTask->location ?? __('Remote') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                @php
                                    $canApply = $this->selectedTask
                                        ? ! app(TaskApplicationRepositoryInterface::class)->hasFreelancerApplied(
                                            $this->selectedTask->id,
                                            auth()->id(),
                                        )
                                        : false;
                                @endphp

                                <div @class(['cursor-not-allowed' => !$canApply])>
                                    <flux:button variant="primary" wire:click="startApplication" :disabled="!$canApply"
                                        @class([
                                            'bg-primary-600 hover:bg-primary-700 text-white font-extrabold px-8 py-3 rounded-xl shadow-md shadow-primary-500/20 active:scale-95 transition-all text-xs uppercase tracking-widest disabled:opacity-50',
                                            'pointer-events-none' => !$canApply
                                        ])>
                                        {{ $canApply ? __('Apply for this Task') : __('Application Submitted') }}
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Scrollable Content Body --}}
                    <div class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-8 custom-scrollbar">
                        {{-- Task Metadata Section --}}
                        <section class="space-y-4">
                            <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <flux:icon.briefcase variant="mini" class="size-5 text-slate-400" />
                                {{ __('Task details') }}
                            </h4>

                            <div class="grid grid-cols-2 gap-4 pl-7">
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                        {{ __('Project Budget') }}</p>
                                    <p
                                        class="text-sm font-black text-emerald-600 bg-emerald-50 dark:bg-emerald-950/30 px-3 py-1 rounded-lg w-fit">
                                        ₱{{ number_format($this->selectedTask->budget_min) }} -
                                        ₱{{ number_format($this->selectedTask->budget_max) }}
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                        {{ __('Category') }}</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->category->name }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                        {{ __('Duration') }}</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->duration_days }} {{ __('Days') }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                        {{ __('Posted Date') }}</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </section>

                        {{-- Main Description Section --}}
                        <section class="space-y-4">
                            <h4
                                class="text-base font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-3">
                                {{ __('Full project description') }}</h4>
                            <div
                                class="prose dark:prose-invert prose-slate max-w-none text-slate-700 dark:text-slate-300 leading-relaxed text-sm pl-7 whitespace-pre-wrap">
                                {{ $this->selectedTask->description }}
                            </div>
                        </section>

                        {{-- Footer Metadata --}}
                        <div class="pt-6 border-t border-slate-100 dark:border-slate-800 opacity-60">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                {{ __('Posted') }} {{ $this->selectedTask->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div
                    class="h-full flex items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl sm:rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-800 p-8 text-center">
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">
                        {{ __('Select a task to view details') }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile Detail Modal (visible when task clicked on mobile < lg) --}}
    <flux:modal wire:model="showMobileDetailModal" class="lg:hidden w-[92vw] max-w-md sm:max-w-lg p-4 sm:p-6 space-y-4">
        @if ($this->selectedTask)
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <flux:badge size="sm" class="bg-primary-50 text-primary-700 font-bold uppercase text-[9px] px-2 py-0.5">
                        {{ $this->selectedTask->category->name }}
                    </flux:badge>
                    <flux:heading size="lg" class="font-bold leading-tight text-slate-900 dark:text-white">{{ $this->selectedTask->title }}</flux:heading>
                    <flux:subheading class="text-xs text-slate-500 dark:text-slate-400">{{ __('Posted by:') }} <strong class="text-slate-700 dark:text-slate-200">{{ $this->selectedTask->client->name }}</strong> • {{ $this->selectedTask->location ?? __('Remote') }}</flux:subheading>
                </div>

                <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-800">
                    <div>
                        <p class="text-[9px] uppercase font-black tracking-wider text-slate-400 mb-0.5">{{ __('Budget Range') }}</p>
                        <p class="text-xs sm:text-sm font-black text-emerald-600">₱{{ number_format($this->selectedTask->budget_min) }}–₱{{ number_format($this->selectedTask->budget_max) }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase font-black tracking-wider text-slate-400 mb-0.5">{{ __('Est. Duration') }}</p>
                        <p class="text-xs sm:text-sm font-black text-slate-900 dark:text-white">{{ $this->selectedTask->duration_days }} {{ __('Days') }}</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <h5 class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Project Description') }}</h5>
                    <div class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap max-h-48 overflow-y-auto p-3 bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-100 dark:border-slate-800 custom-scrollbar">
                        {{ $this->selectedTask->description }}
                    </div>
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="w-full sm:w-auto text-xs font-bold py-2">{{ __('Close') }}</flux:button>
                    </flux:modal.close>
                    @php
                        $canApply = $this->selectedTask
                            ? ! app(TaskApplicationRepositoryInterface::class)->hasFreelancerApplied(
                                $this->selectedTask->id,
                                auth()->id(),
                            )
                            : false;
                    @endphp
                    <flux:button variant="primary" wire:click="startApplication" :disabled="!$canApply"
                        class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs py-2 px-5 rounded-xl shadow-md shadow-primary-600/20">
                        {{ $canApply ? __('Apply Now') : __('Already Applied') }}
                    </flux:button>
                </div>
            </div>
        @endif
    </flux:modal>

    {{-- Submission Modal --}}
    <flux:modal wire:model="showApplyModal" class="w-[92vw] max-w-md sm:max-w-lg p-4 sm:p-6 space-y-5">
        <div class="space-y-1">
            <flux:heading size="lg" class="font-bold text-slate-900 dark:text-white">{{ __('Submit Your Proposal') }}</flux:heading>
            <flux:subheading class="text-xs text-slate-500 dark:text-slate-400">{{ __('For task:') }} <strong class="text-slate-700 dark:text-slate-200">{{ $this->selectedTask?->title }}</strong></flux:subheading>
        </div>

        <form wire:submit="submit" class="space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <flux:input wire:model="form.proposed_amount" :label="__('Your Bid Value (₱)')" type="number"
                    step="0.01" />
                <flux:input wire:model="form.proposed_duration_days" :label="__('Estimated Days')" type="number" />
            </div>

            <flux:textarea wire:model="form.cover_letter" :label="__('Cover Letter')"
                :placeholder="__('Explain why you are the best fit for this project...')" rows="4" />

            <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end">
                <flux:modal.close>
                    <flux:button variant="ghost" class="w-full sm:w-auto text-xs font-bold py-2">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs py-2 px-6 rounded-xl shadow-md shadow-primary-600/20">{{ __('Submit Application') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 20px;
    }

    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #334155;
    }
</style>
