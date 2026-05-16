<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TaskBayan') }} - The Future of Freelancing</title>
    <link rel="icon" href="{{ asset('img/task-bayan.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-cursive {
            font-family: 'Caveat', cursive;
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-marquee-track {
            display: flex;
            width: fit-content;
            animation: marquee 30s linear infinite;
        }

        .animate-marquee-track:hover {
            animation-play-state: paused;
        }

        .gradient-mesh {
            background-color: #ffffff;
            background-image:
                radial-gradient(at 10% 20%, hsla(160, 100%, 74%, 0.15) 0px, transparent 50%),
                radial-gradient(at 90% 10%, hsla(38, 100%, 60%, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 80%, hsla(160, 100%, 74%, 0.15) 0px, transparent 50%);
        }

        .dark .gradient-mesh {
            background-color: #0a0a0a;
            background-image:
                radial-gradient(at 10% 20%, hsla(160, 100%, 30%, 0.15) 0px, transparent 50%),
                radial-gradient(at 90% 10%, hsla(38, 100%, 40%, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 80%, hsla(160, 100%, 30%, 0.15) 0px, transparent 50%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .dark .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
    </style>
</head>

<body
    class="bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased overflow-x-hidden selection:bg-primary-500 selection:text-white">

    {{-- Navigation --}}
    <nav
        class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-950/70 backdrop-blur-xl border-b border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Left: Logo -->
            <a href="/" wire:navigate class="flex items-center gap-2 group">
                <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo"
                    class="w-10 h-10 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-300">
                <span
                    class="text-2xl font-heading font-extrabold tracking-tight text-slate-900 dark:text-white">TaskBayan</span>
            </a>

            <!-- Right: Links & Auth -->
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <a href="/tasks" wire:navigate
                        class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                        Browse Tasks
                        <span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300"></span>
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

    {{-- Hero Section --}}
    <section
        class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden gradient-mesh min-h-screen flex items-center">
        <div class="max-w-5xl mx-auto px-6 relative z-10 w-full text-center">
            <div class="space-y-8">
                <h1
                    class="gsap-hero font-heading text-5xl lg:text-[6rem] font-extrabold leading-[1.05] tracking-tight text-slate-900 dark:text-white mx-auto">
                    Hanapin ang <span
                        class="font-cursive text-primary-500 font-normal text-6xl lg:text-[7rem] -ml-2 rotate-[-2deg] inline-block">perfect</span><br>
                    Pinoy freelancer.
                </h1>

                <p
                    class="gsap-hero text-lg lg:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    Connect with thousands of highly-skilled Filipino professionals. Reliable work and easy
                    communication.
                </p>

                <div class="gsap-hero relative max-w-2xl mx-auto mt-10">
                    <div
                        class="flex items-center bg-white dark:bg-slate-900 p-2 rounded-full shadow-2xl shadow-primary-900/10 border border-slate-200 dark:border-slate-800 focus-within:ring-4 focus-within:ring-primary-500/20 transition-all">
                        <svg class="w-6 h-6 text-slate-400 ml-4 hidden sm:block" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" placeholder="What do you need done today?"
                            class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white px-4 py-3 placeholder:text-slate-400 text-lg outline-none">
                        <button
                            class="bg-primary-600 text-white rounded-full px-8 py-3.5 text-base font-bold shadow-md hover:bg-primary-700 hover:shadow-lg transition-all hover:scale-105">
                            Search
                        </button>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3 mt-6 text-sm font-medium">
                        <span class="text-slate-500 dark:text-slate-400">Trending:</span>
                        <a href="/tasks"
                            class="px-3 py-1 rounded-full glass-card hover:border-primary-500 transition-colors">Virtual
                            Assistant</a>
                        <a href="/tasks"
                            class="px-3 py-1 rounded-full glass-card hover:border-primary-500 transition-colors">Tiktok
                            Editor</a>
                        <a href="/tasks"
                            class="px-3 py-1 rounded-full glass-card hover:border-primary-500 transition-colors">E-commerce
                            Dev</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Marquee --}}
    <div
        class="bg-slate-900 dark:bg-black text-white py-4 overflow-hidden border-y border-slate-800 relative z-20 shadow-xl">
        <div class="animate-marquee-track">
            <!-- Double the content for smooth loop -->
            <div class="flex items-center whitespace-nowrap">
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Tagalog
                    Translation</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Virtual
                    Assistance</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Social
                    Media Manager</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Tiktok
                    Editor</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Website
                    Development</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Customer
                    Support</span>
                <span class="text-primary-500 text-2xl">•</span>
            </div>
            <div class="flex items-center whitespace-nowrap">
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Tagalog
                    Translation</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Virtual
                    Assistance</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Social
                    Media Manager</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Tiktok
                    Editor</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Website
                    Development</span>
                <span class="text-primary-500 text-2xl">•</span>
                <span class="mx-8 text-xl font-heading font-extrabold uppercase tracking-widest text-slate-400">Customer
                    Support</span>
                <span class="text-primary-500 text-2xl">•</span>
            </div>
        </div>
    </div>

    {{-- How it Works --}}
    <section class="py-32 bg-slate-50 dark:bg-slate-900 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20 gsap-reveal">
                <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">How it
                    <span class="font-cursive text-primary-500 text-5xl md:text-6xl -ml-1">works</span>
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed">We've simplified the process of
                    finding and hiring top talent so you can focus on growing your business.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 lg:gap-12 relative">
                {{-- Connecting Dashed Line --}}
                <div
                    class="hidden md:block absolute top-[4.5rem] left-[15%] right-[15%] border-t-2 border-dashed border-slate-300 dark:border-slate-700">
                </div>

                <div
                    class="gsap-step relative bg-white dark:bg-slate-950 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-900 border-4 border-slate-50 dark:border-slate-950 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
                        1
                    </div>
                    <div class="text-center">
                        <div
                            class="w-12 h-12 mx-auto mb-4 bg-primary-50 dark:bg-primary-900/30 text-primary-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Post a Task</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">Provide details, set your
                            budget and deadline. Our AI ensures all posts meet platform standards instantly.</p>
                    </div>
                </div>

                <div
                    class="gsap-step relative bg-white dark:bg-slate-950 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-900 border-4 border-slate-50 dark:border-slate-950 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
                        2
                    </div>
                    <div class="text-center">
                        <div
                            class="w-12 h-12 mx-auto mb-4 bg-primary-50 dark:bg-primary-900/30 text-primary-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Choose
                            Freelancers</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">Review proposals, check
                            portfolios, and chat with applicants. Hire the best fit for your project.</p>
                    </div>
                </div>

                <div
                    class="gsap-step relative bg-white dark:bg-slate-950 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-900 border-4 border-slate-50 dark:border-slate-950 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
                        3
                    </div>
                    <div class="text-center">
                        <div
                            class="w-12 h-12 mx-auto mb-4 bg-primary-50 dark:bg-primary-900/30 text-primary-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Pay Safely</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">Payment is held securely
                            until you approve the final work. Quality guaranteed every single time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Carousel of Categories --}}
    <section class="py-32 bg-white dark:bg-slate-950 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 mb-16 flex items-end justify-between gsap-reveal">
            <div>
                <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
                    Explore <span class="font-cursive text-primary-500 text-5xl md:text-6xl -ml-1">Categories</span>
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg">Get inspired by thousands of professional
                    services.</p>
            </div>
            <a href="/tasks" wire:navigate
                class="hidden md:flex items-center gap-2 text-primary-600 font-bold hover:gap-3 transition-all border-b-2 border-transparent hover:border-primary-600 pb-1">
                View all categories <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <!-- CSS only horizontal scrolling carousel -->
        <div class="w-full relative px-6 gsap-carousel">
            <div class="flex gap-6 overflow-x-auto pb-12 pt-4 snap-x snap-mandatory scroll-smooth"
                style="scrollbar-width: none;">
                @php
                    $categories = [
                        [
                            'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                            'name' => 'Development',
                            'count' => '1,234 tasks',
                            'color' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
                        ],
                        [
                            'icon' =>
                                'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                            'name' => 'Design & Creative',
                            'count' => '845 tasks',
                            'color' => 'bg-pink-50 text-pink-600 dark:bg-pink-900/30 dark:text-pink-400',
                        ],
                        [
                            'icon' =>
                                'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
                            'name' => 'Marketing',
                            'count' => '654 tasks',
                            'color' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
                        ],
                        [
                            'icon' =>
                                'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                            'name' => 'Writing',
                            'count' => '932 tasks',
                            'color' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400',
                        ],
                        [
                            'icon' =>
                                'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
                            'name' => 'Video & Audio',
                            'count' => '412 tasks',
                            'color' => 'bg-purple-50 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400',
                        ],
                        [
                            'icon' =>
                                'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
                            'name' => 'AI Services',
                            'count' => '231 tasks',
                            'color' => 'bg-orange-50 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400',
                        ],
                    ];
                @endphp

                @foreach ($categories as $cat)
                    <a href="/tasks" wire:navigate
                        class="snap-start shrink-0 w-72 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-primary-900/10 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group block">
                        <div
                            class="absolute top-0 right-0 w-32 h-32 {{ explode(' ', $cat['color'])[0] }} rounded-bl-full -mr-16 -mt-16 transition-transform duration-500 group-hover:scale-[2]">
                        </div>
                        <div class="relative z-10">
                            <div
                                class="w-14 h-14 rounded-2xl {{ $cat['color'] }} flex items-center justify-center mb-8 shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $cat['icon'] }}" />
                                </svg>
                            </div>
                            <h3 class="font-heading text-2xl font-bold text-slate-900 dark:text-white mb-2">
                                {{ $cat['name'] }}</h3>
                            <p class="font-medium text-slate-500">{{ $cat['count'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <!-- Hide scrollbar hack -->
            <style>
                .gsap-carousel>div::-webkit-scrollbar {
                    display: none;
                }
            </style>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-32 relative overflow-hidden bg-slate-950">
        <div class="absolute inset-0">
            <div
                class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950"></div>
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] bg-primary-600/30 rounded-full blur-[150px] pointer-events-none">
            </div>
            <div
                class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[400px] h-[400px] bg-secondary-500/20 rounded-full blur-[150px] pointer-events-none">
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 relative z-10 text-center gsap-reveal">
            <h2 class="font-heading text-5xl md:text-7xl font-black text-white mb-8 tracking-tight leading-tight">
                Simulan na natin ang iyong <br> <span class="font-cursive text-primary-400 font-normal">project </span>
                ngayon!
            </h2>
            <p class="text-xl text-slate-300 mb-12 max-w-2xl mx-auto leading-relaxed">Join thousands of Filipinos who
                use TaskBayan every day to find work and talent.</p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="{{ route('register') }}" wire:navigate
                    class="w-full sm:w-auto rounded-full px-10 py-5 text-lg font-bold bg-white text-slate-900 hover:bg-primary-50 hover:scale-105 transition-all shadow-xl shadow-white/10 text-center">
                    Create an Account
                </a>
                <a href="/how-it-works" wire:navigate
                    class="w-full sm:w-auto rounded-full px-10 py-5 text-lg font-bold text-white border border-white/20 hover:bg-white/10 hover:border-white/40 transition-all text-center">
                    Learn more
                </a>
            </div>
        </div>
    </section>

    {{-- Grand Footer --}}
    <footer class="bg-black text-slate-400 py-20 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-12 mb-16">
                <div class="col-span-2 lg:col-span-2">
                    <a href="/" wire:navigate class="flex items-center gap-2 mb-6 group">
                        <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo"
                            class="w-10 h-10 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-300">
                        <span class="text-2xl font-heading font-extrabold tracking-tight text-white">TaskBayan</span>
                    </a>
                    <p class="text-slate-500 max-w-sm mb-8 leading-relaxed">
                        The premium freelance marketplace connecting businesses with top-tier talent. Smart matching,
                        secure payments.
                    </p>
                    <div class="flex gap-4">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center hover:bg-primary-600 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center hover:bg-primary-600 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center hover:bg-primary-600 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Platform</h4>
                    <ul class="space-y-4">
                        <li><a href="/tasks" wire:navigate class="hover:text-primary-400 transition-colors">Browse
                                Tasks</a></li>
                        <li><a href="/how-it-works" wire:navigate class="hover:text-primary-400 transition-colors">How
                                it Works</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Categories</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Support</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Trust & Safety</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Dispute Resolution</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Legal</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Terms of Service</a>
                        </li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-900 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm">
                    &copy; {{ date('Y') }} TaskBayan Inc. All rights reserved.
                </p>
                <div class="flex items-center gap-2 text-sm font-semibold text-slate-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary-500 animate-pulse"></span>
                    Built for the Bayan
                </div>
            </div>
        </div>
    </footer>

    {{-- GSAP Animations Initialization --}}
    <script>
        function initGSAP() {
            if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
            gsap.registerPlugin(ScrollTrigger);

            // Reset initial state for SPA navigation
            gsap.set(".gsap-hero, .gsap-reveal, .gsap-step, .gsap-carousel a", {
                clearProps: "all"
            });

            // Hero Entrance
            gsap.fromTo(".gsap-hero", {
                y: 40,
                opacity: 0
            }, {
                y: 0,
                opacity: 1,
                duration: 1.2,
                stagger: 0.15,
                ease: "power4.out",
                delay: 0.1
            });

            // Generic Reveal
            gsap.utils.toArray('.gsap-reveal').forEach(element => {
                gsap.fromTo(element, {
                    y: 40,
                    opacity: 0
                }, {
                    scrollTrigger: {
                        trigger: element,
                        start: "top 85%",
                    },
                    y: 0,
                    opacity: 1,
                    duration: 1,
                    ease: "power3.out"
                });
            });

            // Stagger Steps
            gsap.fromTo(".gsap-step", {
                y: 50,
                opacity: 0
            }, {
                scrollTrigger: {
                    trigger: ".gsap-step",
                    start: "top 80%",
                },
                y: 0,
                opacity: 1,
                duration: 0.8,
                stagger: 0.2,
                ease: "back.out(1.2)"
            });

            // Carousel Elements Reveal
            gsap.fromTo(".gsap-carousel a", {
                x: 50,
                opacity: 0
            }, {
                scrollTrigger: {
                    trigger: ".gsap-carousel",
                    start: "top 80%",
                },
                x: 0,
                opacity: 1,
                duration: 0.8,
                stagger: 0.1,
                ease: "power3.out"
            });
        }

        document.addEventListener('DOMContentLoaded', initGSAP);
        document.addEventListener('livewire:navigated', initGSAP);
    </script>
</body>

</html>
