<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.public-head', ['title' => $task->title])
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

    <div class="max-w-5xl mx-auto px-6 py-8">
        {{-- Back Link --}}
        <div class="mb-6">
            <a href="{{ route('tasks.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-primary-600 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg> Back to task search
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2">
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-8 mb-6 shadow-sm">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-2 tracking-tight">
                        {{ $task->title }}</h1>
                    <div class="text-lg text-slate-700 dark:text-slate-300 mb-4 font-medium">
                        {{ $task->customer->name ?? __('Client') }} &bull; {{ $task->location ?? __('Remote') }}</div>

                    <div class="flex flex-wrap gap-2 mb-6">
                        <span
                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            ₱{{ number_format($task->budget_min) }} - ₱{{ number_format($task->budget_max) }}
                        </span>
                        @if ($task->category)
                            <span
                                class="bg-primary-50 dark:bg-primary-950 text-primary-700 dark:text-primary-300 text-sm font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5">
                                {{ $task->category->name }}
                            </span>
                        @endif
                        <span
                            class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Est. {{ $task->duration_days }} {{ Str::plural('Day', $task->duration_days) }}
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        @auth
                            @if (auth()->user()->user_type === App\Enums\UserType::Freelancer)
                                <a href="{{ route('freelancer.tasks.index', ['selectedTaskId' => $task->id]) }}"
                                    class="flex-1 bg-primary-600 text-white font-bold py-3.5 px-6 rounded-xl hover:bg-primary-700 transition-colors shadow-md text-center">Apply
                                    Now</a>
                            @else
                                <a href="{{ route('customer.tasks.index') }}"
                                    class="flex-1 bg-primary-600 text-white font-bold py-3.5 px-6 rounded-xl hover:bg-primary-700 transition-colors shadow-md text-center">My
                                    Tasks Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="flex-1 bg-primary-600 text-white font-bold py-3.5 px-6 rounded-xl hover:bg-primary-700 transition-colors shadow-md text-center">Log
                                in to Apply</a>
                        @endauth
                    </div>

                    <hr class="border-slate-200 dark:border-slate-800 my-8">

                    <div class="prose prose-slate dark:prose-invert max-w-none">
                        <h2 class="text-2xl font-bold mb-4 text-slate-900 dark:text-white">Task details</h2>
                        <div class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $task->description }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28">
                    <div
                        class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm mb-6">
                        <h3 class="text-lg font-bold mb-4 text-slate-900 dark:text-white">About the client</h3>
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-12 h-12 bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 rounded-full flex items-center justify-center font-bold text-xl">
                                {{ strtoupper(substr($task->customer->name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">
                                    {{ $task->customer->name ?? __('Client') }}</h4>
                                <p class="text-sm text-slate-500">Member since
                                    {{ $task->customer->created_at ? $task->customer->created_at->format('Y') : date('Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="space-y-3 text-sm text-slate-600 dark:text-slate-400">
                            <div class="flex justify-between">
                                <span>Location</span>
                                <span
                                    class="font-medium text-slate-900 dark:text-white">{{ $task->location ?? __('Philippines') }}</span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                        <h3 class="font-bold text-slate-900 dark:text-white mb-2">Job Link</h3>
                        <input type="text" readonly value="{{ url()->current() }}"
                            class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg p-3 text-sm text-slate-600 dark:text-slate-400 focus:ring-primary-500 focus:border-primary-500 mb-4">
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!');"
                            class="w-full text-primary-600 font-bold hover:underline">Copy Link</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
