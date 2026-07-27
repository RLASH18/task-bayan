<flux:modal wire:model="showCompleteModal" class="w-[92vw] max-w-md sm:max-w-lg p-4 sm:p-6 space-y-5">
    <div class="space-y-1">
        <flux:heading size="lg" class="font-bold text-slate-900 dark:text-white">{{ __('Submit Deliverables') }}</flux:heading>
        <flux:subheading class="text-xs text-slate-500 dark:text-slate-400">
            {{ __('Add final notes for customer. Customer will review work.') }}
        </flux:subheading>
    </div>

    <div class="space-y-4">
        <flux:textarea wire:model="completionNote" :label="__('Completion Note')" rows="4"
            :placeholder="__('Describe what was done...')" />
    </div>

    <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end">
        <flux:modal.close>
            <flux:button variant="ghost" class="w-full sm:w-auto text-xs font-bold py-2">{{ __('Cancel') }}</flux:button>
        </flux:modal.close>
        <flux:button variant="primary" wire:click="executeComplete" class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs py-2 px-6 rounded-xl shadow-md shadow-primary-600/20">{{ __('Submit Work') }}</flux:button>
    </div>
</flux:modal>
