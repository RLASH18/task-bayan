<?php

use App\Enums\ApplicationStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My Dashboard')] class extends Component {
    #[Computed]
    public function stats(): array
    {
        return app(TaskApplicationRepositoryInterface::class)->getDashboardStats(auth()->id());
    }

    #[Computed]
    public function recentApplications()
    {
        return app(TaskApplicationRepositoryInterface::class)->getRecentForFreelancer(auth()->id(), 5);
    }

    #[Computed]
    public function recommendedTasks()
    {
        return app(TaskRepositoryInterface::class)->getRecommendedForFreelancer(auth()->id(), 4);
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden">
    {{-- Page Header --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <span
                    class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">
                    {{ __('Freelancer Hub') }}
                </span>
                <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                <span class="text-xs opacity-80 font-medium">{{ __('Dashboard') }}</span>
            </div>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Welcome back,') }} <span class="text-secondary-500">{{ auth()->user()->name }}.</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __("Here's your performance overview, active jobs, and tailored task recommendations.") }}
                    </p>
                </div>
                <div class="mt-2 md:mt-0 text-left md:text-right pt-3 md:pt-0 border-t md:border-t-0 border-white/10">
                    <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-primary-200 mb-1">
                        {{ __('Profile Completion') }}</p>
                    <div class="flex items-center gap-3">
                        <div class="w-28 sm:w-32 h-2 sm:h-2.5 bg-primary-900/50 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-400 rounded-full transition-all duration-500"
                                style="width: {{ $this->stats['profile_completion'] }}%"></div>
                        </div>
                        <span class="text-base sm:text-lg font-bold text-white">{{ $this->stats['profile_completion'] }}%</span>
                    </div>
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

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

        {{-- Active Applications --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="relative z-10">
                <div class="flex items-start justify-between mb-2 sm:mb-3">
                    <div class="p-2 sm:p-2.5 bg-amber-50 dark:bg-amber-900/30 rounded-lg sm:rounded-xl">
                        <flux:icon.document-text class="size-4 sm:size-5 text-amber-600" />
                    </div>
                    <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Pending') }}</span>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tabular-nums truncate">
                    {{ $this->stats['active_applications'] }}</p>
                <p class="text-[10px] sm:text-xs font-bold text-slate-500 mt-0.5 truncate">{{ __('Active Bids') }}</p>
            </div>
            <div
                class="absolute bottom-0 right-0 w-12 h-12 sm:w-16 sm:h-16 bg-amber-100/50 dark:bg-amber-900/20 rounded-tl-full opacity-40 pointer-events-none z-0">
            </div>
        </div>

        {{-- Ongoing Tasks --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="relative z-10">
                <div class="flex items-start justify-between mb-2 sm:mb-3">
                    <div class="p-2 sm:p-2.5 bg-primary-50 dark:bg-primary-900/30 rounded-lg sm:rounded-xl">
                        <flux:icon.briefcase class="size-4 sm:size-5 text-primary-600" />
                    </div>
                    <span
                        class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Working') }}</span>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tabular-nums truncate">
                    {{ $this->stats['ongoing_tasks'] }}</p>
                <p class="text-[10px] sm:text-xs font-bold text-slate-500 mt-0.5 truncate">{{ __('Ongoing Jobs') }}</p>
            </div>
            <div
                class="absolute bottom-0 right-0 w-12 h-12 sm:w-16 sm:h-16 bg-primary-100/50 dark:bg-primary-900/20 rounded-tl-full opacity-40 pointer-events-none z-0">
            </div>
        </div>

        {{-- Total Earnings --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="relative z-10">
                <div class="flex items-start justify-between mb-2 sm:mb-3">
                    <div class="p-2 sm:p-2.5 bg-cyan-50 dark:bg-cyan-900/30 rounded-lg sm:rounded-xl">
                        <flux:icon.banknotes class="size-4 sm:size-5 text-cyan-600" />
                    </div>
                    <span
                        class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Income') }}</span>
                </div>
                <p class="text-lg sm:text-3xl font-black text-slate-900 dark:text-white tabular-nums truncate">
                    ₱{{ number_format($this->stats['total_earnings']) }}</p>
                <p class="text-[10px] sm:text-xs font-bold text-slate-500 mt-0.5 truncate">{{ __('Total Earnings') }}</p>
            </div>
            <div class="absolute bottom-0 right-0 w-12 h-12 sm:w-16 sm:h-16 bg-cyan-100/50 dark:bg-cyan-900/20 rounded-tl-full opacity-40 pointer-events-none z-0">
            </div>
        </div>

        {{-- Success Rate --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="relative z-10">
                <div class="flex items-start justify-between mb-2 sm:mb-3">
                    <div class="p-2 sm:p-2.5 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg sm:rounded-xl">
                        <flux:icon.chart-bar class="size-4 sm:size-5 text-emerald-600" />
                    </div>
                    <span
                        class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Win Rate') }}</span>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tabular-nums truncate">
                    {{ $this->stats['success_rate'] }}%</p>
                <p class="text-[10px] sm:text-xs font-bold text-slate-500 mt-0.5 truncate">{{ __('Bid Success Rate') }}</p>
            </div>
            <div
                class="absolute bottom-0 right-0 w-12 h-12 sm:w-16 sm:h-16 bg-emerald-100/50 dark:bg-emerald-900/20 rounded-tl-full opacity-40 pointer-events-none z-0">
            </div>
        </div>

    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Recommended Tasks (3/5) --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-lg sm:text-xl font-bold flex items-center gap-2">
                    <flux:icon.sparkles class="size-4 sm:size-5 text-amber-500 animate-pulse" />
                    {{ __('Recommended For You') }}
                </flux:heading>
                <a href="{{ route('freelancer.tasks.index') }}" wire:navigate
                    class="text-xs font-black text-primary-600 uppercase tracking-widest hover:underline">
                    {{ __('Explore All') }} →
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($this->recommendedTasks as $task)
                    <flux:card wire:key="rec-task-{{ $task->id }}"
                        class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg border-slate-200/60 dark:border-slate-800/60 p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="flex-1 space-y-2 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <flux:badge size="sm"
                                        class="bg-emerald-50 text-emerald-700 border-emerald-100 font-bold uppercase tracking-tighter text-[9px]">
                                        {{ $task->category->name }}
                                    </flux:badge>
                                    <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40 px-2 py-0.5 rounded-md uppercase tracking-wider">
                                        ✨ {{ __('Smart Match') }}
                                    </span>
                                </div>
                                <a href="{{ route('freelancer.tasks.index', ['selectedTaskId' => $task->id]) }}" wire:navigate>
                                    <flux:heading level="3"
                                        class="text-base sm:text-lg font-bold group-hover:text-primary-600 transition-colors leading-snug break-words">
                                        {{ $task->title }}
                                    </flux:heading>
                                </a>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                    {{ $task->description }}
                                </p>
                            </div>
                            <div class="sm:text-right flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 dark:border-slate-800">
                                <p class="text-sm font-black text-emerald-600 dark:text-emerald-400">
                                    ₱{{ number_format($task->budget_min) }}–₱{{ number_format($task->budget_max) }}
                                </p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">
                                    {{ __('Budget') }}</p>
                            </div>
                        </div>
                    </flux:card>
                @empty
                    <div
                        class="py-12 sm:py-16 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 min-h-[240px] px-4 text-center">
                        <div class="p-3 sm:p-4 bg-white dark:bg-slate-800 rounded-full shadow-sm mb-3 sm:mb-4">
                            <flux:icon.briefcase class="size-6 sm:size-8 text-primary-400" />
                        </div>
                        <flux:heading level="4" class="text-sm sm:text-base font-bold text-slate-700 dark:text-white mb-1">
                            {{ __('No recommendations yet') }}
                        </flux:heading>
                        <p class="text-[11px] text-slate-500 max-w-[220px] text-center">
                            {{ __('Start browsing and interacting with tasks to personalize your smart feed!') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Applications (2/5) --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-lg sm:text-xl font-bold">{{ __('Recent Applications') }}</flux:heading>
                <a href="{{ route('freelancer.applications.index') }}" wire:navigate
                    class="text-xs font-black text-primary-600 uppercase tracking-widest hover:underline">
                    {{ __('View All') }} →
                </a>
            </div>

            <div
                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($this->recentApplications as $app)
                    <div wire:key="dash-app-{{ $app->id }}"
                        class="p-3.5 sm:p-4 flex items-start gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                        <div class="flex-1 min-w-0">
                            <p
                                class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-primary-600 transition-colors">
                                {{ $app->task->title }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-medium truncate flex items-center gap-1 mt-0.5">
                                {{ __('Client:') }} {{ $app->task->client->name }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                <span class="text-[10px] font-black text-slate-700 dark:text-slate-300">
                                    ₱{{ number_format($app->proposed_amount) }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400">•</span>
                                <span
                                    class="text-[10px] font-bold text-slate-400">{{ $app->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <flux:badge size="sm" @class([
                                'font-black uppercase tracking-widest text-[8px] px-2 py-0.5',
                                'bg-amber-100 text-amber-700' =>
                                    $app->status === ApplicationStatus::Pending,
                                'bg-emerald-100 text-emerald-700' =>
                                    $app->status === ApplicationStatus::Accepted,
                                'bg-cyan-100 text-cyan-700' =>
                                    $app->status === ApplicationStatus::Completed,
                                'bg-red-100 text-red-700' => $app->status === ApplicationStatus::Rejected,
                                'bg-slate-100 text-slate-500' =>
                                    $app->status === ApplicationStatus::Withdrawn,
                            ])>
                                {{ ucfirst($app->status->value) }}
                            </flux:badge>
                        </div>
                    </div>
                @empty
                    <div class="py-12 sm:py-16 flex flex-col items-center justify-center text-center px-4">
                        <flux:icon.paper-airplane class="size-8 sm:size-10 text-slate-300 mb-3" />
                        <p class="text-xs sm:text-sm font-bold text-slate-500">{{ __('No applications sent') }}</p>
                        <p class="text-[11px] text-slate-400 mt-1 max-w-xs">
                            {{ __('Your recent proposals and bids will appear here.') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
