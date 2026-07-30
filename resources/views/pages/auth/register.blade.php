<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-5 sm:gap-6">
        {{-- Header --}}
        <div class="flex flex-col text-center space-y-1">
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Create an account') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium">
                {{ __('Enter your details below to get started on TaskBayan') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4">
            @csrf
            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Full Name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Juan Dela Cruz')"
                icon="user"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
                icon="envelope"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Create password')"
                viewable
                icon="key"
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Re-enter password')"
                viewable
                icon="shield-check"
            />

            <div class="pt-2">
                <flux:button type="submit" class="w-full !bg-emerald-600 hover:!bg-emerald-700 !text-white font-extrabold py-2.5 rounded-xl shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/40 active:scale-[0.99] transition-all cursor-pointer border-0" data-test="register-user-button">
                    {{ __('Create Account') }}
                </flux:button>
            </div>
        </form>

        <div class="pt-3 border-t border-slate-100 dark:border-slate-800/80 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" class="font-bold text-emerald-600 dark:text-emerald-400 hover:underline ml-1" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
