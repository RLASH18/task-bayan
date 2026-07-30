<?php

use App\Enums\ApplicationStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('My Applications')] class extends Component {
    use WithPagination;

    #[Url(except: 'all')]
    public string $tab = 'all';

    public function setTab(string $status): void
    {
        $this->tab = $status;
        $this->resetPage();
    }

    public ?int $withdrawingId = null;
    public bool $showWithdrawModal = false;

    public function confirmWithdraw(int $id): void
    {
        $this->withdrawingId = $id;
        $this->showWithdrawModal = true;
    }

    public function executeWithdraw(TaskApplicationRepositoryInterface $taskAppRepo)
    {
        if (! $this->withdrawingId) {
            return;
        }

        $taskAppRepo->withdraw($this->withdrawingId, auth()->id());

        Flux::toast(variant: 'warning', text: __('Application withdrawn successfully'));

        $this->showWithdrawModal = false;
        $this->withdrawingId = null;
        $this->resetPage();
    }

    #[Computed]
    public function allApplications()
    {
        return app(TaskApplicationRepositoryInterface::class)->getAllForFreelancer(auth()->id());
    }

    #[Computed]
    public function applications()
    {
        return app(TaskApplicationRepositoryInterface::class)->getForFreelancer(
            auth()->id(),
            $this->tab == 'all' ? null : $this->tab
        );
    }

    #[Computed]
    public function pendingCount(): int
    {
        return $this->allApplications->where('status', ApplicationStatus::Pending)->count();
    }

    #[Computed]
    public function acceptedCount(): int
    {
        return $this->allApplications->where('status', ApplicationStatus::Accepted)->count();
    }

    #[Computed]
    public function rejectedCount(): int
    {
        return $this->allApplications->where('status', ApplicationStatus::Rejected)->count();
    }

    #[Computed]
    public function withdrawnCount(): int
    {
        return $this->allApplications->where('status', ApplicationStatus::Withdrawn)->count();
    }
}; ?>

