<flux:modal wire:model="showSubmitWorkModal" class="w-[92vw] max-w-md sm:max-w-lg p-4 sm:p-6 space-y-5">
    <div class="space-y-1">
        <flux:heading size="lg" class="font-bold text-slate-900 dark:text-white">
            {{ __('Submit Deliverables') }}
        </flux:heading>

        <flux:subheading class="text-xs text-slate-500 dark:text-slate-400">
            {{ __('Upload project files or provide demo links to submit your completed work to the client.') }}
        </flux:subheading>
    </div>

    <form wire:submit="submitWork" class="space-y-4">
        <!-- Deliverable Notes -->
        <flux:textarea
            wire:model="submitWorkForm.notes"
            :label="__('Deliverable Notes / Instructions')"
            :placeholder="__('Describe the work completed, key changes made, or usage instructions for the client...')"
            rows="4"
            required
        />

        <!-- Demo / Project Link -->
        <flux:input
            wire:model="submitWorkForm.link"
            :label="__('Project Link / Demo URL (Optional)')"
            placeholder="https://github.com/username/project or Figma/Drive link"
            icon="link"
        />

        <!-- Deliverable File Attachment Dropzone & Preview -->
        <div class="space-y-2">
            <flux:label class="font-bold text-xs">{{ __('Attachment File / ZIP (Optional)') }}</flux:label>

            @if ($submitWorkForm->attachment)
                @php
                    $fileName = $submitWorkForm->attachment->getClientOriginalName();
                    $fileBytes = $submitWorkForm->attachment->getSize();
                    $fileSize = $fileBytes > 1048576 
                        ? number_format($fileBytes / 1048576, 2) . ' MB' 
                        : number_format($fileBytes / 1024, 1) . ' KB';
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                @endphp

                {{-- File Preview Card --}}
                <div class="relative group p-3.5 bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/80 rounded-2xl flex items-center justify-between gap-3 transition-all shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($isImage)
                            <div class="size-11 rounded-xl overflow-hidden shrink-0 border border-emerald-200 dark:border-emerald-800 shadow-xs">
                                <img src="{{ $submitWorkForm->attachment->temporaryUrl() }}" alt="Preview" class="size-full object-cover" />
                            </div>
                        @else
                            <div class="size-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                @if (in_array($ext, ['zip', 'rar', '7z']))
                                    <flux:icon.archive-box class="size-6" />
                                @elseif (in_array($ext, ['pdf', 'doc', 'docx']))
                                    <flux:icon.document-text class="size-6" />
                                @else
                                    <flux:icon.paper-clip class="size-6" />
                                @endif
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="text-xs font-black text-slate-900 dark:text-white truncate">
                                    {{ $fileName }}
                                </p>
                                <span class="px-1.5 py-0.5 rounded-md bg-emerald-200/60 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-200 text-[9px] font-black uppercase tracking-wider">
                                    {{ strtoupper($ext) }}
                                </span>
                            </div>
                            <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-1.5">
                                <span>{{ $fileSize }}</span>
                                <span>•</span>
                                <span class="text-emerald-600 dark:text-emerald-400 font-extrabold">{{ __('Ready to submit') }}</span>
                            </p>
                        </div>
                    </div>

                    <button type="button" 
                        wire:click="$set('submitWorkForm.attachment', null)" 
                        class="p-1.5 rounded-xl hover:bg-rose-100 dark:hover:bg-rose-950/50 text-slate-400 hover:text-rose-600 transition-colors shrink-0 cursor-pointer border-0"
                        title="{{ __('Remove file') }}">
                        <flux:icon.x-mark class="size-4" />
                    </button>
                </div>
            @else
                {{-- Dropzone Area --}}
                <label for="deliverable-attachment" class="relative block group">
                    <input type="file" wire:model="submitWorkForm.attachment" id="deliverable-attachment" class="hidden" />
                    <div class="p-5 border-2 border-dashed border-slate-200 dark:border-slate-800 hover:border-emerald-500 dark:hover:border-emerald-500 rounded-2xl bg-slate-50/50 dark:bg-slate-900/40 hover:bg-emerald-50/30 dark:hover:bg-emerald-950/20 transition-all text-center cursor-pointer">
                        <div wire:loading.remove wire:target="submitWorkForm.attachment" class="flex flex-col items-center gap-1.5">
                            <div class="size-10 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex items-center justify-center group-hover:scale-110 transition-transform">
                                <flux:icon.arrow-up-tray class="size-5 text-emerald-600 dark:text-emerald-400" />
                            </div>
                            <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 mt-1">
                                <span class="text-emerald-600 dark:text-emerald-400 hover:underline">{{ __('Click to upload') }}</span> {{ __('or drag and drop') }}
                            </p>
                            <p class="text-[10px] font-bold text-slate-400">
                                {{ __('ZIP, RAR, PDF, PNG, JPG up to 25MB') }}
                            </p>
                        </div>

                        {{-- Loading Spinner --}}
                        <div wire:loading.flex wire:target="submitWorkForm.attachment" class="flex-col items-center justify-center gap-2 py-3 w-full text-emerald-600">
                            <svg class="animate-spin size-6 text-emerald-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-xs font-extrabold text-center block">{{ __('Uploading attachment...') }}</span>
                        </div>
                    </div>
                </label>
            @endif
            <flux:error name="submitWorkForm.attachment" />
        </div>

        <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end">
            <flux:modal.close>
                <flux:button variant="ghost" class="w-full sm:w-auto text-xs font-bold py-2">{{ __('Cancel') }}</flux:button>
            </flux:modal.close>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled"
                class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs py-2 px-6 rounded-xl shadow-md shadow-primary-600/20">
                <span wire:loading.remove wire:target="submitWork">{{ __('Submit Work') }}</span>
                <span wire:loading.flex wire:target="submitWork" class="items-center justify-center gap-2">
                    <svg class="animate-spin size-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>{{ __('Submitting...') }}</span>
                </span>
            </flux:button>
        </div>
    </form>
</flux:modal>
