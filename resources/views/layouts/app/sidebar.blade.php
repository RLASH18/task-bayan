<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route(auth()->user()->user_type->value . '.dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route(auth()->user()->user_type->value . '.dashboard')" :current="request()->routeIs(auth()->user()->user_type->value . '.dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    @if (auth()->user()->user_type === \App\Enums\UserType::Customer)
                        <flux:sidebar.item icon="briefcase" :href="route('customer.tasks.index')" :current="request()->routeIs('customer.tasks.*')" wire:navigate>
                            {{ __('My Tasks') }}
                        </flux:sidebar.item>
                    @endif

                    @if (auth()->user()->user_type === \App\Enums\UserType::Freelancer)
                        <flux:sidebar.item icon="magnifying-glass" :href="route('freelancer.tasks.index')" :current="request()->routeIs('freelancer.tasks.*')" wire:navigate>
                            {{ __('Browse Tasks') }}
                        </flux:sidebar.item>
                    @endif

                    @if (auth()->user()->user_type === \App\Enums\UserType::Freelancer)
                        <flux:sidebar.item icon="document-text" :href="route('freelancer.applications.index')" :current="request()->routeIs('freelancer.applications.*')" wire:navigate>
                            {{ __('My Applications') }}
                        </flux:sidebar.item>
                    @endif

                    @if (auth()->user()->user_type === \App\Enums\UserType::Freelancer)
                        <flux:sidebar.item icon="clipboard-document-check" :href="route('freelancer.jobs.index')" :current="request()->routeIs('freelancer.jobs.*')" wire:navigate>
                            {{ __('My Jobs') }}
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                {{--  --}}
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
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
                            class="w-full cursor-pointer"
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
