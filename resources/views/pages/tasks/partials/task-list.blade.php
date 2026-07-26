<div class="space-y-4">
    @forelse ($tasks as $task)
        <a href="{{ route('tasks.show', $task->id) }}"
            class="block bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 hover:border-emerald-500 dark:hover:border-emerald-500 transition-colors group shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h2
                            class="text-xl font-bold text-slate-900 dark:text-white group-hover:underline decoration-emerald-500 decoration-2 underline-offset-4">
                            {{ $task->title }}</h2>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-3">
                        {{ $task->customer->name ?? __('Client') }} &bull;
                        {{ $task->location ?? __('Remote') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span
                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            ₱{{ number_format($task->budget_min) }} -
                            ₱{{ number_format($task->budget_max) }}
                        </span>
                        @if ($task->category)
                            <span
                                class="bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                {{ $task->category->name }}
                            </span>
                        @endif
                        <span
                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Est. {{ $task->duration_days }}
                            {{ Str::plural('Day', $task->duration_days) }}
                        </span>
                    </div>

                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 line-clamp-2 leading-relaxed">
                        {{ $task->description }}
                    </p>

                    <div class="text-xs text-slate-500 font-medium flex items-center gap-2">
                        <span>Posted {{ $task->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </a>
    @empty
        <div
            class="text-center py-16 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl">
            <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">No tasks found</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Try adjusting your search
                criteria or clearing filters.</p>
            <a href="{{ route('tasks.index') }}"
                class="inline-block px-4 py-2 bg-emerald-600 text-white font-semibold rounded-xl text-sm hover:bg-emerald-700 transition-colors">Clear
                Filters</a>
        </div>
    @endforelse
</div>

{{-- Redesigned Custom Pagination --}}
@if ($tasks->hasPages())
    <div
        class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-slate-200 dark:border-slate-800">
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
            Showing <span class="font-bold text-slate-900 dark:text-white">{{ $tasks->firstItem() }}</span> to <span
                class="font-bold text-slate-900 dark:text-white">{{ $tasks->lastItem() }}</span> of <span
                class="font-bold text-slate-900 dark:text-white">{{ $tasks->total() }}</span> jobs
        </p>

        <div class="flex items-center gap-1.5 pagination-links">
            {{-- Previous Page Link --}}
            @if ($tasks->onFirstPage())
                <span
                    class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-sm font-bold cursor-not-allowed">
                    &larr; Prev
                </span>
            @else
                <a href="{{ $tasks->previousPageUrl() }}"
                    class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-emerald-500 hover:text-emerald-600 transition-colors text-sm font-bold shadow-xs">
                    &larr; Prev
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($tasks->getUrlRange(max(1, $tasks->currentPage() - 2), min($tasks->lastPage(), $tasks->currentPage() + 2)) as $page => $url)
                @if ($page == $tasks->currentPage())
                    <span
                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-emerald-600 text-white font-extrabold text-sm shadow-md shadow-emerald-500/25">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                        class="w-10 h-10 flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-emerald-500 hover:text-emerald-600 transition-colors font-bold text-sm shadow-xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($tasks->hasMorePages())
                <a href="{{ $tasks->nextPageUrl() }}"
                    class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-emerald-500 hover:text-emerald-600 transition-colors text-sm font-bold shadow-xs">
                    Next &rarr;
                </a>
            @else
                <span
                    class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-sm font-bold cursor-not-allowed">
                    Next &rarr;
                </span>
            @endif
        </div>
    </div>
@endif
