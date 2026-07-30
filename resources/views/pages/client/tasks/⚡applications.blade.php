<?php

use App\Enums\ApplicationStatus;
use App\Enums\SubmissionStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;
use App\Services\TaskSubmissionService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Title('Task Applications')] class extends Component {
    public int $taskId;

    public bool $showRevisionModal = false;
    public ?int $selectedSubmissionId = null;

    #[Validate('required|min:10')]
    public string $revisionFeedback = '';

    public function mount(int $id)
    {
        $this->taskId = $id;

        // Ensure user owns this task
        $task = app(TaskRepositoryInterface::class)->find($id);

        if (! $task || $task->client_id !== auth()->id()) {
            abort(403);
        }
    }

    #[Computed]
    public function task()
    {
        return app(TaskRepositoryInterface::class)->find($this->taskId);
    }

    #[Computed]
    public function submissions()
    {
        return app(TaskSubmissionRepositoryInterface::class)->getForTask($this->taskId);
    }

    #[Computed]
    public function latestSubmission()
    {
        return app(TaskSubmissionRepositoryInterface::class)->getLatestForTask($this->taskId);
    }

    #[Computed]
    public function applications()
    {
        return app(TaskApplicationRepositoryInterface::class)
            ->getForTask($this->taskId)
            ->sortByDesc(function ($app) {
                return ($app->status === ApplicationStatus::Accepted || $app->status === ApplicationStatus::Completed) ? 1 : 0;
            })
            ->values();
    }

    #[Computed]
    public function hasAcceptedApplication(): bool
    {
        return $this->applications->contains(function ($app) {
            return $app->status === ApplicationStatus::Accepted || $app->status === ApplicationStatus::Completed;
        });
    }

    #[Computed]
    public function acceptedApplication()
    {
        return $this->applications->first(function ($app) {
            return $app->status === ApplicationStatus::Accepted || $app->status === ApplicationStatus::Completed;
        });
    }

    public function accept(int $id)
    {
        if ($this->hasAcceptedApplication) {
            Flux::toast(variant: 'danger', text: __('You have already accepted a freelancer for this task. You cannot accept multiple applicants.'));
            return;
        }

        app(TaskApplicationRepositoryInterface::class)->update($id, ['status' => ApplicationStatus::Accepted->value]);

        try {
            app(TaskRepositoryInterface::class)->update($this->taskId, ['status' => TaskStatus::InProgress->value]);
        } catch (\Throwable $e) {
            // Task status update fallback
        }

        Flux::toast(variant: 'success', text: __('Application accepted successfully! Freelancer hired.'));
    }

    public function reject(int $id)
    {
        if ($this->hasAcceptedApplication) {
            Flux::toast(variant: 'danger', text: __('The position is already filled. You cannot decline applicants once a freelancer is hired.'));
            return;
        }

        app(TaskApplicationRepositoryInterface::class)->update($id, ['status' => ApplicationStatus::Rejected->value]);

        Flux::toast(variant: 'warning', text: __('Application declined.'));
    }

    public function approveSubmission(int $submissionId, TaskSubmissionService $submissionService)
    {
        $submissionService->approveWork(
            submissionId: $submissionId,
            clientId: auth()->id()
        );

        unset($this->task);
        unset($this->submissions);
        unset($this->latestSubmission);
        unset($this->applications);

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
        unset($this->task);
        unset($this->submissions);
        unset($this->latestSubmission);

        Flux::toast(variant: 'warning', text: __('Revision request sent to freelancer.'));
    }

    public function startChat(int $freelancerId)
    {
        $conversation = app(ConversationRepositoryInterface::class)->findOrCreateBetween(
            userId1: auth()->id(),
            userId2: $freelancerId,
            taskId: $this->taskId
        );

        return $this->redirect(route('client.messages.index', ['conversation' => $conversation->id]), navigate: true);
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Header Section --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 mb-4 sm:mb-6">
                <a href="{{ route('client.tasks.index') }}" wire:navigate
                    class="group inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 bg-white/10 hover:bg-white/20 active:scale-95 backdrop-blur-md border border-white/20 hover:border-white/40 rounded-full text-xs font-bold text-white transition-all duration-300 shadow-sm hover:shadow-md">
                    <flux:icon.chevron-left class="size-4 text-white/90 group-hover:-translate-x-1 transition-transform duration-300" />
                    <span>{{ __('Back to Tasks') }}</span>
                </a>
                <div class="h-4 w-px bg-white/20 hidden sm:block"></div>
                <span
                    class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest text-white shadow-sm border border-white/10">
                    {{ __('Applicants Hub') }}
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl md:text-4xl font-extrabold leading-tight break-words">
                {{ __('Reviewing for:') }} <span class="text-secondary-500">{{ $this->task->title }}</span>
            </h1>
        </div>
        <div class="absolute top-0 right-0 w-48 h-48 sm:w-64 sm:h-64 bg-primary-500/20 rounded-full blur-[60px] sm:blur-[80px] pointer-events-none"></div>
    </section>

    {{-- Deliverables & Work Submission Review Section --}}
    @if ($this->submissions->isNotEmpty())
        <div class="space-y-4">
            <flux:heading level="2" class="text-lg sm:text-xl font-bold flex items-center gap-2 text-slate-900 dark:text-white">
                <flux:icon.arrow-up-tray class="size-5 text-emerald-600" />
                {{ __('Work Deliverables & Submissions') }}
                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] rounded-md font-bold uppercase">
                    {{ $this->submissions->count() }} {{ __('Submissions') }}
                </span>
            </flux:heading>

            @foreach ($this->submissions as $sub)
                <div @class([
                    'p-5 sm:p-6 rounded-2xl border transition-all space-y-4 shadow-sm',
                    'bg-amber-50/50 dark:bg-amber-950/30 border-amber-300 dark:border-amber-800' => $sub->status === \App\Enums\SubmissionStatus::Submitted,
                    'bg-emerald-50/50 dark:bg-emerald-950/30 border-emerald-300 dark:border-emerald-800' => $sub->status === \App\Enums\SubmissionStatus::Approved,
                    'bg-rose-50/50 dark:bg-rose-950/30 border-rose-300 dark:border-rose-800' => $sub->status === \App\Enums\SubmissionStatus::RevisionRequested,
                ])>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200/60 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                {{ $sub->freelancer->initials() }}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm">
                                    {{ $sub->freelancer->name }}
                                </h4>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
                                    {{ __('Submitted ') }} {{ $sub->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        <div>
                            @if ($sub->status === SubmissionStatus::Approved)
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-600 text-white shadow-xs">
                                    ✓ {{ __('Approved & Completed') }}
                                </span>
                            @elseif ($sub->status === SubmissionStatus::RevisionRequested)
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-rose-600 text-white shadow-xs">
                                    {{ __('Revision Requested') }}
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-500 text-white shadow-xs animate-pulse">
                                    {{ __('Awaiting Your Review') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Deliverable Summary Notes --}}
                    <div class="space-y-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Deliverable Notes:') }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 whitespace-pre-line bg-white/80 dark:bg-slate-900/60 p-3.5 rounded-xl border border-slate-200/50 dark:border-slate-800">
                            "{{ $sub->notes }}"
                        </p>
                    </div>

                    {{-- Links & File Attachments --}}
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if ($sub->submission_link)
                            <a href="{{ $sub->submission_link }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-xs transition-transform active:scale-95">
                                <flux:icon.link variant="mini" class="size-4" />
                                <span>{{ __('Open Project / Demo Link') }}</span>
                            </a>
                        @endif

                        @if ($sub->attachment_url)
                            <a href="{{ asset($sub->attachment_url) }}" target="_blank" download
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-transform active:scale-95">
                                <flux:icon.arrow-down-tray variant="mini" class="size-4" />
                                <span>{{ __('Download Deliverable Attachment') }}</span>
                            </a>
                        @endif
                    </div>

                    {{-- Client Feedback (if previously requested revision) --}}
                    @if ($sub->client_feedback)
                        <div class="p-3 bg-rose-100/60 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 rounded-xl space-y-1">
                            <p class="text-[11px] font-bold text-rose-900 dark:text-rose-200">{{ __('Your Previous Feedback:') }}</p>
                            <p class="text-xs text-rose-800 dark:text-rose-300 italic font-medium">"{{ $sub->client_feedback }}"</p>
                        </div>
                    @endif

                    {{-- Action Buttons (for Submitted status) --}}
                    @if ($sub->status === SubmissionStatus::Submitted)
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-3 border-t border-slate-200/60 dark:border-slate-800">
                            <button type="button"
                                wire:click="openRevisionModal({{ $sub->id }})"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 active:scale-95 font-bold text-xs px-4 py-2.5 rounded-xl border border-rose-200 dark:border-rose-800 transition-all cursor-pointer">
                                <flux:icon.arrow-path class="size-4 text-rose-600 dark:text-rose-400" />
                                <span>{{ __('Request Revision') }}</span>
                            </button>

                            <button type="button"
                                wire:click="approveSubmission({{ $sub->id }})"
                                wire:confirm="Are you sure you want to approve this work? This will mark the task as complete."
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold px-6 py-2.5 rounded-xl shadow-lg shadow-emerald-600/30 text-xs transition-all cursor-pointer border-0">
                                <flux:icon.check-circle class="size-4 text-white" />
                                <span>{{ __('Approve Deliverable & Complete Task') }}</span>
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Applications List --}}
    <div class="space-y-4 sm:space-y-6">
        <div class="flex items-center justify-between px-1">
            <flux:heading level="2" class="text-lg sm:text-xl font-bold flex items-center gap-2 text-slate-900 dark:text-white">
                {{ __('Applicants List') }}
                <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold uppercase">
                    {{ $this->applications->count() }} {{ __('Total') }}
                </span>
            </flux:heading>
        </div>

        {{-- Banner when an applicant has already been hired --}}
        @if ($this->hasAcceptedApplication && $this->acceptedApplication)
            <div
                class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/60 rounded-xl p-3 sm:p-4 flex flex-col sm:flex-row items-center justify-center sm:justify-between gap-3 text-center sm:text-left shadow-sm">
                <div class="flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3.5 text-center sm:text-left">
                    <div
                        class="size-8 sm:size-9 rounded-full bg-emerald-600 text-white flex items-center justify-center font-extrabold text-sm sm:text-base shrink-0">
                        ✓
                    </div>
                    <div>
                        <h4 class="font-bold text-emerald-900 dark:text-emerald-200 text-xs sm:text-sm">
                            {{ __('Freelancer Hired!') }}
                        </h4>
                        <p class="text-[11px] sm:text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">
                            {{ __('You have accepted') }} <strong
                                class="font-bold text-emerald-950 dark:text-emerald-100">{{ $this->acceptedApplication->freelancer->name }}</strong>
                            {{ __('for this task. Other applications are now locked.') }}
                        </p>
                    </div>
                </div>
                <span
                    class="px-3 py-1 bg-emerald-600 text-white font-bold rounded-lg text-[9px] sm:text-[10px] tracking-wider uppercase shrink-0 shadow-sm">
                    {{ __('Position Filled') }}
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:gap-6">
            @forelse ($this->applications as $application)
                @php
                    $firstName = explode(' ', trim($application->freelancer->name))[0];
                    $isAccepted = $application->status === ApplicationStatus::Accepted || $application->status === ApplicationStatus::Completed;
                    $isOtherWhenHired = $this->hasAcceptedApplication && ! $isAccepted;
                @endphp
                <flux:card wire:key="app-{{ $application->id }}"
                    class="group relative transition-all duration-300 p-4 sm:p-6 {{ $isAccepted ? 'bg-emerald-50/40 dark:bg-emerald-950/30 border-2 border-emerald-500/80 shadow-lg shadow-emerald-500/10 rounded-2xl' : ($isOtherWhenHired ? 'bg-slate-50/80 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-800/40 opacity-70' : 'bg-white dark:bg-slate-900 border-slate-200/60 dark:border-slate-800/60 hover:shadow-lg') }}">
                    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                        {{-- Freelancer Profile Side --}}
                        <div class="flex-shrink-0 lg:w-64 space-y-4">
                            <div class="flex items-center gap-3.5">
                                <flux:avatar initials="{{ $application->freelancer->initials() }}"
                                    class="size-14 sm:size-16 {{ $isAccepted ? 'bg-emerald-600 ring-4 ring-emerald-500/30' : ($isOtherWhenHired ? 'bg-slate-400 dark:bg-slate-700' : 'bg-gradient-to-br from-emerald-500 to-teal-700') }} text-white font-bold" />
                                <div>
                                    <h4 class="font-bold {{ $isOtherWhenHired ? 'text-slate-600 dark:text-slate-400' : 'text-slate-900 dark:text-white' }} text-base">{{ $application->freelancer->name }}</h4>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 uppercase tracking-wide font-medium">
                                        {{ __('Expert Freelancer') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="p-2.5 {{ $isAccepted ? 'bg-emerald-100/50 dark:bg-emerald-900/40 border-emerald-200/50' : ($isOtherWhenHired ? 'bg-slate-200/40 dark:bg-slate-800/30 border-slate-200/40' : 'bg-slate-50 dark:bg-slate-800/50 border-slate-100 dark:border-slate-800') }} rounded-xl border">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Bid') }}</p>
                                    <p class="text-sm font-black {{ $isAccepted ? 'text-emerald-700 dark:text-emerald-400' : ($isOtherWhenHired ? 'text-slate-500' : 'text-primary-600 dark:text-primary-400') }}">
                                        ₱{{ number_format($application->proposed_amount) }}</p>
                                </div>
                                <div class="p-2.5 {{ $isAccepted ? 'bg-emerald-100/50 dark:bg-emerald-900/40 border-emerald-200/50' : ($isOtherWhenHired ? 'bg-slate-200/40 dark:bg-slate-800/30 border-slate-200/40' : 'bg-slate-50 dark:bg-slate-800/50 border-slate-100 dark:border-slate-800') }} rounded-xl border">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Days') }}</p>
                                    <p class="text-sm font-black {{ $isOtherWhenHired ? 'text-slate-500' : 'text-slate-900 dark:text-white' }}">
                                        {{ $application->proposed_duration_days }}</p>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="space-y-2 pt-1">
                                @if ($isAccepted)
                                    <div
                                        class="w-full py-2.5 bg-emerald-600 text-white font-bold text-center rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-md shadow-emerald-600/20">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ __('Hired Freelancer') }}
                                    </div>
                                    <flux:button variant="subtle" icon="chat-bubble-left-right"
                                        wire:click="startChat({{ $application->freelancer_id }})"
                                        class="w-full font-bold rounded-xl text-xs text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800">
                                        {{ __('Message') }} {{ $firstName }}
                                    </flux:button>
                                @elseif ($application->status === ApplicationStatus::Rejected)
                                    <div
                                        class="w-full py-2 bg-slate-200/60 dark:bg-slate-800/40 text-slate-400 dark:text-slate-500 font-bold text-center rounded-xl text-xs flex items-center justify-center gap-1.5 border border-slate-300/40 dark:border-slate-700/40 cursor-not-allowed">
                                        {{ __('Declined') }}
                                    </div>
                                @elseif ($application->status === ApplicationStatus::Pending)
                                    @if ($this->hasAcceptedApplication)
                                        <button disabled type="button"
                                            class="w-full py-2.5 bg-slate-200/70 dark:bg-slate-800/60 text-slate-400 dark:text-slate-500 font-bold rounded-xl text-xs flex items-center justify-center gap-1.5 cursor-not-allowed border border-slate-300/50 dark:border-slate-700/50">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            {{ __('Position Filled') }}
                                        </button>
                                    @else
                                        <flux:button variant="primary"
                                            class="bg-primary-600 hover:bg-primary-700 text-white font-bold w-full rounded-xl text-xs"
                                            wire:click="accept({{ $application->id }})" icon="check"
                                            wire:confirm="Are you sure you want to hire this freelancer?">
                                            {{ __('Accept') }}
                                        </flux:button>
                                        <flux:button variant="subtle" icon="chat-bubble-left-right"
                                            wire:click="startChat({{ $application->freelancer_id }})"
                                            class="w-full font-bold rounded-xl text-xs text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800">
                                            {{ __('Message') }} {{ $firstName }}
                                        </flux:button>
                                        <flux:button variant="ghost"
                                            class="text-slate-400 hover:text-red-500 w-full text-xs"
                                            wire:click="reject({{ $application->id }})" icon="x-mark">
                                            {{ __('Decline') }}
                                        </flux:button>
                                    @endif
                                @endif
                            </div>
                        </div>

                        {{-- Proposal Content --}}
                        <div class="flex-grow flex flex-col space-y-4 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                            <div class="flex items-center justify-between">
                                @if ($isAccepted)
                                    <flux:badge size="sm"
                                        class="bg-emerald-600 text-white font-bold px-3 py-1 uppercase tracking-tighter text-[10px]">
                                        ✓ {{ __('Hired') }}
                                    </flux:badge>
                                @elseif ($isOtherWhenHired)
                                    <flux:badge size="sm"
                                        class="bg-slate-200 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-300 dark:border-slate-700 font-bold px-3 py-1 uppercase tracking-tighter text-[10px]">
                                        {{ __('Position Filled') }}
                                    </flux:badge>
                                @else
                                    <flux:badge size="sm"
                                        class="bg-secondary-50 text-secondary-600 border-secondary-100 font-bold px-3 py-1 uppercase tracking-tighter text-[10px]">
                                        {{ ucfirst($application->status->value) }}
                                    </flux:badge>
                                @endif
                                <span
                                    class="text-slate-400 text-xs font-medium">{{ $application->created_at->diffForHumans() }}</span>
                            </div>

                            <div
                                class="flex-1 flex flex-col justify-start {{ $isAccepted ? 'bg-emerald-100/40 dark:bg-emerald-950/40 border-emerald-200/60 dark:border-emerald-800/40' : ($isOtherWhenHired ? 'bg-slate-100/50 dark:bg-slate-800/30 border-slate-200/40 dark:border-slate-700/40' : 'bg-primary-50/30 dark:bg-primary-950/20 border-primary-100/50 dark:border-primary-900/30') }} p-4 sm:p-6 rounded-2xl border relative overflow-hidden">
                                <div class="absolute top-0 right-0 p-4 opacity-10">
                                    <flux:icon.chat-bubble-bottom-center-text class="size-12 {{ $isAccepted ? 'text-emerald-600' : 'text-primary-500' }}" />
                                </div>
                                <h5
                                    class="text-xs font-bold {{ $isAccepted ? 'text-emerald-800 dark:text-emerald-300' : ($isOtherWhenHired ? 'text-slate-500' : 'text-primary-700 dark:text-primary-400') }} uppercase tracking-widest flex items-center gap-1.5 mb-1">
                                    {{ __('Cover Letter') }}
                                </h5>
                                <p class="my-auto {{ $isOtherWhenHired ? 'text-slate-500 dark:text-slate-400' : 'text-slate-600 dark:text-slate-300' }} text-xs sm:text-sm leading-relaxed italic whitespace-pre-line">"{{ trim($application->cover_letter) }}"</p>
                            </div>
                        </div>
                    </div>
                </flux:card>
            @empty
                {{-- Empty State --}}
                <div
                    class="py-16 sm:py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl sm:rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800 px-4 text-center">
                    <div class="p-3.5 sm:p-4 bg-white dark:bg-slate-800 rounded-full shadow-lg mb-4 sm:mb-6">
                        <flux:icon.user-plus class="size-8 sm:size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ __('No applications yet') }}
                    </flux:heading>
                    <flux:subheading
                        class="text-center max-w-xs uppercase font-bold tracking-widest text-[10px] text-slate-400">
                        {{ __('Great talent takes a moment to process. Check back soon!') }}
                    </flux:subheading>
                </div>
            @endforelse
        </div>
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
