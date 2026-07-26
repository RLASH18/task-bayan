<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.public-head', ['title' => $task->title])
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased selection:bg-primary-500 selection:text-white pt-20">

    {{-- Navigation --}}
    <x-public-nav />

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
