<?php

use App\Services\Freelancer\TaskService;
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

    public function executeWithdraw(TaskService $taskService)
    {
        if (! $this->withdrawingId) {
            return;
        }

        $taskService->withdrawApplication($this->withdrawingId, auth()->id());

        Flux::toast(variant: 'warning', text: __('Application withdrawn successfully'));

        $this->showWithdrawModal = false;
        $this->withdrawingId = null;
        $this->resetPage();
    }

    #[Computed]
    public function applications()
    {
        return app(TaskService::class)->getApplications(
            auth()->id(),
            $this->tab == 'all' ? null : $this->tab
        );
    }
}; ?>

<div class="space-y-10 min-h-screen">
    {{-- Hero Hub Header --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900 text-white shadow-2xl">
        <div class="p-8 md:p-12 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest">
                            {{ __('Freelancer Hub') }}
                        </span>
                        <div class="h-1 w-1 rounded-full bg-secondary-500"></div>
                        <span class="text-xs opacity-80 font-medium">{{ __('Proposal Management') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                        {{ __('Track Your') }} <span class="text-secondary-500">{{ __('Proposals.') }}</span>
                    </h1>
                    <p class="mt-4 text-primary-50/80 text-base md:text-lg max-w-lg leading-relaxed">
                        {{ __('Monitor your active bids, review accepted offers, and manage pending applications easily.') }}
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

    {{-- Filter Tabs --}}
    <div
        class="flex items-center gap-3 overflow-x-auto pb-4 border-b border-slate-100 dark:border-slate-800 custom-scrollbar">
        @foreach (['all' => 'All', 'pending' => 'Pending', 'accepted' => 'Accepted', 'rejected' => 'Rejected', 'withdrawn' => 'Withdrawn'] as $key => $label)
            <button wire:click="setTab('{{ $key }}')" @class([
                'px-6 py-2.5 text-xs font-black uppercase tracking-widest rounded-xl transition-all whitespace-nowrap',
                'bg-primary-600 text-white shadow-lg shadow-primary-500/20 scale-105' =>
                    $this->tab === $key,
                'bg-slate-50 text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:bg-slate-900 dark:text-slate-400' =>
                    $this->tab !== $key,
            ])>
                {{ __($label) }}
            </button>
        @endforeach
    </div>

    {{-- Applications Table --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">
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
                        <tr wire:key="app-{{ $app->id }}" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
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
                                    'bg-amber-100 text-amber-700' => $app->status === 'pending',
                                    'bg-emerald-100 text-emerald-700' => $app->status === 'accepted',
                                    'bg-red-100 text-red-700' => $app->status === 'rejected',
                                    'bg-slate-100 text-slate-500' => $app->status === 'withdrawn',
                                ])>
                                    {{ $app->status }}
                                </flux:badge>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <flux:dropdown position="bottom-end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" class="text-slate-400" />
                                    <flux:menu>
                                        @if ($app->status === 'pending')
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

    @if ($this->applications->hasPages())
        <div class="py-6">
            {{ $this->applications->links() }}
        </div>
    @endif

    {{-- Withdraw Confirmation Modal --}}
    <flux:modal wire:model="showWithdrawModal" class="md:w-[480px] space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Withdraw Application') }}</flux:heading>
            <flux:subheading>
                {{ __('Are you sure you want to withdraw this proposal? This action cannot be undone and you will need to re-apply if you change your mind.') }}
            </flux:subheading>
        </div>

        <div class="flex gap-2 justify-end">
            <flux:modal.close>
                <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
            </flux:modal.close>
            <flux:button variant="danger" wire:click="executeWithdraw">{{ __('Yes, Withdraw') }}</flux:button>
        </div>
    </flux:modal>
</div>
