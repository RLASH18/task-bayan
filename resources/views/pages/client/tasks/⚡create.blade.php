<?php

use App\Jobs\ModerateTaskWithAiJob;
use App\Livewire\Forms\Client\TaskForm;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Post a Task')] class extends Component {
    public TaskForm $form;

    /**
     * Save the new task, queue AI moderation, and notify the client.
     */
    public function save(TaskRepositoryInterface $taskRepo): void
    {
        $this->validate();

        $task = $taskRepo->create($this->form->toArray());

        // Dispatch background job for AI content moderation
        ModerateTaskWithAiJob::dispatch($task);

        Flux::toast(variant: 'success', text: __('Task submitted! It is under AI moderation and will be published shortly.'));

        $this->redirect(route('client.tasks.index'), navigate: true);
    }

    #[Computed]
    public function categories()
    {
        return app(CategoryRepositoryInterface::class)->getActive();
    }
}; ?>

<div class="space-y-6 sm:space-y-12">
    {{-- Form Header --}}
    <section
        class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary-700 via-primary-800 to-slate-900 text-white shadow-lg md:shadow-xl">
        <div class="p-5 sm:p-8 md:p-12 relative z-10">
            <div class="max-w-2xl">
                <nav class="flex items-center gap-2 mb-3 sm:mb-4 md:mb-6 text-xs sm:text-sm font-bold uppercase tracking-widest opacity-70">
                    <a href="{{ route('client.tasks.index') }}" wire:navigate
                        class="hover:text-secondary-400 transition-colors">{{ __('Tasks') }}</a>
                    <span>/</span>
                    <span class="text-white">{{ __('Create') }}</span>
                </nav>
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-black leading-tight tracking-tighter">
                    {{ __('Bring your') }} <span class="text-secondary-500 italic">{{ __('ideas') }}</span>
                    {{ __('to life.') }}
                </h1>
                <p class="mt-3 sm:mt-4 md:mt-6 text-primary-50/80 text-xs sm:text-base md:text-lg leading-relaxed">
                    {{ __('Set clear expectations, budget, and deadlines to attract the most qualified professionals for your project.') }}
                </p>
            </div>
        </div>
        {{-- Background patterns --}}
        <div class="absolute -bottom-20 -right-20 w-60 h-60 md:w-80 md:h-80 bg-primary-500/10 rounded-full blur-[80px] md:blur-[100px] pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-32 h-32 md:w-40 md:h-40 bg-secondary-500/10 rounded-full blur-[40px] md:blur-[60px] pointer-events-none"></div>
    </section>

    {{-- Creation Form --}}
    <flux:card
        class="p-4 sm:p-8 md:p-12 rounded-2xl sm:rounded-3xl border-slate-200/60 dark:border-slate-800/60 shadow-xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl [&_input:focus]:!ring-primary-500 [&_textarea:focus]:!ring-primary-500 [&_select:focus]:!ring-primary-500 [&_[data-flux-control]:focus]:!ring-primary-500 [&_[data-flux-select-button]:focus]:!ring-primary-500">
        <form wire:submit="save" class="space-y-6 sm:space-y-8 md:space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 md:gap-8">
                <div class="col-span-full space-y-1.5 sm:space-y-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                        {{ __('Industry Category') }}
                    </label>

                    <div x-data="{ open: false }" class="relative w-full">
                        <button @click="open = !open" @click.away="open = false" type="button"
                            class="w-full flex items-center justify-between bg-white dark:bg-slate-900 text-slate-800 dark:text-white font-medium text-xs sm:text-sm px-3.5 py-3 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 hover:border-primary-500/60 transition-all">
                            <span class="truncate" :class="{ 'text-slate-400 dark:text-slate-500': !@js($form->category_id) }">
                                @if (empty($form->category_id))
                                    {{ __('What type of project is this?') }}
                                @else
                                    {{ $this->categories->firstWhere('id', $form->category_id)->name ?? __('What type of project is this?') }}
                                @endif
                            </span>
                            <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="absolute z-50 left-0 right-0 mt-1.5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xl max-h-64 overflow-y-auto overscroll-contain custom-scrollbar py-1 text-xs sm:text-sm">
                            <button type="button" wire:click="$set('form.category_id', '')" @click="open = false"
                                @class([
                                    'w-full text-left px-4 py-2.5 font-medium transition-colors flex items-center justify-between',
                                    'bg-primary-50 text-primary-700 font-bold' => empty($form->category_id),
                                    'text-slate-700 dark:text-slate-200 hover:bg-primary-50 hover:text-primary-700' => !empty($form->category_id),
                                ])>
                                <span>{{ __('What type of project is this?') }}</span>
                                @if (empty($form->category_id))
                                    <span class="text-primary-600 font-extrabold text-xs">✓</span>
                                @endif
                            </button>

                            @foreach ($this->categories as $category)
                                <button type="button" wire:click="$set('form.category_id', {{ $category->id }})" @click="open = false"
                                    @class([
                                        'w-full text-left px-4 py-2.5 font-medium transition-colors flex items-center justify-between',
                                        'bg-primary-50 text-primary-700 font-bold' => (int) $form->category_id === (int) $category->id,
                                        'text-slate-700 dark:text-slate-200 hover:bg-primary-50 hover:text-primary-700' => (int) $form->category_id !== (int) $category->id,
                                    ])>
                                    <span>{{ $category->name }}</span>
                                    @if ((int) $form->category_id === (int) $category->id)
                                        <span class="text-primary-600 font-extrabold text-xs">✓</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @error('form.category_id')
                        <p class="text-xs text-red-600 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ __('Selecting the right category ensures your task reaches the right experts.') }}
                    </p>
                </div>

                <div class="col-span-full">
                    <flux:input :label="__('Project Title')" wire:model="form.title"
                        :placeholder="__('e.g. Build a Modern Landing Page for Tech Startup')" />
                </div>

                <div class="col-span-full">
                    <flux:textarea :label="__('Project Brief')" wire:model="form.description" rows="6"
                        :placeholder="__('Describe the goals, requirements, and deliverables...')" />
                </div>

                <div class="col-span-full md:col-span-1 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <flux:input type="number" :label="__('Minimum Budget')" wire:model="form.budget_min"
                            prefix="₱" />
                        <flux:input type="number" :label="__('Maximum Budget')" wire:model="form.budget_max"
                            prefix="₱" />
                    </div>
                </div>

                <div class="col-span-full md:col-span-1 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <flux:input type="number" :label="__('Duration (Days)')" wire:model="form.duration_days"
                            :suffix="__('days')" />
                        <flux:input type="date" :label="__('Final Deadline')" wire:model="form.deadline" />
                    </div>
                </div>

                <div class="col-span-full">
                    <flux:input :label="__('Target Location')" wire:model="form.location" icon="map-pin"
                        :placeholder="__('e.g. Remote, Manila, or Specific Region')" />
                </div>
            </div>

            <div class="pt-6 sm:pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
                <flux:button variant="ghost" :href="route('client.tasks.index')" wire:navigate
                    class="w-full sm:w-auto px-6 sm:px-8 py-3 rounded-xl font-bold text-center">
                    {{ __('Discard Changes') }}
                </flux:button>
                <flux:button type="submit" variant="primary"
                    class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 text-white px-8 sm:px-10 py-3 rounded-xl font-bold transition-all hover:scale-[1.02] flex items-center justify-center">
                    {{ __('Publish Project') }}
                </flux:button>
            </div>
        </form>
    </flux:card>
</div>
