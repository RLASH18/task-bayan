<flux:modal wire:model="showSubmitWorkModal" class="md:w-lg space-y-6">
    <div class="space-y-2">
        <flux:heading level="2" class="text-xl font-bold flex items-center gap-2">
            <flux:icon.arrow-up-tray class="size-6 text-primary-600" />
            {{ __('Submit Work & Deliverables') }}
        </flux:heading>

        <flux:subheading class="text-xs">
            {{ __('Upload your project files or provide demo links to submit your completed work to the client.') }}
        </flux:subheading>
    </div>

    <form wire:submit="submitWork" class="space-y-4">
        <!-- Deliverable Notes -->
        <flux:textarea
            wire:model="submissionNotes"
            :label="__('Deliverable Summary / Notes')"
            :placeholder="__('Describe what work has been completed, key changes made, or usage instructions for the client...')"
            rows="4"
            required
        />

        <!-- Demo / Project Link -->
        <flux:input
            wire:model="submissionLink"
            :label="__('Project Link / Demo URL (Optional)')"
            placeholder="https://github.com/username/project or Figma/Drive link"
            icon="link"
        />

        <!-- Deliverable File Attachment -->
        <div>
            <flux:label>{{ __('Attachment File / ZIP (Optional)') }}</flux:label>
            <div class="mt-1.5 flex items-center gap-3">
                <input type="file" wire:model="submissionAttachment" id="deliverable-attachment" class="hidden" />
                <label for="deliverable-attachment"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer inline-flex items-center gap-2 transition-colors">
                    <flux:icon.document-text variant="mini" class="size-4" />
                    <span>{{ __('Choose File') }}</span>
                </label>

                @if ($submissionAttachment)
                    <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 truncate max-w-[200px]">
                        ✓ {{ $submissionAttachment->getClientOriginalName() }}
                    </span>
                @else
                    <span class="text-xs text-slate-400 font-medium">
                        {{ __('No file selected (ZIP, PDF, images)') }}
                    </span>
                @endif
            </div>
            <flux:error name="submissionAttachment" />
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
            <flux:button variant="ghost" wire:click="$set('showSubmitWorkModal', false)" class="font-bold text-xs">
                {{ __('Cancel') }}
            </flux:button>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold px-6 py-2.5 rounded-xl shadow-lg shadow-emerald-600/30 text-xs transition-all cursor-pointer border-0">
                <flux:icon.paper-airplane class="size-4 text-white" />
                <span>{{ __('Submit Deliverable') }}</span>
            </button>
        </div>
    </form>
</flux:modal>
