<nav x-data="{ mobileMenuOpen: false }" id="public-main-nav"
    class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-xl border-b border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <!-- Left: Logo -->
        <a href="/" class="flex items-center gap-2 group">
            <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan Logo"
                class="w-10 h-10 object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-300">
            <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white"
                style="font-family: 'Plus Jakarta Sans', sans-serif;">TaskBayan</span>
        </a>

        <!-- Desktop Right: Links & Auth -->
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
                <!-- Desktop Auth Buttons -->
                <div class="hidden lg:flex items-center gap-4">
                    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700"></div>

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
                            class="text-sm font-bold text-slate-700 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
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

            <!-- Mobile Hamburger Toggle Button -->
            <button id="mobile-nav-toggle" @click="mobileMenuOpen = !mobileMenuOpen"
                onclick="toggleTaskbayanMobileNav()" type="button"
                class="lg:hidden p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none transition-colors"
                aria-label="Toggle Mobile Navigation">
                <svg id="mobile-hamburger-icon" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="mobile-close-icon" class="w-7 h-7 hidden" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav-drawer" x-show="mobileMenuOpen" x-cloak @click.away="mobileMenuOpen = false"
        class="hidden lg:hidden bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl border-b border-slate-200 dark:border-slate-800 shadow-2xl px-6 py-6 transition-all duration-300">
        <div class="flex flex-col space-y-4 font-semibold text-slate-800 dark:text-slate-200">
            <a href="/#why-us" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                Why Us
            </a>
            <a href="/#categories" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                Categories
            </a>
            <a href="/#testimonials" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                Testimonials
            </a>
            <a href="/#faq" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                FAQ
            </a>
            <a href="/how-it-works" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors {{ request()->is('how-it-works*') ? 'text-primary-600 dark:text-primary-400 font-bold bg-primary-50 dark:bg-primary-950/50' : '' }}">
                How it Works
            </a>
            <a href="/tasks" onclick="toggleTaskbayanMobileNav(false)" @click="mobileMenuOpen = false"
                class="py-2.5 px-4 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors {{ request()->is('tasks*') ? 'text-primary-600 dark:text-primary-400 font-bold bg-primary-50 dark:bg-primary-950/50' : '' }}">
                Browse Tasks
            </a>

            @if (Route::has('login'))
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex flex-col gap-3">
                    @auth
                        @php
                            $dashboardRoute = auth()->user()->user_type->value . '.dashboard';
                        @endphp
                        <a href="{{ route($dashboardRoute) }}"
                            class="w-full py-3 text-center bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold rounded-xl text-base shadow-lg">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="w-full py-3 text-center border border-slate-300 dark:border-slate-700 font-bold text-slate-800 dark:text-slate-200 rounded-xl text-base hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="w-full py-3 text-center bg-primary-600 text-white font-bold rounded-xl text-base shadow-lg shadow-primary-500/30 hover:bg-primary-700 transition-colors">
                                Sign up
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleTaskbayanMobileNav(forceState) {
            const drawer = document.getElementById('mobile-nav-drawer');
            const hamburger = document.getElementById('mobile-hamburger-icon');
            const closeIcon = document.getElementById('mobile-close-icon');
            if (!drawer) return;

            const isCurrentlyHidden = drawer.classList.contains('hidden');
            const shouldShow = forceState !== undefined ? forceState : isCurrentlyHidden;

            if (shouldShow) {
                drawer.classList.remove('hidden');
                if (hamburger) hamburger.classList.add('hidden');
                if (closeIcon) closeIcon.classList.remove('hidden');
            } else {
                drawer.classList.add('hidden');
                if (hamburger) hamburger.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            }
        }
    </script>
</nav>
