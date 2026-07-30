<?php

use App\Enums\TaskStatus;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;
use App\Services\Freelancer\TaskService;
use App\Services\TaskSubmissionService;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new #[Title('My Jobs')] class extends Component {
    use WithFileUploads;
    use WithPagination;

    public bool $showCompleteModal = false;
    public bool $showExtensionModal = false;
    public bool $showSubmitWorkModal = false;

    public ?int $selectedJobId = null;
    public ?int $selectedTaskId = null;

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

    #[Validate('required|min:10')]
    public string $completionNote = '';

    #[Validate('required|integer|min:1')]
    public int $extensionDays = 1;

    #[Validate('required|min:10')]
    public string $extensionReason = '';

    #[Validate('required|min:10')]
    public string $submissionNotes = '';
    public $submissionAttachment = null;
    public ?string $submissionLink = '';

    #[Computed]
    public function allJobs()
    {
        return app(TaskApplicationRepositoryInterface::class)->getAllJobsForFreelancer(auth()->id());
    }

    #[Computed]
    public function jobs()
    {
        return app(TaskApplicationRepositoryInterface::class)->getJobsForFreelancer(
            freelancerId: auth()->id(),
            status: $this->selectedStatus,
            perPage: 6
        );
    }

    #[Computed]
    public function inProgressCount(): int
    {
        return $this->allJobs->filter(fn ($j) => $j->task && $j->task->status === TaskStatus::InProgress)->count();
    }

    #[Computed]
    public function underReviewCount(): int
    {
        return $this->allJobs->filter(fn ($j) => $j->task && $j->task->status === TaskStatus::UnderReview)->count();
    }

    #[Computed]
    public function revisionCount(): int
    {
        return $this->allJobs->filter(fn ($j) => $j->task && $j->task->status === TaskStatus::RevisionRequested)->count();
    }

    #[Computed]
    public function completedCount(): int
    {
        return $this->allJobs->filter(fn ($j) => $j->task && $j->task->status === TaskStatus::Completed)->count();
    }

    public function openCompleteModal(int $jobId): void
    {
        $this->resetErrorBag();
        $this->selectedJobId = $jobId;
        $this->completionNote = '';
        $this->showCompleteModal = true;
    }

    public function openExtensionModal(int $jobId): void
    {
        $this->resetErrorBag();
        $this->selectedJobId = $jobId;
        $this->extensionDays = 1;
        $this->extensionReason = '';
        $this->showExtensionModal = true;
    }

    public function openSubmitWorkModal(int $taskId): void
    {
        $this->resetErrorBag();
        $this->selectedTaskId = $taskId;
        $this->submissionNotes = '';
        $this->submissionAttachment = null;
        $this->submissionLink = '';
        $this->showSubmitWorkModal = true;
    }

    public function submitWork(TaskSubmissionService $submissionService): void
    {
        $this->validateOnly('submissionNotes');

        $attachmentUrl = null;
        if ($this->submissionAttachment) {
            $path = $this->submissionAttachment->store('task-deliverables', 'public');
            $attachmentUrl = Storage::url($path);
        }

        $submissionService->submitWork(
            taskId: $this->selectedTaskId,
            freelancerId: auth()->id(),
            notes: $this->submissionNotes,
            attachmentUrl: $attachmentUrl,
            submissionLink: $this->submissionLink ?: null
        );

        $this->showSubmitWorkModal = false;
        unset($this->jobs);

        Flux::toast(variant: 'success', text: __('Work deliverable submitted successfully! Client notified.'));
    }

    public function startChat(int $clientId, int $taskId)
    {
        $conversation = app(ConversationRepositoryInterface::class)->findOrCreateBetween(
            userId1: auth()->id(),
            userId2: $clientId,
            taskId: $taskId
        );

        return $this->redirect(route('freelancer.messages.index', ['conversation' => $conversation->id]), navigate: true);
    }

    public function executeComplete(TaskService $taskService): void
    {
        $this->validateOnly('completionNote');

        $taskService->markJobComplete(
            $this->selectedJobId,
            auth()->id(),
            $this->completionNote
        );

        $this->showCompleteModal = false;

        Flux::toast(variant: 'success', text: __('Completion request sent to client.'));
    }

    public function executeExtension(TaskApplicationRepositoryInterface $taskAppRepo): void
    {
        $this->validateOnly('extensionDays');
        $this->validateOnly('extensionReason');

        $taskAppRepo->requestExtension(
            $this->selectedJobId,
            auth()->id(),
            $this->extensionDays,
            $this->extensionReason
        );

        $this->showExtensionModal = false;

        Flux::toast(variant: 'info', text: __('Extension request sent.'));
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Header Section --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 sm:gap-8">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span
                            class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Workspace') }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Your Active') }} <span class="text-secondary-500">{{ __('Jobs.') }}</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Manage your ongoing projects, submit deliverables, and communicate with your clients directly.') }}
                    </p>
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

    {{-- Status Filter Bar --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <button type="button"
            wire:click="selectStatus(null)"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => is_null($selectedStatus),
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => !is_null($selectedStatus),
            ])>
            <span>{{ __('All Jobs') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => is_null($selectedStatus),
                'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200' => !is_null($selectedStatus),
            ])>
                {{ $this->allJobs->count() }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('in_progress')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === 'in_progress',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== 'in_progress',
            ])>
            <flux:icon.bolt variant="mini" class="size-3.5" />
            <span>{{ __('In Progress') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === 'in_progress',
                'bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300' => $selectedStatus !== 'in_progress',
            ])>
                {{ $this->inProgressCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('under_review')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === 'under_review',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== 'under_review',
            ])>
            <flux:icon.clock variant="mini" class="size-3.5" />
            <span>{{ __('Under Review') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === 'under_review',
                'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300' => $selectedStatus !== 'under_review',
            ])>
                {{ $this->underReviewCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('revision_requested')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === 'revision_requested',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== 'revision_requested',
            ])>
            <flux:icon.arrow-path variant="mini" class="size-3.5" />
            <span>{{ __('Revision Requested') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === 'revision_requested',
                'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300' => $selectedStatus !== 'revision_requested',
            ])>
                {{ $this->revisionCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('completed')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === 'completed',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== 'completed',
            ])>
            ✓ <span>{{ __('Completed') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === 'completed',
                'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300' => $selectedStatus !== 'completed',
            ])>
                {{ $this->completedCount }}
            </span>
        </button>
    </div>

    {{-- Active Jobs --}}
    <div class="space-y-4 sm:space-y-6">
        <div class="flex items-center justify-between px-1">
            <flux:heading level="2" class="text-lg sm:text-xl font-bold flex items-center gap-2">
                {{ __('Ongoing Work') }}
                <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold">
                    {{ $this->jobs->total() }}
                </span>
            </flux:heading>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:gap-6">
            @forelse ($this->jobs as $job)
                <flux:card
                    class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg border-slate-200/60 dark:border-slate-800/60 p-4 sm:p-6 md:p-8 space-y-4 sm:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <flux:badge size="sm"
                                class="bg-primary-50 text-primary-700 border-primary-100 font-bold uppercase tracking-tighter text-[9px] sm:text-[10px]">
                                {{ $job->task->category->name ?? __('Task') }}
                            </flux:badge>
                            <flux:heading level="3"
                                class="text-lg sm:text-2xl font-bold group-hover:text-primary-600 transition-colors leading-snug break-words">
                                {{ $job->task->title }}
                            </flux:heading>
                            <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                <flux:icon.user variant="mini" class="size-3.5" />
                                {{ __('Client: ') }} <span
                                    class="font-bold text-slate-700 dark:text-slate-200">{{ $job->task->client->name }}</span>
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            @if ($job->task->status === TaskStatus::UnderReview)
                                <flux:badge size="sm"
                                    class="bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-950/50 dark:text-amber-300 font-black uppercase tracking-widest text-[9px] sm:text-[10px] px-2.5 py-1">
                                    <flux:icon.clock variant="mini" class="size-3 mr-1" />
                                    {{ __('Under Review') }}
                                </flux:badge>
                            @elseif ($job->task->status === TaskStatus::RevisionRequested)
                                <flux:badge size="sm"
                                    class="bg-rose-100 text-rose-800 border-rose-300 dark:bg-rose-950/50 dark:text-rose-300 font-black uppercase tracking-widest text-[9px] sm:text-[10px] px-2.5 py-1">
                                    <flux:icon.arrow-path variant="mini" class="size-3 mr-1" />
                                    {{ __('Revision Requested') }}
                                </flux:badge>
                            @else
                                <flux:badge size="sm"
                                    class="bg-emerald-100 text-emerald-700 border-emerald-200 font-black uppercase tracking-widest text-[9px] sm:text-[10px] px-2.5 py-1">
                                    <flux:icon.bolt variant="mini" class="size-3 mr-1" />
                                    {{ __('In Progress') }}
                                </flux:badge>
                            @endif
                        </div>
                    </div>

                    {{-- Revision Feedback Banner (if any) --}}
                    @if ($job->task->status === TaskStatus::RevisionRequested)
                        @php
                            $latestSub = $job->task->submissions->last();
                        @endphp
                        @if ($latestSub && $latestSub->client_feedback)
                            <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 rounded-xl space-y-1">
                                <p class="text-xs font-bold text-rose-900 dark:text-rose-200 flex items-center gap-1.5">
                                    <flux:icon.exclamation-triangle variant="mini" class="size-4 text-rose-600" />
                                    {{ __('Client Revision Feedback:') }}
                                </p>
                                <p class="text-xs text-rose-800 dark:text-rose-300 italic font-medium">
                                    "{{ $latestSub->client_feedback }}"
                                </p>
                            </div>
                        @endif
                    @endif

                    {{-- Key Details --}}
                    <div
                        class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 p-3.5 sm:p-5 bg-slate-50 dark:bg-slate-800/50 rounded-xl sm:rounded-2xl border border-slate-100 dark:border-slate-800">
                        <div>
                            <p class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">
                                {{ __('Agreed Price') }}</p>
                            <p class="text-base sm:text-lg font-black text-slate-900 dark:text-white">
                                ₱{{ number_format($job->proposed_amount) }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">
                                {{ __('Duration') }}</p>
                            <p class="text-base sm:text-lg font-black text-slate-900 dark:text-white">
                                {{ $job->proposed_duration_days }} <span
                                    class="text-xs sm:text-sm font-medium text-slate-500">{{ __('days') }}</span></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">
                                {{ __('Deadline') }}</p>
                            <p class="text-base sm:text-lg font-black text-primary-600 dark:text-primary-400">
                                {{ $job->task->deadline ? Carbon::parse($job->task->deadline)->format('M d, Y') : __('Not set') }}
                            </p>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div
                        class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 justify-end pt-3 sm:pt-4 border-t border-slate-100 dark:border-slate-800">
                        <flux:button variant="subtle" icon="chat-bubble-left-right" class="w-full sm:w-auto font-bold text-xs py-2.5 rounded-xl border border-slate-200 dark:border-slate-700"
                            wire:click="startChat({{ $job->task->client_id }}, {{ $job->task->id }})">
                            {{ __('Message Client') }}
                        </flux:button>
                        <flux:button variant="ghost" class="w-full sm:w-auto text-slate-500 hover:text-slate-800 font-bold text-xs py-2.5"
                            wire:click="openExtensionModal({{ $job->id }})">
                            {{ __('Request Extension') }}
                        </flux:button>
                        <button type="button"
                            wire:click="openSubmitWorkModal({{ $job->task->id }})"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-600/30 text-xs transition-all cursor-pointer border-0">
                            <flux:icon.arrow-up-tray class="size-4 text-white" />
                            <span>{{ $job->task->status === TaskStatus::RevisionRequested ? __('Submit Revised Work') : __('Submit Deliverables') }}</span>
                        </button>
                    </div>
                </flux:card>
            @empty
                <div
                    class="col-span-full py-16 sm:py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl sm:rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800 px-4 text-center">
                    <div class="p-3.5 sm:p-4 bg-white dark:bg-slate-800 rounded-full shadow-md mb-4 sm:mb-6">
                        <flux:icon.briefcase class="size-8 sm:size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ __('No active jobs right now') }}
                    </flux:heading>
                    <flux:subheading class="text-center max-w-xs mb-6 sm:mb-8 text-xs sm:text-sm">
                        {{ __('Browse available tasks and submit proposals to get started with your next project.') }}
                    </flux:subheading>
                    <flux:button variant="primary"
                        class="bg-primary-600 hover:bg-primary-700 text-white rounded-xl px-6 py-3 font-bold text-xs"
                        :href="route('freelancer.tasks.index')" wire:navigate>
                        {{ __('Browse Tasks') }}
                    </flux:button>
                </div>
            @endforelse

            {{-- Custom Compact Livewire Pagination --}}
            @if ($this->jobs->hasPages())
                <div class="pt-6 pb-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200/80 dark:border-slate-800">
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
                        {{ __('Showing') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->jobs->firstItem() }}</span>-{{ $this->jobs->lastItem() }} {{ __('of') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->jobs->total() }}</span>
                    </p>

                    <div class="flex items-center gap-1.5 shrink-0">
                        {{-- Previous Button --}}
                        @if ($this->jobs->onFirstPage())
                            <button disabled type="button"
                                class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                                &larr; {{ __('Prev') }}
                            </button>
                        @else
                            <button type="button" wire:click="previousPage('page')" wire:loading.attr="disabled"
                                class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                                &larr; {{ __('Prev') }}
                            </button>
                        @endif

                        {{-- Page Number Buttons --}}
                        @for ($p = 1; $p <= $this->jobs->lastPage(); $p++)
                            @if ($p == $this->jobs->currentPage())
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
                        @if ($this->jobs->hasMorePages())
                            <button type="button" wire:click="nextPage('page')" wire:loading.attr="disabled"
                                class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                                {{ __('Next') }} &rarr;
                            </button>
                        @else
                            <button disabled type="button"
                                class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                                {{ __('Next') }} &rarr;
                            </button>
                        @endif
                    </div>
                </div>
            @endif
    </div>

    @include('pages.freelancer.jobs.partials.complete-modal')
    @include('pages.freelancer.jobs.partials.extension-modal')
    @include('pages.freelancer.jobs.partials.submit-work-modal')
</div>
</div>
