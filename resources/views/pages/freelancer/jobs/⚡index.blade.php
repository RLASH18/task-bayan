<?php

use App\Services\Freelancer\TaskService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('My Jobs')] class extends Component {
    use WithPagination;

    #[Computed]
    public function jobs()
    {
        return app(TaskService::class)->getOngoingJobs(auth()->id());
    }

    public function markComplete(int $taskId)
    {
        Flux::toast(variant: 'success', text: __('Completion request sent to customer.'));
    }

    public function requestExtension(int $taskId)
    {
        Flux::toast(variant: 'info', text: __('Extension request sent.'));
    }
}; ?>

<div class="space-y-10">
    {{-- Header Section --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Workspace') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Your Active') }} <span class="text-secondary-500">{{ __('Jobs.') }}</span>
                    </h1>
                    <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Manage your ongoing projects, submit deliverables, and communicate with your clients directly.') }}
                    </p>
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

    {{-- Active Jobs --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
            <flux:heading level="2" class="text-xl font-bold flex items-center gap-2">
                {{ __('Ongoing Work') }}
                <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold">
                    {{ $this->jobs->total() }}
                </span>
            </flux:heading>
        </div>

        <div class="grid grid-cols-1 gap-6">
            @forelse ($this->jobs as $job)
                <flux:card
                    class="group relative overflow-hidden transition-all duration-300 hover:shadow-xl border-slate-200/60 dark:border-slate-800/60 p-6 md:p-8 space-y-6">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <div class="space-y-2">
                            <flux:badge size="sm"
                                class="bg-primary-50 text-primary-700 border-primary-100 font-bold uppercase tracking-tighter text-[10px]">
                                {{ $job->task->category->name ?? __('Task') }}
                            </flux:badge>
                            <flux:heading level="3"
                                class="text-2xl font-bold group-hover:text-primary-600 transition-colors">
                                {{ $job->task->title }}
                            </flux:heading>
                            <p class="text-sm font-medium text-slate-500 flex items-center gap-2">
                                <flux:icon.user variant="mini" class="size-4" />
                                {{ __('Client: ') }} <span
                                    class="font-bold text-slate-700">{{ $job->task->customer->name }}</span>
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <flux:badge size="sm"
                                class="bg-emerald-100 text-emerald-700 border-emerald-200 font-black uppercase tracking-widest text-[10px] px-3 py-1.5">
                                <flux:icon.bolt variant="mini" class="size-3 mr-1" />
                                {{ __('In Progress') }}
                            </flux:badge>
                        </div>
                    </div>

                    {{-- Key Details --}}
                    <div
                        class="grid grid-cols-2 md:grid-cols-4 gap-4 p-5 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                        <div>
                            <p class="text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-1">
                                {{ __('Agreed Price') }}</p>
                            <p class="text-lg font-black text-slate-900 dark:text-white">
                                ₱{{ number_format($job->proposed_amount) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-1">
                                {{ __('Duration') }}</p>
                            <p class="text-lg font-black text-slate-900 dark:text-white">
                                {{ $job->proposed_duration_days }} <span
                                    class="text-sm font-medium text-slate-500">{{ __('days') }}</span></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-1">
                                {{ __('Deadline') }}</p>
                            <p class="text-lg font-black text-primary-600 dark:text-primary-400">
                                {{ $job->task->deadline ? \Carbon\Carbon::parse($job->task->deadline)->format('M d, Y') : __('Not set') }}
                            </p>
                        </div>
                    </div>

                    {{-- Deliverables Placeholder --}}
                    <div class="pt-2">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-900 dark:text-white mb-3">
                            {{ __('Deliverables') }}</h4>
                        <div
                            class="p-6 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col items-center justify-center bg-white dark:bg-slate-900/50 hover:bg-slate-50 transition-colors cursor-pointer group/upload">
                            <div
                                class="p-3 bg-primary-50 text-primary-500 rounded-full mb-3 group-hover/upload:scale-110 transition-transform">
                                <flux:icon.arrow-up-tray class="size-6" />
                            </div>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                {{ __('Upload files to submit your work') }}</p>
                            <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mt-1">
                                {{ __('Max size 20MB') }}</p>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div
                        class="flex items-center gap-3 justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                        <flux:button variant="ghost" class="text-slate-500 hover:text-slate-800"
                            wire:click="requestExtension({{ $job->task->id }})">
                            {{ __('Request Extension') }}
                        </flux:button>
                        <flux:button variant="primary"
                            class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-6 rounded-xl shadow-lg shadow-primary-600/20"
                            wire:click="markComplete({{ $job->task->id }})" icon="check-circle">
                            {{ __('Mark as Complete') }}
                        </flux:button>
                    </div>
                </flux:card>
            @empty
                <div
                    class="col-span-full py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800">
                    <div class="p-4 bg-white dark:bg-slate-800 rounded-full shadow-lg mb-6">
                        <flux:icon.briefcase class="size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ __('No active jobs right now') }}
                    </flux:heading>
                    <flux:subheading class="text-center max-w-xs mb-8">
                        {{ __('Browse available tasks and submit proposals to get started with your next project.') }}
                    </flux:subheading>
                    <flux:button variant="primary"
                        class="bg-primary-600 hover:bg-primary-700 text-white rounded-xl px-6 py-3 font-bold"
                        :href="route('freelancer.tasks.index')" wire:navigate>
                        {{ __('Browse Tasks') }}
                    </flux:button>
                </div>
            @endforelse
            {{ $this->jobs->links() }}
        </div>
    </div>
</div>
