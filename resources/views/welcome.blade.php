<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    @include('partials.public-head', ['title' => 'The Future of Freelancing'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-cursive {
            font-family: 'Caveat', cursive;
        }

        @keyframes marquee-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes marquee-right {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .animate-marquee-left {
            display: flex;
            width: fit-content;
            animation: marquee-left 40s linear infinite;
        }

        .animate-marquee-right {
            display: flex;
            width: fit-content;
            animation: marquee-right 40s linear infinite;
        }

        .animate-marquee-left:hover,
        .animate-marquee-right:hover {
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
    </style>
</head>

<body
    class="bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased overflow-x-hidden selection:bg-primary-500 selection:text-white">

    {{-- Navigation --}}
    <x-public-nav />

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden gradient-mesh min-h-screen flex items-center">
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
                    <form action="{{ route('tasks.index') }}" method="GET"
                        class="flex items-center bg-white dark:bg-slate-900 p-2 rounded-full shadow-2xl shadow-primary-900/10 border border-slate-200 dark:border-slate-800 focus-within:ring-4 focus-within:ring-primary-500/20 transition-all">
                        <svg class="w-6 h-6 text-slate-400 ml-4 hidden sm:block shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="What do you need done today?"
                            class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white px-4 py-3 placeholder:text-slate-400 text-lg outline-none">
                        <button type="submit"
                            class="bg-primary-600 text-white rounded-full px-8 py-3.5 text-base font-bold shadow-md hover:bg-primary-700 hover:shadow-lg transition-all hover:scale-105 shrink-0">
                            Search
                        </button>
                    </form>

                    @php
                        try {
                            $heroTrendingCategories = \App\Models\Category::where('is_active', true)->take(6)->get();
                        } catch (\Exception $e) {
                            $heroTrendingCategories = collect();
                        }

                        if ($heroTrendingCategories->isEmpty()) {
                            $heroTrendingCategories = collect([
                                (object) ['name' => 'Web Development', 'slug' => 'web-development'],
                                (object) ['name' => 'Graphic Design', 'slug' => 'graphic-design'],
                                (object) ['name' => 'Virtual Assistant', 'slug' => 'virtual-assistant'],
                                (object) ['name' => 'Digital Marketing', 'slug' => 'digital-marketing'],
                                (object) ['name' => 'Content Writing', 'slug' => 'content-writing'],
                                (object) ['name' => 'Video Editing', 'slug' => 'video-editing'],
                            ]);
                        }
                    @endphp

                    <div class="flex flex-wrap items-center justify-center gap-2.5 mt-6 text-sm font-medium">
                        <span class="text-slate-500 dark:text-slate-400 font-semibold">Trending Categories:</span>
                        @foreach ($heroTrendingCategories as $cat)
                            <a href="{{ route('tasks.index', ['category' => [$cat->slug]]) }}"
                                class="px-3.5 py-1.5 rounded-full glass-card hover:border-primary-500 hover:text-primary-600 dark:hover:text-primary-400 transition-all hover:scale-105 shadow-sm">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Expanded Why Choose TaskBayan (Platform Benefits) --}}
    <section id="why-us"
        class="py-32 bg-slate-50 dark:bg-slate-900 relative border-t border-slate-200/60 dark:border-slate-800/60">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20 gsap-reveal">
                <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">
                    Bakit piliin ang <span
                        class="font-cursive text-primary-500 text-5xl md:text-6xl -ml-1">TaskBayan</span>?
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed">
                    Empowering Pinoy employers and freelancers with high-trust escrow security, instant local payouts,
                    and seamless collaboration.
                </p>
            </div>

            {{-- 6 Pillar Cards Grid --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 gsap-reveal mb-20">
                {{-- Benefit 1 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">100% Protected Escrow
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        Payments are securely deposited in escrow when starting a contract. Funds are released only
                        after you review and approve the completed output.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-emerald-600 dark:text-emerald-400">
                        Zero Financial Risk For Clients
                    </span>
                </div>

                {{-- Benefit 2 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Instant Local Payouts
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        No foreign wire delays or high transfer fees. Deposit and withdraw directly via GCash, Maya,
                        BDO, BPI, UnionBank, or Metrobank.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-amber-600 dark:text-amber-400">
                        GCash &bull; Maya &bull; Local PH Bank Transfer
                    </span>
                </div>

                {{-- Benefit 3 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-purple-950 text-purple-600 dark:text-purple-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Verified Pinoy Talent
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        Connect with verified Filipino freelancers across all 82 provinces. Experienced in Tagalog &
                        English bilingual communication.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-purple-600 dark:text-purple-400">
                        Nationwide Philippines Reach
                    </span>
                </div>

                {{-- Benefit 4 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Live Direct Messaging
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        Chat directly with applicants, attach design files, request quick edits, and stay synchronized
                        without leaving the platform.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-blue-600 dark:text-blue-400">
                        Real-Time File Sharing & Direct Chat
                    </span>
                </div>

                {{-- Benefit 5 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-pink-50 dark:bg-pink-950 text-pink-600 dark:text-pink-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-pink-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Zero Membership Fees
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        No monthly subscription required to post job listings or apply to tasks. Keep 100% of earnings
                        as a freelancer.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-pink-600 dark:text-pink-400">
                        Free Registration & Task Posting
                    </span>
                </div>

                {{-- Benefit 6 --}}
                <div
                    class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 rounded-2xl bg-cyan-50 dark:bg-cyan-950 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-cyan-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 dark:text-white mb-3">Fair Dispute
                        Mediation</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">
                        Our dedicated Filipino customer support team mediates fairly if any project requirements are
                        contested.
                    </p>
                    <span class="inline-flex items-center text-xs font-bold text-cyan-600 dark:text-cyan-400">
                        24/7 Dedicated Support & Mediation
                    </span>
                </div>
            </div>

            {{-- Feature Showcase Banner: TaskBayan vs Traditional Hiring (Clean Professional Dark Theme) --}}
            <div
                class="bg-gradient-to-br from-slate-900 via-slate-950 to-black text-white rounded-[2.5rem] p-8 md:p-14 border border-slate-800/80 relative overflow-hidden gsap-reveal shadow-2xl">
                <div
                    class="absolute -top-24 -right-24 w-96 h-96 bg-primary-600/15 rounded-full blur-[100px] pointer-events-none">
                </div>
                <div class="relative z-10">
                    <div class="max-w-2xl mb-10">
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-primary-500/10 text-primary-400 text-xs font-bold border border-primary-500/20 mb-4">
                            Platform Comparison
                        </div>
                        <h3 class="font-heading text-3xl md:text-4xl font-extrabold mb-3 text-white">TaskBayan vs.
                            Traditional Hiring</h3>
                        <p class="text-slate-400 text-base">Why businesses across Manila, Cebu, and Davao choose
                            TaskBayan.</p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div
                            class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-emerald-500/40 transition-colors">
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest block mb-2">Time
                                To Hire</span>
                            <p class="text-2xl font-extrabold text-white mb-1">Under 2 Hours</p>
                            <p class="text-xs text-slate-400">vs 2-3 weeks traditional agency search</p>
                        </div>
                        <div
                            class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-amber-500/40 transition-colors">
                            <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Payment
                                Protection</span>
                            <p class="text-2xl font-extrabold text-white mb-1">100% Neutral Escrow</p>
                            <p class="text-xs text-slate-400">vs risky upfront bank deposits</p>
                        </div>
                        <div
                            class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-purple-500/40 transition-colors">
                            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Local
                                Withdrawals</span>
                            <p class="text-2xl font-extrabold text-white mb-1">GCash & Maya</p>
                            <p class="text-xs text-slate-400">vs expensive international wire fees</p>
                        </div>
                        <div
                            class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-cyan-500/40 transition-colors">
                            <span
                                class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Communication</span>
                            <p class="text-2xl font-extrabold text-white mb-1">Tagalog & English</p>
                            <p class="text-xs text-slate-400">vs language barrier delays</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- How it Works Section --}}
    <section id="how-it-works"
        class="py-32 bg-white dark:bg-slate-950 border-t border-slate-200/60 dark:border-slate-800/60 relative">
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
                    class="gsap-step relative bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-950 border-4 border-slate-100 dark:border-slate-900 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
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
                    class="gsap-step relative bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-950 border-4 border-slate-100 dark:border-slate-900 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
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
                    class="gsap-step relative bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div
                        class="w-16 h-16 bg-white dark:bg-slate-950 border-4 border-slate-100 dark:border-slate-900 shadow-lg rounded-full flex items-center justify-center mb-8 mx-auto relative z-10 text-2xl font-heading font-black text-slate-300 group-hover:text-primary-500 group-hover:border-primary-100 dark:group-hover:border-primary-900 transition-colors">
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

            {{-- Link Button to How It Works page --}}
            <div class="mt-14 text-center gsap-reveal">
                <a href="{{ route('how-it-works') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-lg shadow-emerald-600/20 hover:scale-105 transition-all text-base">
                    <span>Explore Full How It Works Guide</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Carousel of Categories --}}
    <section id="categories"
        class="py-32 bg-slate-50 dark:bg-slate-900 overflow-hidden border-t border-slate-200/60 dark:border-slate-800/60">
        <div class="max-w-7xl mx-auto px-6 mb-16 flex items-end justify-between gsap-reveal">
            <div>
                <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
                    Explore <span class="font-cursive text-primary-500 text-5xl md:text-6xl -ml-1">Categories</span>
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg">Get inspired by thousands of professional
                    services.</p>
            </div>
            <a href="{{ route('tasks.index') }}"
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
                            'slug' => 'web-development',
                        ],
                        [
                            'icon' =>
                                'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                            'name' => 'Graphic Design',
                            'count' => '845 tasks',
                            'color' => 'bg-pink-50 text-pink-600 dark:bg-pink-900/30 dark:text-pink-400',
                            'slug' => 'graphic-design',
                        ],
                        [
                            'icon' =>
                                'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
                            'name' => 'Digital Marketing',
                            'count' => '654 tasks',
                            'color' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
                            'slug' => 'digital-marketing',
                        ],
                        [
                            'icon' =>
                                'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                            'name' => 'Content Writing',
                            'count' => '932 tasks',
                            'color' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400',
                            'slug' => 'content-writing',
                        ],
                        [
                            'icon' =>
                                'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
                            'name' => 'Video Editing',
                            'count' => '412 tasks',
                            'color' => 'bg-purple-50 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400',
                            'slug' => 'video-editing',
                        ],
                        [
                            'icon' =>
                                'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
                            'name' => 'Virtual Assistant',
                            'count' => '521 tasks',
                            'color' => 'bg-orange-50 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400',
                            'slug' => 'virtual-assistant',
                        ],
                    ];
                @endphp

                @foreach ($categories as $cat)
                    <a href="{{ route('tasks.index', ['category' => [$cat['slug']]]) }}"
                        class="snap-start shrink-0 w-72 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-primary-900/10 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group block">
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

    {{-- Dual-Row Automatic Infinite Testimonials Carousel --}}
    <section id="testimonials"
        class="py-32 bg-white dark:bg-slate-950 border-t border-slate-200/60 dark:border-slate-800/60 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 mb-16 text-center gsap-reveal">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 text-xs font-black tracking-widest uppercase mb-4">
                Real Stories from Real People
            </div>
            <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
                Loved by <span class="font-cursive text-primary-500 text-5xl md:text-6xl -ml-1">Bayanis</span> across
                the Philippines
            </h2>
            <p class="text-slate-600 dark:text-slate-400 text-lg max-w-2xl mx-auto">
                Hear from business owners and talented freelancers who build their future on TaskBayan.
            </p>
        </div>

        {{-- Gradient edge masks for smooth fading --}}
        <div
            class="pointer-events-none absolute left-0 top-32 bottom-0 w-20 md:w-40 bg-gradient-to-r from-white dark:from-slate-950 to-transparent z-20">
        </div>
        <div
            class="pointer-events-none absolute right-0 top-32 bottom-0 w-20 md:w-40 bg-gradient-to-l from-white dark:from-slate-950 to-transparent z-20">
        </div>

        <div class="space-y-6">
            {{-- Row 1: Going Left --}}
            <div class="overflow-hidden">
                <div class="animate-marquee-left gap-6 px-4">
                    @php
                        $row1Testimonials = [
                            [
                                'quote' =>
                                    'TaskBayan helped me hire a video editor within 2 hours! The escrow payment gave me total peace of mind throughout the project.',
                                'name' => 'Maria Reyes',
                                'role' => 'E-Commerce Store Owner • Manila',
                                'initials' => 'MR',
                                'color' => 'bg-emerald-600',
                            ],
                            [
                                'quote' =>
                                    'As a freelance web developer in Cebu, I\'ve earned over ₱120k on TaskBayan. Payouts directly to GCash are fast and hassle-free!',
                                'name' => 'Juan Santos',
                                'role' => 'Full-Stack Developer • Cebu',
                                'initials' => 'JS',
                                'color' => 'bg-amber-500',
                            ],
                            [
                                'quote' =>
                                    'The platform interface is modern and intuitive. Finding qualified VAs for our digital agency in Davao was completely seamless.',
                                'name' => 'Angela Cruz',
                                'role' => 'Agency Lead • Davao',
                                'initials' => 'AC',
                                'color' => 'bg-purple-600',
                            ],
                            [
                                'quote' =>
                                    'I posted a Tagalog voiceover job and received 5 great proposals within 30 minutes. Super impreshib sa bilis at ganda ng results!',
                                'name' => 'Dave Lim',
                                'role' => 'Content Creator • Quezon City',
                                'initials' => 'DL',
                                'color' => 'bg-blue-600',
                            ],
                        ];
                    @endphp

                    @foreach (array_merge($row1Testimonials, $row1Testimonials) as $item)
                        <div
                            class="shrink-0 w-80 sm:w-[24rem] bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between hover:shadow-xl hover:border-emerald-500/50 transition-all">
                            <div>
                                <div class="flex items-center gap-1 text-amber-400 mb-5">
                                    @for ($i = 0; $i < 5; $i++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed mb-6">
                                    "{{ $item['quote'] }}"
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 pt-5 border-t border-slate-200/80 dark:border-slate-800">
                                <div
                                    class="w-11 h-11 rounded-full {{ $item['color'] }} text-white font-black flex items-center justify-center text-sm shadow-md">
                                    {{ $item['initials'] }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $item['name'] }}
                                    </h4>
                                    <p class="text-xs text-slate-500">{{ $item['role'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Row 2: Going Right --}}
            <div class="overflow-hidden">
                <div class="animate-marquee-right gap-6 px-4">
                    @php
                        $row2Testimonials = [
                            [
                                'quote' =>
                                    'Being able to set my own rate and get paid directly to Maya gave me the flexibility I needed as a full-time student and VA.',
                                'name' => 'Katrina Perez',
                                'role' => 'Virtual Assistant • Iloilo City',
                                'initials' => 'KP',
                                'color' => 'bg-pink-600',
                            ],
                            [
                                'quote' =>
                                    'The built-in chat and task updates make project management effortless. Definitely the best Pinoy freelance marketplace!',
                                'name' => 'Ramon Garcia',
                                'role' => 'Brand Designer • Cagayan de Oro',
                                'initials' => 'RG',
                                'color' => 'bg-orange-600',
                            ],
                            [
                                'quote' =>
                                    'TaskBayan has been a game-changer for our Pasig agency. We hired 3 full-time graphics editors with zero hiring overhead!',
                                'name' => 'Bianca Tan',
                                'role' => 'Social Media Manager • Pasig City',
                                'initials' => 'BT',
                                'color' => 'bg-cyan-600',
                            ],
                            [
                                'quote' =>
                                    'I love how secure the escrow system is. I deliver my designs, client approves, and money lands straight in my BDO account.',
                                'name' => 'Joseph Mendoza',
                                'role' => 'UI/UX Designer • Baguio City',
                                'initials' => 'JM',
                                'color' => 'bg-indigo-600',
                            ],
                        ];
                    @endphp

                    @foreach (array_merge($row2Testimonials, $row2Testimonials) as $item)
                        <div
                            class="shrink-0 w-80 sm:w-[24rem] bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between hover:shadow-xl hover:border-emerald-500/50 transition-all">
                            <div>
                                <div class="flex items-center gap-1 text-amber-400 mb-5">
                                    @for ($i = 0; $i < 5; $i++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed mb-6">
                                    "{{ $item['quote'] }}"
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 pt-5 border-t border-slate-200/80 dark:border-slate-800">
                                <div
                                    class="w-11 h-11 rounded-full {{ $item['color'] }} text-white font-black flex items-center justify-center text-sm shadow-md">
                                    {{ $item['initials'] }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $item['name'] }}
                                    </h4>
                                    <p class="text-xs text-slate-500">{{ $item['role'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- FAQs Accordion Section --}}
    <section id="faq"
        class="py-32 bg-slate-50 dark:bg-slate-900 border-t border-slate-200/60 dark:border-slate-800/60 relative">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 gsap-reveal">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4 text-slate-900 dark:text-white font-heading">
                    Frequently Asked Questions</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400">Everything you need to know about TaskBayan
                    platform security, escrow, and payments.</p>
            </div>

            <div class="space-y-4 gsap-reveal">
                <!-- FAQ 1 -->
                <details
                    class="group bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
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
                    class="group bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                    <summary
                        class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                        <span>Are there any hidden fees for freelancers?</span>
                        <span class="transition-transform duration-300 group-open:-rotate-180">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                        <p>Posting tasks and applying to jobs is completely free! Freelancers keep 100% of their
                            earnings. Only standard payment gateway processing fees apply when customers fund a project.
                        </p>
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details
                    class="group bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
                    <summary
                        class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-6 font-bold text-xl text-slate-900 dark:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-2xl">
                        <span>How do I get paid as a freelancer in the Philippines?</span>
                        <span class="transition-transform duration-300 group-open:-rotate-180">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="px-6 pb-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                        <p>You can seamlessly withdraw your earnings directly to your GCash, Maya, or any local
                            Philippine bank account (BDO, BPI, UnionBank, Metrobank) with fast processing times.</p>
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details
                    class="group bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm transition-all hover:shadow-md">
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
                            revisions. If an agreement cannot be reached, our mediation team steps in to assist based on
                            the original contract terms.</p>
                    </div>
                </details>
            </div>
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
                <a href="{{ route('register') }}"
                    class="w-full sm:w-auto rounded-full px-10 py-5 text-lg font-bold bg-white text-slate-900 hover:bg-primary-50 hover:scale-105 transition-all shadow-xl shadow-white/10 text-center">
                    Create an Account
                </a>
                <a href="{{ route('how-it-works') }}"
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
                    <a href="/" class="flex items-center gap-2 mb-6 group">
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
                        <li><a href="{{ route('tasks.index') }}"
                                class="hover:text-primary-400 transition-colors">Browse
                                Tasks</a></li>
                        <li><a href="{{ route('how-it-works') }}"
                                class="hover:text-primary-400 transition-colors">How
                                it Works</a></li>
                        <li><a href="/#categories" class="hover:text-primary-400 transition-colors">Categories</a>
                        </li>
                        <li><a href="/#why-us" class="hover:text-primary-400 transition-colors">Why Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Support</h4>
                    <ul class="space-y-4">
                        <li><a href="/#testimonials" class="hover:text-primary-400 transition-colors">Testimonials</a>
                        </li>
                        <li><a href="/#faq" class="hover:text-primary-400 transition-colors">Help & FAQ</a></li>
                        <li><a href="/#why-us" class="hover:text-primary-400 transition-colors">Trust & Safety</a>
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
