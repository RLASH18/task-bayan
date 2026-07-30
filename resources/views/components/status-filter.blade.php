@props(['options' => [], 'selected' => null, 'action' => 'selectStatus'])

<div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
    @foreach ($options as $option)
        @php
            $key = $option['key'] ?? null;
            $label = $option['label'] ?? '';
            $count = $option['count'] ?? 0;
            $icon = $option['icon'] ?? null;
            $color = $option['color'] ?? 'slate';
            $isSelected = is_null($key) ? is_null($selected) : ((string) $selected === (string) $key);

            $pillColor = match($color) {
                'emerald' => 'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300',
                'blue' => 'bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300',
                'amber' => 'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300',
                'rose' => 'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300',
                default => 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200',
            };
        @endphp

        <button type="button"
            wire:click="{{ $action }}({{ is_null($key) ? 'null' : '\''.$key.'\'' }})"
            @class([
                'px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer flex items-center gap-2',
                'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' => $isSelected,
                'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' => !$isSelected,
            ])>
            @if ($icon === 'clock')
                <flux:icon.clock variant="mini" class="size-3.5" />
            @elseif ($icon === 'bolt')
                <flux:icon.bolt variant="mini" class="size-3.5" />
            @elseif ($icon === 'arrow-path')
                <flux:icon.arrow-path variant="mini" class="size-3.5" />
            @elseif ($icon === 'x-mark')
                <flux:icon.x-mark variant="mini" class="size-3.5" />
            @elseif ($icon === 'check')
                ✓
            @endif

            <span>{{ $label }}</span>

            <span @class([
                'px-1.5 py-0.5 rounded-md text-[10px] font-black',
                'bg-emerald-800/50 text-white' => $isSelected,
                $pillColor => !$isSelected,
            ])>
                {{ $count }}
            </span>
        </button>
    @endforeach
</div>
