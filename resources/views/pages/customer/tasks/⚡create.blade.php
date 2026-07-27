<?php

use App\Jobs\ModerateTaskWithAiJob;
use App\Livewire\Forms\Customer\TaskForm;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Post a Task')] class extends Component {
    public TaskForm $form;

    /**
     * Save the new task, queue AI moderation, and notify the customer.
     */
    public function save(TaskRepositoryInterface $taskRepo): void
    {
        $this->validate();

        $task = $taskRepo->create($this->form->toArray());

        // Dispatch background job for AI content moderation
        ModerateTaskWithAiJob::dispatch($task);

        Flux::toast(variant: 'success', text: __('Task submitted! It is under AI moderation and will be published shortly.'));

        $this->redirect(route('customer.tasks.index'), navigate: true);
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
                    <a href="{{ route('customer.tasks.index') }}" wire:navigate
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
        class="p-4 sm:p-8 md:p-12 rounded-2xl sm:rounded-3xl border-slate-200/60 dark:border-slate-800/60 shadow-xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl">
        <form wire:submit="save" class="space-y-6 sm:space-y-8 md:space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 md:gap-8">
                <div class="col-span-full space-y-1.5 sm:space-y-2">
                    <flux:select :label="__('Industry Category')" wire:model="form.category_id">
                        <flux:select.option value="">{{ __('What type of project is this?') }}
                        </flux:select.option>
                        @foreach ($this->categories as $category)
                            <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:description class="text-xs">
                        {{ __('Selecting the right category ensures your task reaches the right experts.') }}
                    </flux:description>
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
                <flux:button variant="ghost" :href="route('customer.tasks.index')" wire:navigate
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
