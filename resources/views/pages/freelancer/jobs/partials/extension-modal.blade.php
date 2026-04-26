<flux:modal wire:model="showExtensionModal" class="md:w-[480px] space-y-6">
    <div>
        <flux:heading size="lg">{{ __('Request Extension') }}</flux:heading>
        <flux:subheading>
            {{ __('Customer must approve extra time. Explain why.') }}
        </flux:subheading>
    </div>

    <div class="space-y-4">
        <flux:input type="number" wire:model="extensionDays" :label="__('Additional Days')" min="1" />
        <flux:textarea wire:model="extensionReason" :label="__('Reason')" rows="3"
            :placeholder="__('Why do you need more time?')" />
    </div>

    <div class="flex gap-2 justify-end">
        <flux:modal.close>
            <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
        </flux:modal.close>
        <flux:button variant="primary" wire:click="executeExtension">{{ __('Send Request') }}</flux:button>
    </div>
</flux:modal>
