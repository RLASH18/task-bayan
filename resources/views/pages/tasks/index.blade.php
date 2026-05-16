<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Tasks - {{ config('app.name', 'TaskBayan') }}</title>
    <link rel="icon" href="{{ asset('img/task-bayan.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|plus-jakarta-sans:600,700,800"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased selection:bg-primary-500 selection:text-white pt-20">

    {{-- Navigation --}}
    <nav
        class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-950/70 backdrop-blur-xl border-b border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Left: Logo -->
            <a href="/" wire:navigate class="flex items-center gap-2 group">
                <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo"
                    class="w-10 h-10 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-300">
                <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white"
                    style="font-family: 'Plus Jakarta Sans', sans-serif;">TaskBayan</span>
            </a>

            <!-- Right: Links & Auth -->
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <a href="/tasks" wire:navigate
                        class="text-primary-600 dark:text-primary-400 transition-colors relative group">
                        Browse Tasks
                        <span
                            class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                    </a>
                    <a href="/how-it-works" wire:navigate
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
                            <a href="{{ route($dashboardRoute) }}" wire:navigate
                                class="px-6 py-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold rounded-full text-sm hover:scale-105 transition-transform shadow-lg shadow-slate-900/20 dark:shadow-white/20">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" wire:navigate
                                class="text-sm font-bold text-slate-700 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors hidden md:block">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" wire:navigate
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
            <div class="flex flex-col md:flex-row items-center gap-2 bg-slate-50 dark:bg-slate-950 p-2 rounded-2xl border border-slate-200 dark:border-slate-800">
                <div class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow">
                    <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Job title, keywords, or company" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400">
                </div>
                <div class="hidden md:block w-px h-8 bg-slate-200 dark:bg-slate-800"></div>
                <div class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow">
                    <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <input type="text" placeholder="City, state, zip code, or 'remote'" class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400">
                </div>
                <button class="w-full md:w-auto bg-primary-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-primary-700 transition-colors">Find Tasks</button>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid lg:grid-cols-4 gap-8">
            {{-- Filters --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-8">
                    <div>
                        <h3 class="text-lg font-bold mb-4 text-slate-900 dark:text-white">Filter by</h3>
                        <div class="space-y-4">
                            <!-- Category Filter -->
                            <div class="border-b border-slate-200 dark:border-slate-800 pb-4">
                                <h4 class="font-semibold text-slate-700 dark:text-slate-300 mb-3">Category</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Web Development</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Graphic Design</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Video Editing</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Virtual Assistant</span>
                                    </label>
                                </div>
                            </div>
                            <!-- Budget Filter -->
                            <div class="border-b border-slate-200 dark:border-slate-800 pb-4">
                                <h4 class="font-semibold text-slate-700 dark:text-slate-300 mb-3">Pay</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="pay" class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Any</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="pay" class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">₱10,000+</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="pay" class="border-slate-300 text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">₱30,000+</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Task List --}}
            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-slate-600 dark:text-slate-400 text-sm">Showing <span class="font-bold text-slate-900 dark:text-white">253</span> jobs</p>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="text-slate-500">Sort by:</span>
                        <select class="bg-transparent font-medium text-slate-900 dark:text-white border-0 outline-none focus:ring-0 p-0 cursor-pointer">
                            <option>Relevance</option>
                            <option>Date</option>
                            <option>Budget (High to Low)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    @for ($i = 0; $i < 5; $i++)
                    <a href="/tasks/sample-task" wire:navigate class="block bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 hover:border-primary-500 dark:hover:border-primary-500 transition-colors group">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="flex-1">
                                <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:underline decoration-primary-500 decoration-2 underline-offset-4 mb-1">Build a Laravel E-commerce Website</h2>
                                <p class="text-slate-600 dark:text-slate-400 text-sm font-medium mb-3">TechNova Solutions &bull; Remote (Philippines)</p>
                                
                                <div class="flex flex-wrap items-center gap-2 mb-4">
                                    <span class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        ₱25,000 - ₱40,000
                                    </span>
                                    <span class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        Contract
                                    </span>
                                    <span class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold px-2.5 py-1 rounded-md flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        Est. 14 Days
                                    </span>
                                </div>

                                <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1 list-disc list-inside mb-4 line-clamp-2">
                                    <li>We are looking for a highly skilled Laravel developer to build a modern e-commerce platform from scratch.</li>
                                    <li>Must have experience with PayMongo integration and Filament admin panel.</li>
                                </ul>

                                <div class="text-xs text-slate-500 font-medium">
                                    Posted 2 hours ago
                                </div>
                            </div>
                            <div class="hidden sm:block">
                                <button class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-full transition-colors" aria-label="Save Job">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </a>
                    @endfor
                </div>

                {{-- Pagination Placeholder --}}
                <div class="mt-8 flex items-center justify-center gap-2">
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 hover:text-slate-600 hover:bg-slate-50" disabled>&larr;</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-primary-600 bg-primary-600 text-white font-bold">1</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold">2</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold">3</button>
                    <span class="w-10 h-10 flex items-center justify-center text-slate-500">...</span>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold">12</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">&rarr;</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
