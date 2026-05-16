<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>How it Works - {{ config('app.name', 'TaskBayan') }}</title>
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
    class="bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased selection:bg-primary-500 selection:text-white pt-20">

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
                        class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                        Browse Tasks
                        <span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="/how-it-works" wire:navigate
                        class="text-primary-600 dark:text-primary-400 transition-colors relative group">
                        How it Works
                        <span
                            class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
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

    {{-- For Customers Section --}}
    <section class="max-w-7xl mx-auto px-6 py-24 grid lg:grid-cols-2 gap-16 items-center">
        <!-- Left: Content -->
        <div>
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-black tracking-widest uppercase mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                For Customers
            </div>

            <h2 class="text-4xl md:text-5xl font-extrabold mb-12 text-slate-900 dark:text-white leading-tight"
                style="font-family: 'Plus Jakarta Sans', sans-serif;">
                Find the perfect freelancer for your next big project.
            </h2>

            <div class="space-y-8">
                <!-- Step 1 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Post a detailed task</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Provide details, set your budget
                            and deadline. Our AI ensures all posts meet platform standards instantly.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Choose Freelancers</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Review proposals, check
                            portfolios, and chat with applicants. Hire the best fit for your project.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Collaborate seamlessly</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Secure the contract and chat
                            directly with your hired freelancer in our real-time messaging system.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Approve & Complete</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Review the final deliverables.
                            Once you're fully satisfied, approve the work and leave a review for your freelancer.</p>
                    </div>
                </div>
            </div>

            <a href="/register" wire:navigate
                class="mt-10 inline-block px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition-colors shadow-lg shadow-emerald-500/30">
                Post a Task Now
            </a>
        </div>

        <!-- Right: Abstract UI Mockup -->
        <div class="relative mt-12 lg:mt-0 lg:ml-8">
            <div
                class="absolute inset-0 bg-emerald-100 dark:bg-emerald-900/40 rounded-3xl transform translate-x-6 translate-y-6 -rotate-2">
            </div>
            <div
                class="relative bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-2xl rounded-3xl p-8 sm:p-12 w-full mx-auto z-10">
                <!-- Mockup Header -->
                <div class="flex items-center gap-2 mb-10">
                    <div class="w-3.5 h-3.5 rounded-full bg-red-400"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-amber-400"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-emerald-400"></div>
                    <div class="ml-4 h-5 w-full bg-slate-50 dark:bg-slate-800 rounded-md"></div>
                </div>
                <!-- Mockup Body Lines -->
                <div class="space-y-5">
                    <div class="h-6 w-3/4 bg-slate-200 dark:bg-slate-700 rounded-md mb-2"></div>
                    <div class="h-4 w-full bg-slate-100 dark:bg-slate-800 rounded-md"></div>
                    <div class="h-4 w-11/12 bg-slate-100 dark:bg-slate-800 rounded-md"></div>
                    <div class="h-4 w-4/5 bg-slate-100 dark:bg-slate-800 rounded-md"></div>
                </div>
                <!-- Mockup Buttons -->
                <div class="flex gap-4 mt-10">
                    <div class="h-12 w-28 bg-emerald-100 dark:bg-emerald-900/50 rounded-xl"></div>
                    <div class="h-12 w-28 bg-emerald-100 dark:bg-emerald-900/50 rounded-xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- For Freelancers Section --}}
    <section class="max-w-7xl mx-auto px-6 py-24 grid lg:grid-cols-2 gap-16 items-center">
        <!-- Left: Abstract UI Mockup (Reversed for layout) -->
        <div class="relative order-2 lg:order-1 mt-12 lg:mt-0 lg:mr-8">
            <div
                class="absolute inset-0 bg-amber-100 dark:bg-amber-900/40 rounded-3xl transform -translate-x-6 translate-y-4 rotate-2">
            </div>
            <div
                class="relative bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-2xl rounded-3xl p-8 sm:p-12 w-full mx-auto z-10">
                <!-- Mockup Profile -->
                <div class="flex items-center gap-6 mb-10">
                    <div class="w-16 h-16 rounded-full bg-slate-200 dark:bg-slate-700"></div>
                    <div class="space-y-3">
                        <div class="h-5 w-32 bg-slate-200 dark:bg-slate-700 rounded-md"></div>
                        <div class="h-4 w-20 bg-amber-200 dark:bg-amber-900/50 rounded-md"></div>
                    </div>
                </div>
                <div class="h-px w-full bg-slate-100 dark:bg-slate-800 mb-8"></div>
                <!-- Mockup Task Items -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="h-4 w-2/3 bg-slate-100 dark:bg-slate-800 rounded-md"></div>
                        <div class="h-6 w-12 bg-emerald-100 dark:bg-emerald-900/50 rounded-full"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="h-4 w-1/2 bg-slate-100 dark:bg-slate-800 rounded-md"></div>
                        <div class="h-6 w-12 bg-emerald-100 dark:bg-emerald-900/50 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Content -->
        <div class="order-1 lg:order-2">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-xs font-black tracking-widest uppercase mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                For Freelancers
            </div>

            <h2 class="text-4xl md:text-5xl font-extrabold mb-12 text-slate-900 dark:text-white leading-tight"
                style="font-family: 'Plus Jakarta Sans', sans-serif;">
                Build your business and find rewarding work on your terms.
            </h2>

            <div class="space-y-8">
                <!-- Step 1 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Create a standout profile
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Set your professional roles and
                            skills. Build your portfolio to attract top clients.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Find the right tasks</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Browse available tasks or let our
                            Smart Feed algorithm recommend tasks based on your interactions.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Submit winning proposals</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Write tailored cover letters, set
                            your rates, and chat with customers in real-time to secure the job.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex gap-5">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Deliver & Grow</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Submit your high-quality work,
                            receive positive ratings, and build a strong reputation to win even more clients.</p>
                    </div>
                </div>
            </div>

            <a href="/register" wire:navigate
                class="mt-10 inline-block px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition-colors shadow-lg shadow-emerald-500/30">
                Complete Profile
            </a>
        </div>
    </section>

    {{-- FAQs Section --}}
    <section class="max-w-4xl mx-auto px-6 py-24 pb-32">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold mb-4 text-slate-900 dark:text-white"
                style="font-family: 'Plus Jakarta Sans', sans-serif;">Frequently Asked Questions</h2>
            <p class="text-xl text-slate-600 dark:text-slate-400">Everything you need to know about using TaskBayan.
            </p>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <details
                class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                <summary
                    class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                    <span>How does the escrow system work?</span>
                    <span class="transition-transform duration-300 group-open:-rotate-180">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <p>When a contract starts, the customer deposits funds into an escrow account. These funds are
                        securely held and only released to the freelancer once the agreed-upon work is approved,
                        protecting both parties.</p>
                </div>
            </details>

            <!-- FAQ 2 -->
            <details
                class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                <summary
                    class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                    <span>Are there any fees?</span>
                    <span class="transition-transform duration-300 group-open:-rotate-180">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <p>Posting tasks and applying to jobs is completely free! Freelancers keep 100% of their earnings.
                        Only standard payment gateway processing fees apply when customers fund a project.</p>
                </div>
            </details>

            <!-- FAQ 3 -->
            <details
                class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                <summary
                    class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                    <span>How do I know a freelancer is qualified?</span>
                    <span class="transition-transform duration-300 group-open:-rotate-180">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <p>We use a combination of automated skill tests, portfolio reviews, and identity verification.
                        Plus, client reviews and job success scores provide transparent history on past performance.</p>
                </div>
            </details>

            <!-- FAQ 4 -->
            <details
                class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                <summary
                    class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                    <span>What if I am not satisfied with the work?</span>
                    <span class="transition-transform duration-300 group-open:-rotate-180">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <p>We have a built-in dispute resolution process. If requirements aren't met, you can request
                        revisions. If an agreement cannot be reached, our mediation team steps in to assist based on the
                        original contract terms.</p>
                </div>
            </details>
        </div>
    </section>

</body>

</html>
