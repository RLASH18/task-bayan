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

<div class="space-y-16">
    {{-- Form Header --}}
    <section
        class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-primary-700 via-primary-800 to-slate-900 text-white shadow-2xl">
        <div class="p-10 md:p-14 relative z-10">
            <div class="max-w-2xl">
                <nav class="flex items-center gap-2 mb-6 text-sm font-bold uppercase tracking-widest opacity-60">
                    <a href="{{ route('customer.tasks.index') }}" wire:navigate
                        class="hover:text-secondary-400 transition-colors">{{ __('Tasks') }}</a>
                    <span>/</span>
                    <span class="text-white">{{ __('Create') }}</span>
                </nav>
                <h1 class="text-4xl md:text-6xl font-black leading-tight tracking-tighter">
                    {{ __('Bring your') }} <span class="text-secondary-500 italic">{{ __('ideas') }}</span>
                    {{ __('to life.') }}
                </h1>
                <p class="mt-6 text-primary-50/70 text-lg leading-relaxed">
                    {{ __('Set clear expectations, budget, and deadlines to attract the most qualified professionals for your project.') }}
                </p>
            </div>
        </div>
        {{-- Background patterns --}}
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-primary-500/10 rounded-full blur-[100px]"></div>
        <div class="absolute top-0 right-0 w-40 h-40 bg-secondary-500/10 rounded-full blur-[60px]"></div>
    </section>

    {{-- Creation Form --}}
    <flux:card
        class="p-8 md:p-12 rounded-[2.5rem] border-slate-200/60 dark:border-slate-800/60 shadow-xl bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl">
        <form wire:submit="save" class="space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="col-span-full space-y-2">
                    <flux:select :label="__('Industry Category')" wire:model="form.category_id">
                        <flux:select.option value="">{{ __('What type of project is this?') }}
                        </flux:select.option>
                        @foreach ($this->categories as $category)
                            <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:description>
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

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <flux:input type="number" :label="__('Minimum Budget')" wire:model="form.budget_min"
                            prefix="₱" />
                        <flux:input type="number" :label="__('Maximum Budget')" wire:model="form.budget_max"
                            prefix="₱" />
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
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

            <div class="pt-8 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-4">
                <flux:button variant="ghost" :href="route('customer.tasks.index')" wire:navigate
                    class="px-8 py-3 rounded-xl font-bold">
                    {{ __('Discard Changes') }}
                </flux:button>
                <flux:button type="submit" variant="primary"
                    class="bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 text-white px-10 py-3 rounded-xl font-bold transition-all hover:scale-[1.02]">
                    {{ __('Publish Project') }}
                </flux:button>
            </div>
        </form>
    </flux:card>
</div>
