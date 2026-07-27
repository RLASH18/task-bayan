<flux:modal wire:model="showWithdrawModal" class="w-[92vw] max-w-md sm:max-w-lg p-4 sm:p-6 space-y-5">
    <div class="space-y-1">
        <flux:heading size="lg" class="font-bold text-slate-900 dark:text-white">{{ __('Withdraw Application') }}</flux:heading>
        <flux:subheading class="text-xs text-slate-500 dark:text-slate-400">
            {{ __('Are you sure you want to withdraw this proposal? This action cannot be undone and you will need to re-apply if you change your mind.') }}
        </flux:subheading>
    </div>

    <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end">
        <flux:modal.close>
            <flux:button variant="ghost" class="w-full sm:w-auto text-xs font-bold py-2">{{ __('Cancel') }}</flux:button>
        </flux:modal.close>
        <flux:button variant="danger" wire:click="executeWithdraw" class="w-full sm:w-auto font-bold text-xs py-2 px-6 rounded-xl shadow-md">{{ __('Yes, Withdraw') }}</flux:button>
    </div>
</flux:modal>
