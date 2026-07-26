<?php

use App\Enums\ApplicationStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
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
}; ?>

<div class="space-y-10">
    {{-- Page Header --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex items-center gap-2 mb-4">
                <span
                    class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                    {{ __('Freelancer Hub') }}
                </span>
                <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                <span class="text-xs opacity-80 font-medium">{{ __('Dashboard') }}</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Welcome back,') }} <span class="text-secondary-500">{{ auth()->user()->name }}.</span>
                    </h1>
                    <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __("Here's your performance overview, active jobs, and tailored task recommendations.") }}
                    </p>
                </div>
                <div class="hidden md:block text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-primary-200 mb-1">
                        {{ __('Profile Completion') }}</p>
                    <div class="flex items-center gap-3">
                        <div class="w-32 h-2.5 bg-primary-900/50 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-400 rounded-full"
                                style="width: {{ $this->stats['profile_completion'] }}%"></div>
                        </div>
                        <span class="text-lg font-bold text-white">{{ $this->stats['profile_completion'] }}%</span>
                    </div>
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

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Active Applications --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-amber-50 dark:bg-amber-900/30 rounded-xl">
                    <flux:icon.document-text class="size-5 text-amber-600" />
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Pending') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['active_applications'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Active Bids') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-amber-50 dark:bg-amber-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Ongoing Tasks --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-primary-50 dark:bg-primary-900/30 rounded-xl">
                    <flux:icon.briefcase class="size-5 text-primary-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Working') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['ongoing_tasks'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Ongoing Jobs') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-primary-50 dark:bg-primary-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Total Earnings --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-cyan-50 dark:bg-cyan-900/30 rounded-xl">
                    <flux:icon.banknotes class="size-5 text-cyan-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Income') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                ₱{{ number_format($this->stats['total_earnings']) }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Total Earnings') }}</p>
            <div class="absolute bottom-0 right-0 w-20 h-20 bg-cyan-50 dark:bg-cyan-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

        {{-- Success Rate --}}
        <div
            class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="p-2.5 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl">
                    <flux:icon.chart-bar class="size-5 text-emerald-600" />
                </div>
                <span
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Win Rate') }}</span>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white tabular-nums">
                {{ $this->stats['success_rate'] }}%</p>
            <p class="text-xs font-bold text-slate-500 mt-1">{{ __('Bid Success Rate') }}</p>
            <div
                class="absolute bottom-0 right-0 w-20 h-20 bg-emerald-50 dark:bg-emerald-900/10 rounded-tl-full opacity-60">
            </div>
        </div>

    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Available Soon Placeholder (3/5) --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-xl font-bold flex items-center gap-2">
                    <flux:icon.sparkles class="size-5 text-amber-500" />
                    {{ __('Recommended For You') }}
                </flux:heading>
            </div>

            <div
                class="py-16 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 h-[300px]">
                <div class="p-4 bg-white dark:bg-slate-800 rounded-full shadow-sm mb-4">
                    <flux:icon.clock class="size-8 text-primary-400" />
                </div>
                <flux:heading level="4" class="text-base font-bold text-slate-700 dark:text-white mb-1">
                    {{ __('Available Soon') }}
                </flux:heading>
                <p class="text-[11px] text-slate-500 max-w-[200px] text-center">
                    {{ __('We are fine-tuning our algorithm to bring you the best task recommendations.') }}
                </p>
            </div>
        </div>

        {{-- Recent Applications (2/5) --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between px-1">
                <flux:heading level="2" class="text-xl font-bold">{{ __('Recent Applications') }}</flux:heading>
                <a href="{{ route('freelancer.applications.index') }}" wire:navigate
                    class="text-xs font-black text-primary-600 uppercase tracking-widest hover:underline">
                    {{ __('View All') }} →
                </a>
            </div>

            <div
                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($this->recentApplications as $app)
                    <div wire:key="dash-app-{{ $app->id }}"
                        class="p-4 flex items-start gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                        <div class="flex-1 min-w-0">
                            <p
                                class="text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-primary-600 transition-colors">
                                {{ $app->task->title }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-medium truncate flex items-center gap-1 mt-0.5">
                                {{ __('Client:') }} {{ $app->task->customer->name }}
                            </p>
                            <div class="flex items-center gap-2 mt-2">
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
                    <div class="py-16 flex flex-col items-center justify-center text-center px-6">
                        <flux:icon.paper-airplane class="size-10 text-slate-300 mb-4" />
                        <p class="text-sm font-bold text-slate-500">{{ __('No applications sent') }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            {{ __('Your recent proposals and bids will appear here.') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
