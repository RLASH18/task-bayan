<?php

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My Tasks')] class extends Component {
    #[Computed]
    public function tasks()
    {
        return app(TaskRepositoryInterface::class)->getForCustomer(auth()->id());
    }
}; ?>

<div class="space-y-10">
    {{-- Task List Header --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Customer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Task Management') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Your Tasks,') }} <span class="text-secondary-500">{{ __('Simplified.') }}</span>
                    </h1>
                    <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Overview of your current projects. Monitor status, review applications, and keep your workflow moving.') }}
                    </p>
                </div>
                <div class="flex-shrink-0 flex gap-4">
                    <flux:button variant="primary"
                        class="bg-secondary-500 hover:bg-secondary-600 border-none shadow-lg shadow-secondary-500/20 text-white px-8 py-4 rounded-2xl font-bold transition-all hover:scale-105"
                        :href="route('customer.tasks.create')" wire:navigate icon="plus">
                        {{ __('Post New Task') }}
                    </flux:button>
                </div>
            </div>
        </div>
        {{-- Design patterns --}}
        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-64 h-64 bg-primary-500/20 rounded-full blur-[80px]">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-48 h-48 bg-secondary-500/20 rounded-full blur-[60px]">
        </div>
    </section>

    {{-- Active Tasks --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
            <flux:heading level="2" class="text-xl font-bold flex items-center gap-2">
                {{ __('Active Tasks') }}
                <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold">
                    {{ $this->tasks->count() }}
                </span>
            </flux:heading>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($this->tasks as $task)
                <flux:card wire:key="task-{{ $task->id }}"
                    class="group relative overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1 border-slate-200/60 dark:border-slate-800/60">
                    <div class="flex flex-col h-full space-y-4">
                        <div class="flex justify-between items-start">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <flux:badge size="sm"
                                        class="bg-primary-50 text-primary-700 border-primary-100 font-bold uppercase tracking-tighter text-[10px]">
                                        {{ $task->category->name }}
                                    </flux:badge>

                                    {{-- AI Moderation Status Badge --}}
                                    @if ($task->status === TaskStatus::Pending || $task->ai_moderation_status === AiModerationStatus::Pending)
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 font-bold text-[10px] rounded-md uppercase tracking-wider flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            {{ __('AI Moderation') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::Rejected || $task->ai_moderation_status === AiModerationStatus::Rejected)
                                        <span class="px-2 py-0.5 bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300 font-bold text-[10px] rounded-md uppercase tracking-wider" title="{{ $task->rejection_reason }}">
                                            {{ __('Rejected') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::Open)
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-bold text-[10px] rounded-md uppercase tracking-wider">
                                            {{ __('Open') }}
                                        </span>
                                    @elseif ($task->status === TaskStatus::InProgress)
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 font-bold text-[10px] rounded-md uppercase tracking-wider">
                                            {{ __('In Progress') }}
                                        </span>
                                    @endif
                                </div>

                                <flux:heading level="3"
                                    class="text-lg font-bold group-hover:text-primary-600 transition-colors">
                                    {{ $task->title }}
                                </flux:heading>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-black text-slate-900 dark:text-white">
                                    ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}
                                </p>
                                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mt-1">
                                    {{ __('Est. Budget') }}</p>
                            </div>
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed h-10">
                            {{ $task->description }}
                        </p>

                        @if ($task->status === TaskStatus::Rejected && $task->rejection_reason)
                            <div class="p-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800/40 rounded-xl text-xs text-red-700 dark:text-red-300">
                                <strong>{{ __('Rejection Reason:') }}</strong> {{ $task->rejection_reason }}
                            </div>
                        @endif

                        <div
                            class="pt-4 mt-auto border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <flux:tooltip content="{{ __('See applications for this task') }}">
                                    <a href="{{ route('customer.tasks.applications', $task->id) }}" wire:navigate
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

                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-tighter">
                                {{ $task->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </flux:card>
            @empty
                <div
                    class="col-span-full py-24 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800">
                    <div class="p-4 bg-white dark:bg-slate-800 rounded-full shadow-lg mb-6">
                        <flux:icon.briefcase class="size-10 text-primary-500" />
                    </div>
                    <flux:heading level="4" class="text-xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ __('Ready to start something new?') }}
                    </flux:heading>
                    <flux:subheading class="text-center max-w-xs mb-8">
                        {{ __('You haven\'t posted any tasks yet. Create your first task to find great talent.') }}
                    </flux:subheading>
                    <flux:button variant="primary"
                        class="bg-primary-600 hover:bg-primary-700 text-white rounded-xl px-6 py-3 font-bold"
                        :href="route('customer.tasks.create')" wire:navigate>
                        {{ __('Get Started') }}
                    </flux:button>
                </div>
            @endforelse
        </div>
    </div>
</div>
