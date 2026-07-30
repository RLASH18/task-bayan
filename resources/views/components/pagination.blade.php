@props(['paginator', 'pageName' => 'page'])

@if (isset($paginator) && $paginator->hasPages())
    <div class="pt-6 pb-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200/80 dark:border-slate-800">
        <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
            {{ __('Showing') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $paginator->firstItem() }}</span>-{{ $paginator->lastItem() }} {{ __('of') }} <span class="font-extrabold text-slate-900 dark:text-white">{{ $paginator->total() }}</span>
        </p>

        <div class="flex items-center gap-1.5 shrink-0">
            {{-- Previous Button --}}
            @if ($paginator->onFirstPage())
                <button disabled type="button"
                    class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                    &larr; {{ __('Prev') }}
                </button>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                    &larr; {{ __('Prev') }}
                </button>
            @endif

            {{-- Page Number Buttons --}}
            @for ($p = 1; $p <= $paginator->lastPage(); $p++)
                @if ($p == $paginator->currentPage())
                    <span
                        class="shrink-0 size-8 inline-flex items-center justify-center rounded-xl bg-primary-600 text-white font-black text-xs shadow-md shadow-primary-500/20">
                        {{ $p }}
                    </span>
                @else
                    <button type="button" wire:click="gotoPage({{ $p }}, '{{ $pageName }}')" wire:loading.attr="disabled"
                        class="shrink-0 size-8 inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all font-bold text-xs shadow-xs active:scale-95 disabled:opacity-50">
                        {{ $p }}
                    </button>
                @endif
            @endfor

            {{-- Next Button --}}
            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-primary-500 hover:text-primary-600 transition-all text-xs font-bold shadow-xs active:scale-95 disabled:opacity-50">
                    {{ __('Next') }} &rarr;
                </button>
            @else
                <button disabled type="button"
                    class="shrink-0 h-8 px-3 inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-slate-200/60 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-xs font-bold cursor-not-allowed">
                    {{ __('Next') }} &rarr;
                </button>
            @endif
        </div>
    </div>
@endif
