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
            <div class="hidden lg:flex items-center gap-7 text-sm font-medium text-slate-600 dark:text-slate-300">
                <a href="/#why-us"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                    Why Us
                    <span
                        class="absolute -bottom-1 left-0 w-0 group-hover:w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
                <a href="/#categories"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                    Categories
                    <span
                        class="absolute -bottom-1 left-0 w-0 group-hover:w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
                <a href="/#testimonials"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                    Testimonials
                    <span
                        class="absolute -bottom-1 left-0 w-0 group-hover:w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
                <a href="/#faq"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors relative group">
                    FAQ
                    <span
                        class="absolute -bottom-1 left-0 w-0 group-hover:w-full h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
                <a href="/how-it-works"
                    class="{{ request()->is('how-it-works*') ? 'text-primary-600 dark:text-primary-400 font-bold' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors relative group">
                    How it Works
                    <span
                        class="absolute -bottom-1 left-0 {{ request()->is('how-it-works*') ? 'w-full' : 'w-0 group-hover:w-full' }} h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
                <a href="/tasks"
                    class="{{ request()->is('tasks*') ? 'text-primary-600 dark:text-primary-400 font-bold' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors relative group">
                    Browse Tasks
                    <span
                        class="absolute -bottom-1 left-0 {{ request()->is('tasks*') ? 'w-full' : 'w-0 group-hover:w-full' }} h-0.5 bg-primary-500 transition-all duration-300"></span>
                </a>
            </div>

            @if (Route::has('login'))
                <!-- Divider -->
                <div class="hidden lg:block w-px h-6 bg-slate-200 dark:bg-slate-700"></div>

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
