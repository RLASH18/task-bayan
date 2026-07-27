<?php

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Task Applications')] class extends Component {
    public int $taskId;

    public function mount(int $id)
    {
        $this->taskId = $id;

        // Ensure user owns this task
        $task = app(TaskRepositoryInterface::class)->find($id);

        if (! $task || $task->customer_id !== auth()->id()) {
            abort(403);
        }
    }

    #[Computed]
    public function task()
    {
        return app(TaskRepositoryInterface::class)->find($this->taskId);
    }

    #[Computed]
    public function applications()
    {
        return app(TaskApplicationRepositoryInterface::class)->getForTask($this->taskId);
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
        app(TaskApplicationRepositoryInterface::class)->update($id, ['status' => ApplicationStatus::Rejected->value]);

        Flux::toast(variant: 'warning', text: __('Application rejected.'));
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Header Section --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <flux:button variant="ghost" icon="chevron-left" class="text-white/80 hover:text-white"
                    :href="route('customer.tasks.index')" wire:navigate />
                <span
                    class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest text-white">
                    {{ __('Applicants') }}
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl md:text-4xl font-extrabold leading-tight break-words">
                {{ __('Reviewing for:') }} <span class="text-secondary-500">{{ $this->task->title }}</span>
            </h1>
        </div>
        <div class="absolute top-0 right-0 w-48 h-48 sm:w-64 sm:h-64 bg-primary-500/20 rounded-full blur-[60px] sm:blur-[80px] pointer-events-none"></div>
    </section>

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
                class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 rounded-2xl p-4 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-3.5">
                    <div
                        class="size-9 sm:size-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-extrabold text-base sm:text-lg shrink-0">
                        ✓
                    </div>
                    <div>
                        <h4 class="font-bold text-emerald-900 dark:text-emerald-200 text-sm sm:text-base">
                            {{ __('Freelancer Hired!') }}
                        </h4>
                        <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">
                            {{ __('You have accepted') }} <strong
                                class="font-bold text-emerald-950 dark:text-emerald-100">{{ $this->acceptedApplication->freelancer->name }}</strong>
                            {{ __('for this task. Other applications are now locked.') }}
                        </p>
                    </div>
                </div>
                <span
                    class="px-3.5 py-1.5 bg-emerald-600 text-white font-bold rounded-xl text-[10px] sm:text-xs tracking-wider uppercase shrink-0 shadow-sm">
                    {{ __('Position Filled') }}
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:gap-6">
            @forelse ($this->applications as $application)
                @php
                    $firstName = explode(' ', trim($application->freelancer->name))[0];
                @endphp
                <flux:card wire:key="app-{{ $application->id }}"
                    class="group relative bg-white dark:bg-slate-900 border-slate-200/60 dark:border-slate-800/60 hover:shadow-lg transition-all duration-300 p-4 sm:p-6">
                    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                        {{-- Freelancer Profile Side --}}
                        <div class="flex-shrink-0 lg:w-64 space-y-4">
                            <div class="flex items-center gap-3.5">
                                <flux:avatar initials="{{ $application->freelancer->initials() }}"
                                    class="size-14 sm:size-16 bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold ring-2 ring-emerald-500/30" />
                                <div>
                                    <h4 class="font-bold text-slate-900 dark:text-white text-base">{{ $application->freelancer->name }}</h4>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 uppercase tracking-wide font-medium">
                                        {{ __('Expert Freelancer') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="p-2.5 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Bid') }}</p>
                                    <p class="text-sm font-black text-primary-600 dark:text-primary-400">
                                        ₱{{ number_format($application->proposed_amount) }}</p>
                                </div>
                                <div class="p-2.5 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-800">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Days') }}</p>
                                    <p class="text-sm font-black text-slate-900 dark:text-white">
                                        {{ $application->proposed_duration_days }}</p>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="space-y-2 pt-1">
                                @if ($application->status === ApplicationStatus::Accepted || $application->status === ApplicationStatus::Completed)
                                    <div
                                        class="w-full py-2.5 bg-emerald-600 text-white font-bold text-center rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-md shadow-emerald-600/20">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ __('Hired Freelancer') }}
                                    </div>
                                    <flux:button variant="subtle" icon="chat-bubble-left-right"
                                        class="w-full font-bold rounded-xl text-xs text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800">
                                        {{ __('Message') }} {{ $firstName }}
                                    </flux:button>
                                @elseif ($application->status === ApplicationStatus::Pending)
                                    @if ($this->hasAcceptedApplication)
                                        <button disabled type="button"
                                            class="w-full py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 font-bold rounded-xl text-xs flex items-center justify-center gap-1.5 cursor-not-allowed border border-slate-200 dark:border-slate-700">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            {{ __('Position Filled') }}
                                        </button>
                                        <flux:button variant="ghost"
                                            class="text-slate-400 hover:text-red-500 w-full text-xs"
                                            wire:click="reject({{ $application->id }})" icon="x-mark">
                                            {{ __('Decline') }}
                                        </flux:button>
                                    @else
                                        <flux:button variant="primary"
                                            class="bg-primary-600 hover:bg-primary-700 text-white font-bold w-full rounded-xl text-xs"
                                            wire:click="accept({{ $application->id }})" icon="check"
                                            wire:confirm="Are you sure you want to hire this freelancer?">
                                            {{ __('Accept') }}
                                        </flux:button>
                                        <flux:button variant="subtle" icon="chat-bubble-left-right"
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
                        <div class="flex-grow space-y-4 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                            <div class="flex items-center justify-between">
                                <flux:badge size="sm"
                                    class="bg-secondary-50 text-secondary-600 border-secondary-100 font-bold px-3 py-1 uppercase tracking-tighter text-[10px]">
                                    {{ ucfirst($application->status->value) }}
                                </flux:badge>
                                <span
                                    class="text-slate-400 text-xs font-medium">{{ $application->created_at->diffForHumans() }}</span>
                            </div>

                            <div
                                class="bg-primary-50/30 dark:bg-primary-950/20 p-4 sm:p-6 rounded-2xl border border-primary-100/50 dark:border-primary-900/30 relative overflow-hidden">
                                <div class="absolute top-0 right-0 p-4 opacity-10">
                                    <flux:icon.chat-bubble-bottom-center-text class="size-12 text-primary-500" />
                                </div>
                                <h5
                                    class="text-xs font-bold text-primary-700 dark:text-primary-400 uppercase tracking-widest mb-2 sm:mb-3 flex items-center gap-1.5">
                                    {{ __('Cover Letter') }}
                                </h5>
                                <p class="text-slate-600 dark:text-slate-300 text-xs sm:text-sm leading-relaxed italic whitespace-pre-wrap">
                                    "{{ trim($application->cover_letter) }}"</p>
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
</div>
