<?php

use App\Enums\SubmissionStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;
use App\Services\TaskSubmissionService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Work Deliverables')] class extends Component {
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

    public bool $showRevisionModal = false;
    public ?int $selectedSubmissionId = null;

    #[Validate('required|min:10')]
    public string $revisionFeedback = '';

    #[Computed]
    public function clientTasks()
    {
        return app(TaskRepositoryInterface::class)->getForClient(auth()->id());
    }

    #[Computed]
    public function allSubmissions()
    {
        $taskIds = $this->clientTasks->pluck('id')->toArray();

        if (empty($taskIds)) {
            return collect();
        }

        return app(TaskSubmissionRepositoryInterface::class)
            ->query()
            ->with(['freelancer', 'task.category'])
            ->whereIn('task_id', $taskIds)
            ->latest()
            ->get();
    }

    #[Computed]
    public function submissions()
    {
        return app(TaskSubmissionRepositoryInterface::class)->getPaginatedForClient(
            clientId: auth()->id(),
            status: $this->selectedStatus,
            perPage: 6
        );
    }

    #[Computed]
    public function submittedCount(): int
    {
        return $this->allSubmissions->where('status', SubmissionStatus::Submitted)->count();
    }

    #[Computed]
    public function revisionCount(): int
    {
        return $this->allSubmissions->where('status', SubmissionStatus::RevisionRequested)->count();
    }

    #[Computed]
    public function approvedCount(): int
    {
        return $this->allSubmissions->where('status', SubmissionStatus::Approved)->count();
    }

    public function approveSubmission(int $submissionId, TaskSubmissionService $submissionService)
    {
        $submissionService->approveWork(
            submissionId: $submissionId,
            clientId: auth()->id()
        );

        unset($this->allSubmissions);
        unset($this->submissions);
        unset($this->clientTasks);

        Flux::toast(variant: 'success', text: __('Deliverable approved! Task marked as completed.'));
    }

    public function openRevisionModal(int $submissionId)
    {
        $this->resetErrorBag();
        $this->selectedSubmissionId = $submissionId;
        $this->revisionFeedback = '';
        $this->showRevisionModal = true;
    }

    public function executeRevision(TaskSubmissionService $submissionService)
    {
        $this->validateOnly('revisionFeedback');

        $submissionService->requestRevision(
            submissionId: $this->selectedSubmissionId,
            clientId: auth()->id(),
            feedback: $this->revisionFeedback
        );

        $this->showRevisionModal = false;
        unset($this->allSubmissions);
        unset($this->submissions);
        unset($this->clientTasks);

        Flux::toast(variant: 'warning', text: __('Revision request sent to freelancer.'));
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Header Section --}}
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
                        <span class="text-xs opacity-80 font-medium">{{ __('Deliverables Management') }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Work') }} <span class="text-secondary-500">{{ __('Deliverables.') }}</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Review project files, live demo links, and completion notes submitted by your hired freelancers.') }}
                    </p>
                </div>

                <div class="shrink-0 flex items-center gap-3">
                    <span class="px-4 py-2 bg-white/10 border border-white/20 rounded-2xl text-white text-xs font-extrabold flex items-center gap-2 shadow-xs">
                        <flux:icon.arrow-up-tray class="size-4 text-secondary-400" />
                        <span>{{ $this->allSubmissions->count() }} {{ __('Total Submissions') }}</span>
                    </span>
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
            <span>{{ __('All Submissions') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => is_null($selectedStatus),
                'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200' => !is_null($selectedStatus),
            ])>
                {{ $this->allSubmissions->count() }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ SubmissionStatus::Submitted->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === SubmissionStatus::Submitted->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== SubmissionStatus::Submitted->value,
            ])>
            <flux:icon.clock variant="mini" class="size-3.5" />
            <span>{{ __('Awaiting Review') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === SubmissionStatus::Submitted->value,
                'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300' => $selectedStatus !== SubmissionStatus::Submitted->value,
            ])>
                {{ $this->submittedCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ SubmissionStatus::RevisionRequested->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === SubmissionStatus::RevisionRequested->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== SubmissionStatus::RevisionRequested->value,
            ])>
            <flux:icon.arrow-path variant="mini" class="size-3.5" />
            <span>{{ __('Revision Requested') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === SubmissionStatus::RevisionRequested->value,
                'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300' => $selectedStatus !== SubmissionStatus::RevisionRequested->value,
            ])>
                {{ $this->revisionCount }}
            </span>
        </button>

        <button type="button"
            wire:click="selectStatus('{{ SubmissionStatus::Approved->value }}')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $selectedStatus === SubmissionStatus::Approved->value,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $selectedStatus !== SubmissionStatus::Approved->value,
            ])>
            ✓ <span>{{ __('Approved & Completed') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $selectedStatus === SubmissionStatus::Approved->value,
                'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300' => $selectedStatus !== SubmissionStatus::Approved->value,
            ])>
                {{ $this->approvedCount }}
            </span>
        </button>
    </div>

    {{-- Submissions List --}}
    <div class="space-y-6">
        @forelse ($this->submissions as $sub)
            <div @class([
                'p-5 sm:p-7 rounded-2xl sm:rounded-3xl border transition-all space-y-5 shadow-sm',
                'bg-amber-50/40 dark:bg-amber-950/20 border-amber-300 dark:border-amber-800/60' => $sub->status === SubmissionStatus::Submitted,
                'bg-emerald-50/40 dark:bg-emerald-950/20 border-emerald-300 dark:border-emerald-800/60' => $sub->status === SubmissionStatus::Approved,
                'bg-rose-50/40 dark:bg-rose-950/20 border-rose-300 dark:border-rose-800/60' => $sub->status === SubmissionStatus::RevisionRequested,
            ])>
                {{-- Task Badge & Header --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200/60 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <flux:badge size="sm" class="bg-primary-100 text-primary-700 dark:bg-primary-950 dark:text-primary-300 font-extrabold uppercase tracking-wider text-[10px]">
                            {{ $sub->task->category->name ?? __('Task') }}
                        </flux:badge>
                        <a href="{{ route('client.tasks.applications', $sub->task_id) }}" wire:navigate
                            class="font-extrabold text-slate-900 dark:text-white text-sm sm:text-base hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
                            {{ $sub->task->title }}
                        </a>
                    </div>

                    <div>
                        @if ($sub->status === SubmissionStatus::Approved)
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-emerald-600 text-white shadow-sm inline-flex items-center gap-1.5">
                                ✓ {{ __('Approved & Completed') }}
                            </span>
                        @elseif ($sub->status === SubmissionStatus::RevisionRequested)
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-rose-600 text-white shadow-sm inline-flex items-center gap-1.5">
                                <flux:icon.arrow-path class="size-3.5" />
                                {{ __('Revision Requested') }}
                            </span>
                        @else
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-amber-500 text-white shadow-sm animate-pulse inline-flex items-center gap-1.5">
                                <flux:icon.clock class="size-3.5" />
                                {{ __('Awaiting Your Review') }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Freelancer Meta --}}
                <div class="flex items-center gap-3.5">
                    <div class="size-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-extrabold flex items-center justify-center text-sm shadow-sm shrink-0">
                        {{ $sub->freelancer->initials() }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm">
                            {{ $sub->freelancer->name }}
                        </h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center gap-1.5 mt-0.5">
                            <flux:icon.clock variant="mini" class="size-3.5" />
                            {{ __('Submitted ') }} {{ $sub->created_at->format('M d, Y • h:i A') }} ({{ $sub->created_at->diffForHumans() }})
                        </p>
                    </div>
                </div>

                {{-- Deliverable Summary Notes --}}
                <div class="space-y-1.5">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <flux:icon.document-text variant="mini" class="size-4 text-slate-500" />
                        {{ __('Deliverable Summary / Freelancer Notes:') }}
                    </p>
                    <div class="text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 whitespace-pre-line bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-800 shadow-xs leading-relaxed">
                        {{ $sub->notes }}
                    </div>
                </div>

                {{-- Links & File Attachments --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @if ($sub->submission_link)
                        <a href="{{ $sub->submission_link }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs shadow-md transition-all active:scale-95">
                            <flux:icon.link class="size-4 text-secondary-400" />
                            <span>{{ __('Open Project / Demo Link') }}</span>
                            <flux:icon.arrow-top-right-on-square class="size-3.5 text-slate-400" />
                        </a>
                    @endif

                    @if ($sub->attachment_url)
                        <a href="{{ asset($sub->attachment_url) }}" target="_blank" download
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition-all active:scale-95">
                            <flux:icon.arrow-down-tray class="size-4 text-white" />
                            <span>{{ __('Download Deliverable Attachment') }}</span>
                        </a>
                    @endif
                </div>

                {{-- Client Feedback (if previously requested revision) --}}
                @if ($sub->client_feedback)
                    <div class="p-4 bg-rose-100/70 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 rounded-2xl space-y-1">
                        <p class="text-xs font-extrabold text-rose-900 dark:text-rose-200 flex items-center gap-1.5">
                            <flux:icon.exclamation-triangle class="size-4 text-rose-600" />
                            {{ __('Your Requested Revision Instructions:') }}
                        </p>
                        <p class="text-xs sm:text-sm text-rose-800 dark:text-rose-300 italic font-medium">"{{ $sub->client_feedback }}"</p>
                    </div>
                @endif

                {{-- Action Buttons (for Submitted status) --}}
                @if ($sub->status === SubmissionStatus::Submitted)
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-200/60 dark:border-slate-800">
                        <button type="button"
                            wire:click="openRevisionModal({{ $sub->id }})"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 active:scale-95 font-extrabold text-xs px-5 py-3 rounded-xl border border-rose-200 dark:border-rose-800 transition-all cursor-pointer">
                            <flux:icon.arrow-path class="size-4 text-rose-600 dark:text-rose-400" />
                            <span>{{ __('Request Revision') }}</span>
                        </button>

                        <button type="button"
                            wire:click="approveSubmission({{ $sub->id }})"
                            wire:confirm="Are you sure you want to approve this work? This will mark the task as complete."
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold px-6 py-3 rounded-xl shadow-lg shadow-emerald-600/30 text-xs transition-all cursor-pointer border-0">
                            <flux:icon.check-circle class="size-4 text-white" />
                            <span>{{ __('Approve Deliverable & Complete Task') }}</span>
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <div class="py-16 sm:py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl sm:rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800 px-4 text-center">
                <div class="p-4 bg-white dark:bg-slate-800 rounded-full shadow-md mb-4">
                    <flux:icon.arrow-up-tray class="size-10 text-emerald-500" />
                </div>
                <flux:heading level="4" class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white mb-2">
                    {{ __('No work deliverables found') }}
                </flux:heading>
                <flux:subheading class="text-center max-w-xs text-xs sm:text-sm">
                    {{ __('Once your hired freelancers submit work files or project links matching this filter, they will be listed here.') }}
                </flux:subheading>
            </div>
        @endforelse

        {{-- Reusable Pagination --}}
        <x-pagination :paginator="$this->submissions" />
    </div>

    {{-- Client Revision Modal --}}
    <flux:modal wire:model="showRevisionModal" class="md:w-lg space-y-6">
        <div class="space-y-2">
            <flux:heading level="2" class="text-xl font-bold flex items-center gap-2 text-rose-600">
                <flux:icon.arrow-path class="size-6 text-rose-600" />
                {{ __('Request Revision') }}
            </flux:heading>

            <flux:subheading class="text-xs">
                {{ __('Provide detailed notes on what needs to be fixed or adjusted by the freelancer.') }}
            </flux:subheading>
        </div>

        <form wire:submit="executeRevision" class="space-y-4">
            <flux:textarea
                wire:model="revisionFeedback"
                :label="__('Revision Instructions & Feedback')"
                :placeholder="__('Please specify exact changes required (e.g., fix color contrast on button, update logo layout)...')"
                rows="4"
                required
            />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                <flux:button variant="ghost" wire:click="$set('showRevisionModal', false)" class="font-bold text-xs">
                    {{ __('Cancel') }}
                </flux:button>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 active:scale-95 text-white font-extrabold px-6 py-2.5 rounded-xl shadow-lg shadow-rose-600/30 text-xs transition-all cursor-pointer border-0">
                    <flux:icon.paper-airplane class="size-4 text-white" />
                    <span>{{ __('Send Revision Request') }}</span>
                </button>
            </div>
        </form>
    </flux:modal>
</div>