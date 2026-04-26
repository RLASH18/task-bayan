<flux:modal wire:model="showCompleteModal" class="md:w-[480px] space-y-6">
    <div>
        <flux:heading size="lg">{{ __('Submit Deliverables') }}</flux:heading>
        <flux:subheading>
            {{ __('Add final notes for customer. Customer will review work.') }}
        </flux:subheading>
    </div>

    <div class="space-y-4">
        <flux:textarea wire:model="completionNote" :label="__('Completion Note')" rows="4"
            :placeholder="__('Describe what was done...')" />
    </div>

    <div class="flex gap-2 justify-end">
        <flux:modal.close>
            <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
        </flux:modal.close>
        <flux:button variant="primary" wire:click="executeComplete">{{ __('Submit Work') }}</flux:button>
    </div>
</flux:modal>
