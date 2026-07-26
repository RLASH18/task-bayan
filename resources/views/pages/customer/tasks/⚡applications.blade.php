<?php

use App\Enums\ApplicationStatus;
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

    public function accept(int $id)
    {
        app(TaskApplicationRepositoryInterface::class)->update($id, ['status' => ApplicationStatus::Accepted->value]);

        Flux::toast(variant: 'success', text: __('Application accepted successfully!'));
    }

    public function reject(int $id)
    {
        app(TaskApplicationRepositoryInterface::class)->update($id, ['status' => ApplicationStatus::Rejected->value]);

        Flux::toast(variant: 'warning', text: __('Application rejected.'));
    }
}; ?>

<div class="space-y-10">
    {{-- Header Section --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex items-center gap-2 mb-4">
                <flux:button variant="ghost" icon="chevron-left" class="text-white/80 hover:text-white" :href="route('customer.tasks.index')" wire:navigate />
                <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest text-white">
                    {{ __('Applicants') }}
                </span>
            </div>
            <h1 class="text-2xl md:text-4xl font-extrabold leading-tight">
                {{ __('Reviewing for:') }} <span class="text-secondary-500">{{ $this->task->title }}</span>
            </h1>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-500/20 rounded-full blur-[80px]"></div>
    </section>

    {{-- Applications List --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
            <flux:heading level="2" class="text-xl font-bold flex items-center gap-2 text-slate-900">
                {{ __('Applicants List') }}
                <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold uppercase">
                    {{ $this->applications->count() }} {{ __('Total') }}
                </span>
            </flux:heading>
        </div>

        <div class="grid grid-cols-1 gap-6">
            @forelse ($this->applications as $application)
                <flux:card wire:key="app-{{ $application->id }}" class="group relative bg-white border-slate-200/60 hover:shadow-lg transition-all duration-300">
                    <div class="flex flex-col md:flex-row gap-8">
                        {{-- Freelancer Profile Side --}}
                        <div class="flex-shrink-0 md:w-64 space-y-4">
                            <div class="flex items-center gap-4">
                                <flux:avatar initials="{{ $application->freelancer->initials() }}" class="size-16 bg-primary-100 text-primary-700 border-2 border-primary-50" />
                                <div>
                                    <h4 class="font-bold text-slate-900">{{ $application->freelancer->name }}</h4>
                                    <p class="text-xs text-slate-500 uppercase tracking-wide font-medium">{{ __('Expert Freelancer') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Bid') }}</p>
                                    <p class="text-sm font-black text-primary-600">₱{{ number_format($application->proposed_amount) }}</p>
                                </div>
                                <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                    <p class="text-[10px] uppercase font-bold text-slate-400">{{ __('Days') }}</p>
                                    <p class="text-sm font-black text-slate-900">{{ $application->proposed_duration_days }}</p>
                                </div>
                            </div>

                            @if ($application->status === ApplicationStatus::Pending)
                                <div class="flex flex-col gap-2">
                                    <flux:button variant="primary" class="bg-primary-600 hover:bg-primary-700 text-white font-bold w-full rounded-xl" wire:click="accept({{ $application->id }})" icon="check" wire:confirm="Are you sure you want to hire this freelancer?">
                                        {{ __('Accept') }}
                                    </flux:button>
                                    <flux:button variant="ghost" class="text-slate-400 hover:text-red-500 w-full" wire:click="reject({{ $application->id }})" icon="x-mark">
                                        {{ __('Decline') }}
                                    </flux:button>
                                </div>
                            @endif
                        </div>

                        {{-- Proposal Content --}}
                        <div class="flex-grow space-y-4">
                            <div class="flex items-center justify-between">
                                <flux:badge size="sm" class="bg-secondary-50 text-secondary-600 border-secondary-100 font-bold px-3 py-1 uppercase tracking-tighter text-[10px]">
                                    {{ ucfirst($application->status->value) }}
                                </flux:badge>
                                <span class="text-slate-400 text-xs font-medium">{{ $application->created_at->diffForHumans() }}</span>
                            </div>

                            <div class="bg-primary-50/30 p-6 rounded-2xl border border-primary-100/50 relative overflow-hidden">
                                <div class="absolute top-0 right-0 p-4 opacity-10">
                                    <flux:icon.chat-bubble-bottom-center-text class="size-12 text-primary-500" />
                                </div>
                                <h5 class="text-xs font-bold text-primary-700 uppercase tracking-widest mb-3 flex items-center gap-1.5">
                                    {{ __('Cover Letter') }}
                                </h5>
                                <p class="text-slate-600 leading-relaxed italic whitespace-pre-wrap">"{{ trim($application->cover_letter) }}"</p>
                            </div>
                        </div>
                    </div>
                </flux:card>
            @empty
                {{-- Empty State --}}
                <div class="py-24 flex flex-col items-center justify-center bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                    <div class="p-4 bg-white rounded-full shadow-lg mb-6">
                        <flux:icon.user-plus class="size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-xl font-bold text-slate-900 mb-2">
                        {{ __('No applications yet') }}
                    </flux:heading>
                    <flux:subheading class="text-center max-w-xs uppercase font-bold tracking-widest text-[10px] text-slate-400">
                        {{ __('Great talent takes a moment to process. Check back soon!') }}
                    </flux:subheading>
                </div>
            @endforelse
        </div>
    </div>
</div>
