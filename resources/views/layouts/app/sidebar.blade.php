<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-100 dark:bg-slate-950 font-sans antialiased selection:bg-emerald-500 selection:text-white">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200/80 bg-slate-50/95 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-900/95 transition-all duration-300">
            {{-- Sidebar Header / Brand --}}
            <flux:sidebar.header class="px-4 py-5 border-b border-slate-200/60 dark:border-slate-800/60 flex items-center justify-between gap-3">
                <a href="{{ route(auth()->user()->user_type->value . '.dashboard') }}" wire:navigate class="flex items-center gap-3 group focus:outline-none">
                    <div class="relative flex aspect-square size-10 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 shadow-md p-1 group-hover:scale-105 transition-all duration-300">
                        <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan" class="size-8 object-contain" />
                    </div>
                    <div class="flex flex-col text-start">
                        <div class="flex items-center gap-1.5">
                            <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white">
                                TaskBayan
                            </span>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase text-emerald-600 dark:text-emerald-400">
                            {{ auth()->user()->user_type->value === 'client' ? __('Client Portal') : __('Freelancer Hub') }}
                        </span>
                    </div>
                </a>
                <flux:sidebar.collapse class="lg:hidden text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white" />
            </flux:sidebar.header>

            {{-- Sidebar Navigation --}}
            <flux:sidebar.nav class="px-2 py-3 space-y-6">
                <flux:sidebar.group :heading="__('Main Navigation')" class="grid gap-1">
                    <flux:sidebar.item 
                        icon="home" 
                        :href="route(auth()->user()->user_type->value . '.dashboard')" 
                        :current="request()->routeIs(auth()->user()->user_type->value . '.dashboard')" 
                        wire:navigate
                        class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    @if (auth()->user()->user_type === \App\Enums\UserType::Client)
                        <flux:sidebar.item 
                            icon="briefcase" 
                            :href="route('client.tasks.index')" 
                            :current="request()->routeIs('client.tasks.*')" 
                            wire:navigate
                            class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                            {{ __('My Tasks') }}
                        </flux:sidebar.item>
                    @endif

                    @if (auth()->user()->user_type === \App\Enums\UserType::Freelancer)
                        <flux:sidebar.item 
                            icon="magnifying-glass" 
                            :href="route('freelancer.tasks.index')" 
                            :current="request()->routeIs('freelancer.tasks.*')" 
                            wire:navigate
                            class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                            {{ __('Browse Tasks') }}
                        </flux:sidebar.item>
                    @endif

                    <flux:sidebar.item 
                        icon="chat-bubble-left-right" 
                        :href="route(auth()->user()->user_type->value . '.messages.index')" 
                        :current="request()->routeIs('*.messages.*')" 
                        wire:navigate
                        class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                        <div class="flex items-center justify-between w-full">
                            <span>{{ __('Messages') }}</span>
                            @php
                                $unreadTotal = app(\App\Repositories\Contracts\ConversationRepositoryInterface::class)->getTotalUnreadCount(auth()->id());
                            @endphp
                            @if ($unreadTotal > 0)
                                <span class="px-2 py-0.5 text-[10px] font-black rounded-full bg-emerald-600 text-white shadow-xs">
                                    {{ $unreadTotal }}
                                </span>
                            @endif
                        </div>
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @if (auth()->user()->user_type === \App\Enums\UserType::Client)
                    <flux:sidebar.group :heading="__('Workplace')" class="grid gap-1">
                        <flux:sidebar.item 
                            icon="arrow-up-tray" 
                            :href="route('client.deliverables.index')" 
                            :current="request()->routeIs('client.deliverables.*')" 
                            wire:navigate
                            class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                            {{ __('Deliverables') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->user_type === \App\Enums\UserType::Freelancer)
                    <flux:sidebar.group :heading="__('Workplace')" class="grid gap-1">
                        <flux:sidebar.item 
                            icon="document-text" 
                            :href="route('freelancer.applications.index')" 
                            :current="request()->routeIs('freelancer.applications.*')" 
                            wire:navigate
                            class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                            {{ __('My Applications') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item 
                            icon="clipboard-document-check" 
                            :href="route('freelancer.jobs.index')" 
                            :current="request()->routeIs('freelancer.jobs.*')" 
                            wire:navigate
                            class="rounded-xl font-semibold transition-all duration-200 data-[current]:bg-emerald-500/10 data-[current]:text-emerald-600 dark:data-[current]:bg-emerald-500/15 dark:data-[current]:text-emerald-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/50">
                            {{ __('Active Jobs') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            {{-- Footer User Profile Section --}}
            <div class="p-3 border-t border-slate-200/60 dark:border-slate-800/60">
                <x-desktop-user-menu class="hidden lg:block w-full" :name="auth()->user()->name" />
            </div>
        </flux:sidebar>

        <!-- Mobile Header Navigation -->
        <flux:header class="lg:hidden border-b border-slate-200 dark:border-slate-800 bg-slate-50/90 dark:bg-slate-900/90 backdrop-blur-md px-4 py-3">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route(auth()->user()->user_type->value . '.dashboard') }}" wire:navigate class="flex items-center gap-2">
                <div class="flex size-7 items-center justify-center rounded-lg bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 p-0.5 shadow-xs">
                    <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan" class="size-5 object-contain" />
                </div>
                <span class="font-extrabold text-sm tracking-tight text-slate-900 dark:text-white">TaskBayan</span>
            </a>

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                    class="[&_[data-flux-avatar]]:bg-gradient-to-br [&_[data-flux-avatar]]:from-emerald-500 [&_[data-flux-avatar]]:to-teal-700 [&_[data-flux-avatar]]:text-white [&_[data-flux-avatar]]:font-bold [&_[data-flux-avatar]]:ring-2 [&_[data-flux-avatar]]:ring-emerald-500/30"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-3 px-2 py-2 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                    class="size-9 bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold shadow-sm ring-2 ring-emerald-500/30"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate font-bold">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate text-xs opacity-75">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer text-red-600 dark:text-red-400"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
