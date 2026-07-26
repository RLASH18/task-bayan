<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.public-head', ['title' => 'Browse Tasks'])
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased selection:bg-primary-500 selection:text-white pt-20">

    {{-- Navigation --}}
    <nav
        class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-950/70 backdrop-blur-xl border-b border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Left: Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo"
                    class="w-10 h-10 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-300">
                <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white"
                    style="font-family: 'Plus Jakarta Sans', sans-serif;">TaskBayan</span>
            </a>

            <!-- Right: Links & Auth -->
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <a href="/tasks" class="text-primary-600 dark:text-primary-400 transition-colors relative group">
                        Browse Tasks
                        <span
                            class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                    </a>
                    <a href="/how-it-works"
                        class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                        How it Works
                        <span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                @if (Route::has('login'))
                    <!-- Divider -->
                    <div class="hidden md:block w-px h-6 bg-slate-200 dark:bg-slate-700"></div>

                    <div class="flex items-center gap-4">
                        @auth
                            @php
                                $dashboardRoute = auth()->user()->user_type->value . '.dashboard';
                            @endphp
                            <a href="{{ route($dashboardRoute) }}"
                                class="px-6 py-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold rounded-full text-sm hover:scale-105 transition-transform shadow-lg shadow-slate-900/20 dark:shadow-white/20">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm font-bold text-slate-700 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors hidden md:block">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="px-6 py-2.5 bg-primary-600 text-white font-bold rounded-full text-sm hover:bg-primary-700 hover:scale-105 transition-all shadow-lg shadow-primary-500/30">
                                    Sign up
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    {{-- Search Header --}}
    <div class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 py-8 mt-4">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-6">Find your next task</h1>
            <form action="{{ route('tasks.index') }}" method="GET"
                class="flex flex-col md:flex-row items-center gap-2 bg-slate-50 dark:bg-slate-950 p-2 rounded-2xl border border-slate-200 dark:border-slate-800">
                @if (request()->has('min_budget'))
                    <input type="hidden" name="min_budget" value="{{ request('min_budget') }}">
                @endif
                @if (request()->has('category'))
                    @foreach ((array) request('category') as $cat)
                        <input type="hidden" name="category[]" value="{{ $cat }}">
                    @endforeach
                @endif

                <div
                    class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow">
                    <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Job title, keywords, or description"
                        class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400">
                </div>
                <div class="hidden md:block w-px h-8 bg-slate-200 dark:bg-slate-800"></div>
                <div
                    class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow">
                    <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <input type="text" name="location" value="{{ request('location') }}"
                        placeholder="City, state, or 'Remote'"
                        class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400">
                </div>
                <button type="submit"
                    class="w-full md:w-auto bg-primary-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-primary-700 transition-colors">Find
                    Tasks</button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid lg:grid-cols-4 gap-8">
            {{-- Filters --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-8">
                    <form action="{{ route('tasks.index') }}" method="GET">
                        @if (request()->has('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if (request()->has('location'))
                            <input type="hidden" name="location" value="{{ request('location') }}">
                        @endif

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Filter by</h3>
                            @if (request()->hasAny(['search', 'location', 'category', 'min_budget']))
                                <a href="{{ route('tasks.index') }}"
                                    class="text-xs text-primary-600 dark:text-primary-400 hover:underline font-semibold">Clear
                                    all</a>
                            @endif
                        </div>
                        <div class="space-y-4">
                            <!-- Category Filter -->
                            <div class="border-b border-slate-200 dark:border-slate-800 pb-4">
                                <h4 class="font-semibold text-slate-700 dark:text-slate-300 mb-3">Category</h4>
                                <div class="space-y-2 max-h-60 overflow-y-auto pr-2">
                                    @foreach ($categories as $cat)
                                        @php
                                            $selectedCats = (array) request('category');
                                            $isChecked =
                                                in_array($cat->slug, $selectedCats) ||
                                                request('category') === $cat->slug;
                                        @endphp
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <input type="checkbox" name="category[]" value="{{ $cat->slug }}"
                                                onchange="this.form.submit()" {{ $isChecked ? 'checked' : '' }}
                                                class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                            <span
                                                class="text-sm text-slate-600 dark:text-slate-400">{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <!-- Budget Filter -->
                            <div class="border-b border-slate-200 dark:border-slate-800 pb-4">
                                <h4 class="font-semibold text-slate-700 dark:text-slate-300 mb-3">Minimum Pay</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="min_budget" value="0"
                                            onchange="this.form.submit()"
                                            {{ request('min_budget', '0') == '0' ? 'checked' : '' }}
                                            class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Any</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="min_budget" value="500"
                                            onchange="this.form.submit()"
                                            {{ request('min_budget') == '500' ? 'checked' : '' }}
                                            class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">₱500+</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="min_budget" value="1000"
                                            onchange="this.form.submit()"
                                            {{ request('min_budget') == '1000' ? 'checked' : '' }}
                                            class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">₱1,000+</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="min_budget" value="5000"
                                            onchange="this.form.submit()"
                                            {{ request('min_budget') == '5000' ? 'checked' : '' }}
                                            class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">₱5,000+</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Task List --}}
            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-slate-600 dark:text-slate-400 text-sm">Showing <span
                            class="font-bold text-slate-900 dark:text-white">{{ $tasks->total() }}</span> jobs</p>
                </div>

                <div class="space-y-4">
                    @forelse ($tasks as $task)
                        <a href="{{ auth()->check() ? route('freelancer.tasks.index', ['selectedTaskId' => $task->id]) : route('login') }}"
                            class="block bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 hover:border-primary-500 dark:hover:border-primary-500 transition-colors group shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h2
                                            class="text-xl font-bold text-slate-900 dark:text-white group-hover:underline decoration-primary-500 decoration-2 underline-offset-4">
                                            {{ $task->title }}</h2>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-3">
                                        {{ $task->customer->name ?? __('Client') }} &bull;
                                        {{ $task->location ?? __('Remote') }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-2 mb-4">
                                        <span
                                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            ₱{{ number_format($task->budget_min) }} -
                                            ₱{{ number_format($task->budget_max) }}
                                        </span>
                                        @if ($task->category)
                                            <span
                                                class="bg-primary-50 dark:bg-primary-950 text-primary-700 dark:text-primary-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                                {{ $task->category->name }}
                                            </span>
                                        @endif
                                        <span
                                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Est. {{ $task->duration_days }}
                                            {{ Str::plural('Day', $task->duration_days) }}
                                        </span>
                                    </div>

                                    <p
                                        class="text-sm text-slate-600 dark:text-slate-400 mb-4 line-clamp-2 leading-relaxed">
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
                            <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">No tasks found</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Try adjusting your search
                                criteria or clearing filters.</p>
                            <a href="{{ route('tasks.index') }}"
                                class="inline-block px-4 py-2 bg-primary-600 text-white font-semibold rounded-xl text-sm hover:bg-primary-700 transition-colors">Clear
                                Filters</a>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination Links --}}
                <div class="mt-8">
                    {{ $tasks->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

</body>

</html>
