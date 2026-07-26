<?php

use App\Livewire\Forms\Freelancer\TaskApplicationForm;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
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

    /**
     * Initialize the component and auto-select the first task.
     */
    public function mount()
    {
        $this->autoSelectFirstTask();
    }

    /**
     * Handle task selection.
     */
    public function selectTask(int $id)
    {
        $this->selectedTaskId = $id;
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
     * Submit the freelancer proposal.
     */
    public function submit(TaskService $taskService): void
    {
        $this->validate();

        $taskService->submitApplication(
            $this->selectedTask->id,
            auth()->id(),
            $this->form->toArray()
        );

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
        return app(TaskRepositoryInterface::class)->getBrowseTasks([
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

<div class="space-y-10 min-h-screen">
    {{-- Hero Hub Header --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Opportunity Hub') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Find Your Next,') }} <span class="text-secondary-500">{{ __('Big Win.') }}</span>
                    </h1>
                    <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Explore high-quality tasks from across the platform. Filter by category, keywords, and find the perfect match for your skills.') }}
                    </p>
                </div>

                <div class="w-full lg:w-[400px] space-y-4">
                    <flux:input wire:model.live.debounce.300ms="search" placeholder="Search for opportunities..."
                        icon="magnifying-glass"
                        class="bg-white/10 backdrop-blur-md border-white/20 text-white placeholder:text-white/50" />

                    <flux:select wire:model.live="category"
                        class="bg-white/10 backdrop-blur-md border-white/20 text-white [&_select]:bg-transparent [&_select]:text-white focus-within:bg-primary-500/20">
                        <flux:select.option value="">{{ __('All Categories') }}</flux:select.option>
                        @foreach ($this->categories as $category)
                            <flux:select.option :value="$category->slug">{{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
            </div>
        </div>

        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-64 h-64 bg-primary-500/20 rounded-full blur-[80px]">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-48 h-48 bg-secondary-500/20 rounded-full blur-[60px]">
        </div>
    </section>

    {{-- Main Split Layout Container --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start relative lg:px-2">

        {{-- Left Panel: Condensed Task Stream --}}
        <div
            class="w-full lg:w-[450px] space-y-4 shrink-0 overflow-y-auto lg:h-[calc(100vh-100px)] lg:sticky lg:top-4 pr-2 custom-scrollbar pb-32">
            <div class="px-2 mb-4">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1 leading-none">
                    Opportunities Found</p>
                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ $this->tasks->total() }} available
                    projects</h4>
            </div>

            <div class="space-y-4">
                @forelse ($this->tasks as $task)
                    <div wire:key="task-card-{{ $task->id }}" wire:click="selectTask({{ $task->id }})"
                        @class([
                            'relative p-6 bg-white dark:bg-slate-900 border transition-all duration-300 cursor-pointer rounded-2xl group shadow-sm',
                            'border-primary-600 ring-4 ring-primary-600/5 shadow-xl shadow-primary-900/10 z-10' =>
                                $this->selectedTaskId === $task->id,
                            'border-slate-100 dark:border-slate-800 hover:shadow-lg hover:border-slate-200 dark:hover:border-slate-700' =>
                                $this->selectedTaskId !== $task->id,
                        ])>

                        {{-- Small Bookmark Flag --}}
                        <div class="absolute top-6 right-6 opacity-0 group-hover:opacity-100 transition-opacity">
                            <flux:icon.bookmark variant="mini" class="size-5 text-slate-300 hover:text-primary-600" />
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                {{-- Customer Avatar --}}
                                <div
                                    class="shrink-0 size-12 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-lg font-black text-white shadow-lg group-hover:scale-110 transition-transform">
                                    {{ substr($task->customer->name, 0, 1) }}
                                </div>

                                <div class="flex-1 pr-6">
                                    <h3
                                        class="text-lg font-bold text-slate-900 dark:text-white group-hover:text-primary-600 leading-tight mb-1 transition-colors">
                                        {{ $task->title }}
                                    </h3>
                                    <div class="space-y-0.5">
                                        <p
                                            class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tighter">
                                            {{ $task->customer->name }}</p>
                                        <p
                                            class="text-xs text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest">
                                            {{ $task->location ?? __('Remote') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between pt-2 border-t border-slate-50 dark:border-slate-800/50">
                                <div
                                    class="px-3 py-1.5 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-[10px] font-black rounded-lg uppercase tracking-tight">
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
                        class="py-24 text-center bg-slate-50 dark:bg-slate-900/50 rounded-[2rem] border-2 border-dashed border-slate-200">
                        <flux:icon.magnifying-glass class="size-10 text-slate-300 mx-auto mb-4" />
                        <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">No opportunities found</p>
                    </div>
                @endforelse
            </div>

            <div class="py-12">
                {{ $this->tasks->links() }}
            </div>
        </div>

        {{-- Right Panel: Deep-Dive Detail View --}}
        <div class="flex-1 w-full lg:sticky lg:top-4 lg:h-[calc(100vh-40px)]">
            @if ($this->selectedTask)
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-2xl flex flex-col h-full overflow-hidden">

                    {{-- Header Section --}}
                    <div class="p-10 pb-8 border-b border-slate-100 dark:border-slate-800">
                        <div class="space-y-8">
                            <div class="space-y-4">
                                <h2
                                    class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white leading-[1.1] tracking-tight">
                                    {{ $this->selectedTask->title }}
                                </h2>
                                <div class="flex items-center flex-wrap gap-3">
                                    <span
                                        class="text-primary-600 font-black hover:underline cursor-pointer text-lg tracking-tight">{{ $this->selectedTask->customer->name }}</span>
                                    <span class="text-slate-300 font-light">•</span>
                                    <span
                                        class="text-slate-600 dark:text-slate-400 font-bold text-lg tracking-tight">{{ $this->selectedTask->location ?? __('Remote') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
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
                                            'bg-primary-600 hover:bg-primary-700 text-white font-black px-12 py-7 rounded-2xl shadow-xl shadow-primary-500/20 active:scale-95 transition-all text-sm uppercase tracking-widest disabled:opacity-50',
                                            'pointer-events-none' => !$canApply
                                        ])>
                                        {{ $canApply ? __('Apply for this Task') : __('Application Submitted') }}
                                    </flux:button>
                                </div>
                                <flux:button variant="ghost"
                                    class="rounded-2xl p-4 border-2 border-slate-100 hover:bg-slate-50 transition-colors">
                                    <flux:icon.bookmark class="size-6 text-slate-700" />
                                </flux:button>
                                <flux:button variant="ghost"
                                    class="rounded-2xl p-4 border-2 border-slate-100 hover:bg-slate-50 transition-colors">
                                    <flux:icon.share class="size-6 text-slate-700" />
                                </flux:button>
                            </div>
                        </div>
                    </div>

                    {{-- Scrollable Content Body --}}
                    <div class="flex-1 overflow-y-auto p-10 space-y-12 custom-scrollbar">
                        {{-- Task Metadata Section --}}
                        <section class="space-y-8">
                            <h4 class="text-xl font-black text-slate-900 dark:text-white flex items-center gap-3">
                                <flux:icon.briefcase variant="mini" class="size-6 text-slate-400" />
                                {{ __('Task details') }}
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10 pl-9">
                                <div class="space-y-2">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                        {{ __('Project Budget') }}</p>
                                    <p
                                        class="text-xl font-black text-emerald-600 bg-emerald-50 dark:bg-emerald-900/10 px-4 py-2 rounded-xl w-fit">
                                        ₱{{ number_format($this->selectedTask->budget_min) }} -
                                        ₱{{ number_format($this->selectedTask->budget_max) }}
                                    </p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                        {{ __('Category') }}</p>
                                    <p class="text-xl font-black text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->category->name }}</p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                        {{ __('Duration') }}</p>
                                    <p class="text-xl font-black text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->duration_days }} {{ __('Days') }}</p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                        {{ __('Posted Date') }}</p>
                                    <p class="text-xl font-black text-slate-900 dark:text-white">
                                        {{ $this->selectedTask->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </section>

                        {{-- Main Description Section --}}
                        <section class="space-y-8">
                            <h4
                                class="text-xl font-black text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-6">
                                {{ __('Full project description') }}</h4>
                            <div
                                class="prose dark:prose-invert prose-slate max-w-none text-slate-700 dark:text-slate-300 leading-relaxed text-lg font-medium pl-9">
                                {{ $this->selectedTask->description }}
                            </div>
                        </section>

                        {{-- Footer Metadata --}}
                        <div class="pt-12 border-t border-slate-100 dark:border-slate-800 opacity-60">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                {{ __('Report this task') }} • {{ __('Posted') }}
                                {{ $this->selectedTask->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div
                    class="h-full flex items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-200">
                    <p class="text-slate-400 font-black uppercase tracking-widest">
                        {{ __('Select a task to view details') }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Submission Modal --}}
    <flux:modal wire:model="showApplyModal" class="md:w-[600px] space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Submit Your Proposal') }}</flux:heading>
            <flux:subheading>{{ __('For task:') }} {{ $this->selectedTask?->title }}</flux:subheading>
        </div>

        <form wire:submit="submit" class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="form.proposed_amount" :label="__('Your Bid Value (₱)')" type="number"
                    step="0.01" />
                <flux:input wire:model="form.proposed_duration_days" :label="__('Estimated Days')" type="number" />
            </div>

            <flux:textarea wire:model="form.cover_letter" :label="__('Cover Letter')"
                :placeholder="__('Explain why you are the best fit for this project...')" rows="5" />

            <div class="flex gap-2 justify-end">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Submit Application') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 20px;
        border: 2px solid transparent;
        background-clip: content-box;
    }

    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #1e293b;
    }
</style>
