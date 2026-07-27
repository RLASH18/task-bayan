@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="TaskBayan" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 shadow-sm p-1">
            <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo" class="size-7 object-contain" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="TaskBayan" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 shadow-sm p-1">
            <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo" class="size-7 object-contain" />
        </x-slot>
    </flux:brand>
@endif