<div class="space-y-6 sm:space-y-10 overflow-hidden min-h-screen">
    {{-- Hero Hub Header --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 sm:gap-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span
                            class="px-2.5 py-0.5 sm:px-3 sm:py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Proposal Management') }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Track Your') }} <span class="text-secondary-500">{{ __('Proposals.') }}</span>
                    </h1>
                    <p class="mt-2 sm:mt-4 text-primary-50/80 text-xs sm:text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Monitor your active bids, review accepted offers, and manage pending applications easily.') }}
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
            wire:click="setTab('all')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $this->tab === 'all',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $this->tab !== 'all',
            ])>
            <span>{{ __('All Proposals') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $this->tab === 'all',
                'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200' => $this->tab !== 'all',
            ])>
                {{ $this->allApplications->count() }}
            </span>
        </button>

        <button type="button"
            wire:click="setTab('pending')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $this->tab === 'pending',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $this->tab !== 'pending',
            ])>
            <flux:icon.clock variant="mini" class="size-3.5" />
            <span>{{ __('Pending') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $this->tab === 'pending',
                'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300' => $this->tab !== 'pending',
            ])>
                {{ $this->pendingCount }}
            </span>
        </button>

        <button type="button"
            wire:click="setTab('accepted')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $this->tab === 'accepted',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $this->tab !== 'accepted',
            ])>
            ✓ <span>{{ __('Accepted') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $this->tab === 'accepted',
                'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300' => $this->tab !== 'accepted',
            ])>
                {{ $this->acceptedCount }}
            </span>
        </button>

        <button type="button"
            wire:click="setTab('rejected')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $this->tab === 'rejected',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $this->tab !== 'rejected',
            ])>
            <flux:icon.x-mark variant="mini" class="size-3.5" />
            <span>{{ __('Rejected') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $this->tab === 'rejected',
                'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300' => $this->tab !== 'rejected',
            ])>
                {{ $this->rejectedCount }}
            </span>
        </button>

        <button type="button"
            wire:click="setTab('withdrawn')"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $this->tab === 'withdrawn',
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => $this->tab !== 'withdrawn',
            ])>
            <span>{{ __('Withdrawn') }}</span>
            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $this->tab === 'withdrawn',
                'bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200' => $this->tab !== 'withdrawn',
            ])>
                {{ $this->withdrawnCount }}
            </span>
        </button>
    </div>

    {{-- Mobile Card List (visible < md) --}}
    <div class="block md:hidden space-y-3">
        @forelse ($this->applications as $app)
            <div wire:key="app-mob-{{ $app->id }}"
                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0 flex-1">
                        <flux:badge size="sm" class="bg-primary-50 text-primary-700 font-bold uppercase tracking-tighter text-[9px]">
                            {{ $app->task->category->name }}
                        </flux:badge>
                        <h3 class="font-bold text-slate-900 dark:text-white text-sm leading-snug break-words">
                            {{ $app->task->title }}
                        </h3>
                    </div>
                    <flux:badge size="sm" @class([
                        'font-black uppercase tracking-widest text-[8px] px-2 py-0.5 shrink-0',
                        'bg-amber-100 text-amber-700' => $app->status === ApplicationStatus::Pending,
                        'bg-emerald-100 text-emerald-700' => $app->status === ApplicationStatus::Accepted,
                        'bg-red-100 text-red-700' => $app->status === ApplicationStatus::Rejected,
                        'bg-slate-100 text-slate-500' => $app->status === ApplicationStatus::Withdrawn,
                    ])>
                        {{ ucfirst($app->status->value) }}
                    </flux:badge>
                </div>

                <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <span class="font-black text-emerald-600 text-sm">₱{{ number_format($app->proposed_amount) }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">({{ $app->proposed_duration_days }} {{ __('Days') }})</span>
                    </div>

                    @if ($app->status === ApplicationStatus::Pending)
                        <flux:button variant="subtle" size="sm" wire:click="confirmWithdraw({{ $app->id }})" icon="x-mark" class="text-xs text-red-600 font-bold">
                            {{ __('Withdraw') }}
                        </flux:button>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-12 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-center px-4">
                <flux:icon.magnifying-glass class="size-8 text-primary-500 mb-2" />
                <flux:heading level="4" class="text-sm font-bold text-slate-900 dark:text-white mb-1">
                    {{ __('No proposals found') }}
                </flux:heading>
                <p class="text-[10px] font-bold tracking-widest uppercase text-slate-400">
                    {{ __('You do not have any applications in this category.') }}
                </p>
            </div>
        @endforelse
    </div>

    {{-- Desktop Table View (visible >= md) --}}
    <div class="hidden md:block bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-4 px-6 text-xs font-black text-slate-500 uppercase tracking-widest whitespace-nowrap">{{ __('Project Details') }}</th>
                        <th class="py-4 px-6 text-xs font-black text-slate-500 uppercase tracking-widest whitespace-nowrap">{{ __('My Bid') }}</th>
                        <th class="py-4 px-6 text-xs font-black text-slate-500 uppercase tracking-widest whitespace-nowrap">{{ __('Status') }}</th>
                        <th class="py-4 px-6 text-xs font-black text-slate-500 uppercase tracking-widest whitespace-nowrap text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($this->applications as $app)
                        <tr wire:key="app-desk-{{ $app->id }}" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-bold text-slate-900 dark:text-white text-base group-hover:text-primary-600 transition-colors">
                                        {{ $app->task->title }}
                                    </h3>
                                    <div class="flex items-center gap-2">
                                        <flux:badge size="sm" class="bg-primary-50 text-primary-700 font-bold uppercase tracking-tighter text-[9px]">
                                            {{ $app->task->category->name }}
                                        </flux:badge>
                                        <span class="text-xs font-bold text-slate-400">
                                            {{ $app->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col">
                                    <span class="font-black text-emerald-600">₱{{ number_format($app->proposed_amount) }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $app->proposed_duration_days }} {{ __('Days') }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <flux:badge size="sm" @class([
                                    'font-black uppercase tracking-widest text-[9px] px-3 py-1',
                                    'bg-amber-100 text-amber-700' => $app->status === ApplicationStatus::Pending,
                                    'bg-emerald-100 text-emerald-700' => $app->status === ApplicationStatus::Accepted,
                                    'bg-red-100 text-red-700' => $app->status === ApplicationStatus::Rejected,
                                    'bg-slate-100 text-slate-500' => $app->status === ApplicationStatus::Withdrawn,
                                ])>
                                    {{ ucfirst($app->status->value) }}
                                </flux:badge>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <flux:dropdown position="bottom-end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" class="text-slate-400" />
                                    <flux:menu>
                                        @if ($app->status === ApplicationStatus::Pending)
                                            <flux:menu.item
                                                wire:click="confirmWithdraw({{ $app->id }})"
                                                icon="x-mark"
                                                class="text-red-500 hover:text-red-600 hover:bg-red-50">
                                                {{ __('Withdraw Bid') }}
                                            </flux:menu.item>
                                        @else
                                            <div class="px-4 py-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                                                {{ __('Locked') }}
                                            </div>
                                        @endif
                                    </flux:menu>
                                </flux:dropdown>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-24">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="p-4 bg-slate-50 dark:bg-slate-800 rounded-full mb-4">
                                        <flux:icon.magnifying-glass class="size-8 text-primary-500" />
                                    </div>
                                    <flux:heading level="4" class="text-lg font-bold text-slate-900 dark:text-white mb-1">
                                        {{ __('No proposals found') }}
                                    </flux:heading>
                                    <p class="text-[10px] font-bold tracking-widest uppercase text-slate-400 mt-1">
                                        {{ __('You do not have any applications in this category.') }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Custom Compact Livewire Pagination --}}
    @if ($this->applications->hasPages())
        <div class="pt-6 pb-8 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200/80 dark:border-slate-800">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
                {{ __('Showing') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->applications->firstItem() }}</span>-{{ $this->applications->lastItem() }} {{ __('of') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $this->applications->total() }}</span>
            </p>

            <div class="flex items-center gap-1.5 shrink-0">
                {{-- Previous Button --}}
                @if ($this->applications->onFirstPage())
                    <button disabled type="button"
                        class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                        {{ __('Prev') }}
                    </button>
                @else
                    <button type="button" wire:click="previousPage('page')" wire:loading.attr="disabled"
                        class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                        {{ __('Prev') }}
                    </button>
                @endif

                {{-- Compact Max 3 Page Buttons Window --}}
                @php
                    $currentPage = $this->applications->currentPage();
                    $lastPage = $this->applications->lastPage();
                    if ($lastPage <= 3) {
                        $start = 1;
                        $end = $lastPage;
                    } elseif ($currentPage <= 2) {
                        $start = 1;
                        $end = 3;
                    } elseif ($currentPage >= $lastPage - 1) {
                        $start = $lastPage - 2;
                        $end = $lastPage;
                    } else {
                        $start = $currentPage - 1;
                        $end = $currentPage + 1;
                    }
                @endphp

                @for ($p = $start; $p <= $end; $p++)
                    @if ($p == $currentPage)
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
                @if ($this->applications->hasMorePages())
                    <button type="button" wire:click="nextPage('page')" wire:loading.attr="disabled"
                        class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                        {{ __('Next') }}
                    </button>
                @else
                    <button disabled type="button"
                        class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                        {{ __('Next') }}
                    </button>
                @endif
            </div>
        </div>
    @endif

    @include('pages.freelancer.applications.partials.withdraw-modal')
</div>
