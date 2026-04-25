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
