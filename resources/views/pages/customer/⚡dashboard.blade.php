<?php

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My Dashboard')] class extends Component {
    #[Computed]
    public function stats(): array
    {
        return app(TaskRepositoryInterface::class)->getDashboardStats(auth()->id());
    }

    #[Computed]
    public function activeTasks()
    {
        return app(TaskRepositoryInterface::class)
            ->getForCustomer(auth()->id())
            ->whereIn('status', [TaskStatus::Open, TaskStatus::InProgress])
            ->take(4);
    }

    #[Computed]
    public function recentApplications()
    {
        return app(TaskApplicationRepositoryInterface::class)->getRecentForCustomer(auth()->id(), 5);
    }
}; ?>

<div class="space-y-10">
    {{-- Page Header --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex items-center gap-2 mb-4">
                <span
                    class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                    {{ __('Customer Hub') }}
                </span>
                <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                <span class="text-xs opacity-80 font-medium">{{ __('Dashboard') }}</span>
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                {{ __('Welcome back,') }}
                <span class="text-secondary-500">{{ auth()->user()->name }}.</span>
            </h1>
            <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                {{ __("Here's an overview of your tasks, applications, and activity on TaskBayan.") }}
            </p>
        </div>
        {{-- Design blobs --}}
        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-64 h-64 bg-primary-500/20 rounded-full blur-[80px]">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-48 h-48 bg-secondary-500/20 rounded-full blur-[60px]">
        </div>
    </section>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Active Tasks --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-primary-50 dark:bg-primary-900/30 rounded-xl">
                    <flux:icon.briefcase class="size-5 text-primary-600" />
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Active') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['active_tasks'] }}
            </p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Active Tasks') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-primary-50 dark:bg-primary-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Total Applications --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-amber-50 dark:bg-amber-900/30 rounded-xl">
                    <flux:icon.users class="size-5 text-amber-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Received') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['total_applications'] }}
            </p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Total Applications') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-amber-50 dark:bg-amber-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Completed Tasks --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl">
                    <flux:icon.check-circle class="size-5 text-emerald-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Done') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['completed_tasks'] }}
            </p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Completed Tasks') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-emerald-50 dark:bg-emerald-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Total Spent --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-cyan-50 dark:bg-cyan-900/30 rounded-xl">
                    <flux:icon.banknotes class="size-5 text-cyan-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Spent') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                ₱{{ number_format($this->stats['total_spent']) }}
            </p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Total Spent') }}</p>
            <div class="absolute bottom-0 right-0 w-20 h-20 bg-cyan-50 dark:bg-cyan-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Active Tasks List (3/5) --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-xl font-bold flex items-center gap-2">
                    {{ __('Active Tasks') }}
                    <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] rounded-md font-bold">
                        {{ $this->activeTasks->count() }}
                    </span>
                </flux:heading>
                <a href="{{ route('customer.tasks.index') }}" wire:navigate
                    class="text-xs font-black text-primary-600 uppercase tracking-widest hover:underline">
                    {{ __('View All') }} →
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($this->activeTasks as $task)
                    <flux:card wire:key="dash-task-{{ $task->id }}"
                        class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5 border-slate-200/60 dark:border-slate-800/60">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <flux:badge size="sm"
                                        class="bg-primary-50 text-primary-700 border-primary-100 font-bold uppercase tracking-tighter text-[9px]">
                                        {{ $task->category->name }}
                                    </flux:badge>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                        {{ $task->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <flux:heading level="3"
                                    class="text-base font-bold group-hover:text-primary-600 transition-colors leading-snug">
                                    {{ $task->title }}
                                </flux:heading>
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('customer.tasks.applications', $task->id) }}" wire:navigate
                                        class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 hover:text-primary-600 transition-colors">
                                        <flux:icon.users variant="mini" class="size-3.5" />
                                        {{ $task->applications_count ?? 0 }} {{ __('APPS') }}
                                    </a>
                                    <span class="flex items-center gap-1.5 text-[11px] font-bold text-slate-400">
                                        <flux:icon.eye variant="mini" class="size-3.5" />
                                        {{ $task->views_count ?? 0 }} {{ __('VIEWS') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-black text-slate-900 dark:text-white">
                                    ₱{{ number_format($task->budget_min) }}–{{ number_format($task->budget_max) }}
                                </p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">
                                    {{ __('Budget') }}</p>
                            </div>
                        </div>
                    </flux:card>
                @empty
                    <div
                        class="py-16 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800">
                        <flux:icon.briefcase class="size-10 text-primary-400 mb-4" />
                        <flux:heading level="4" class="text-base font-bold text-slate-700 dark:text-white mb-1">
                            {{ __('No active tasks yet') }}
                        </flux:heading>
                        <flux:button size="sm" variant="primary"
                            class="mt-4 bg-primary-600 text-white rounded-xl px-5 font-bold"
                            :href="route('customer.tasks.create')" wire:navigate>
                            {{ __('Post a Task') }}
                        </flux:button>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Applications (2/5) --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-xl font-bold">{{ __('Recent Applications') }}</flux:heading>
            </div>

            <div
                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($this->recentApplications as $app)
                    <div wire:key="dash-app-{{ $app->id }}"
                        class="p-4 flex items-start gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">

                        {{-- Freelancer Avatar --}}
                        <div
                            class="size-9 rounded-full bg-primary-100 dark:bg-primary-900/40 flex items-center justify-center flex-shrink-0 font-black text-primary-700 text-sm">
                            {{ strtoupper(substr($app->freelancer->name, 0, 1)) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <p
                                class="text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-primary-600 transition-colors">
                                {{ $app->freelancer->name }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-medium truncate">
                                {{ $app->task->title }}
                            </p>
                            <div class="flex items-center gap-2 mt-1.5">
                                <span class="text-[10px] font-black text-emerald-600">
                                    ₱{{ number_format($app->proposed_amount) }}
                                </span>
                                <flux:badge size="sm" @class([
                                    'font-black uppercase tracking-widest text-[8px] px-2 py-0.5',
                                    'bg-amber-100 text-amber-700' =>
                                        $app->status === ApplicationStatus::Pending,
                                    'bg-emerald-100 text-emerald-700' =>
                                        $app->status === ApplicationStatus::Accepted,
                                    'bg-red-100 text-red-700' => $app->status === ApplicationStatus::Rejected,
                                    'bg-slate-100 text-slate-500' =>
                                        $app->status === ApplicationStatus::Withdrawn,
                                ])>
                                    {{ ucfirst($app->status->value) }}
                                </flux:badge>
                            </div>
                        </div>

                        <a href="{{ route('customer.tasks.applications', $app->task_id) }}" wire:navigate
                            class="text-primary-400 hover:text-primary-600 transition-colors flex-shrink-0 mt-1">
                            <flux:icon.arrow-right variant="mini" class="size-4" />
                        </a>
                    </div>
                @empty
                    <div class="py-16 flex flex-col items-center justify-center text-center px-6">
                        <flux:icon.inbox class="size-10 text-slate-300 mb-4" />
                        <p class="text-sm font-bold text-slate-500">{{ __('No applications yet') }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            {{ __('Applications will appear here once freelancers start applying.') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
