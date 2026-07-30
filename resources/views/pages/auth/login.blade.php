<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-5 sm:gap-6">
        {{-- Header --}}
        <div class="flex flex-col text-center space-y-1">
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Welcome back!') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium">
                {{ __('Enter your email and password below to log in') }}
            </p>
        </div>

        <x-social-buttons />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4 sm:gap-5">
            @csrf

            <!-- Email Address -->
            <div>
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                    icon="envelope"
                />
            </div>

            <!-- Password -->
            <div class="relative space-y-1">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                    icon="key"
                />

                @if (Route::has('password.request'))
                    <div class="flex justify-end pt-0.5">
                        <flux:link class="text-xs font-bold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400" :href="route('password.request')" wire:navigate>
                            {{ __('Forgot your password?') }}
                        </flux:link>
                    </div>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="pt-0.5">
                <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />
            </div>

            <div class="pt-1">
                <flux:button type="submit" class="w-full !bg-emerald-600 hover:!bg-emerald-700 !text-white font-extrabold py-2.5 rounded-xl shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/40 active:scale-[0.99] transition-all cursor-pointer border-0" data-test="login-button">
                    {{ __('Log in to Account') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800/80 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link :href="route('register')" class="font-bold text-emerald-600 dark:text-emerald-400 hover:underline ml-1" wire:navigate>{{ __('Sign up for free') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
