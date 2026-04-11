<div class="flex flex-col gap-3">
    <!-- Google -->
    <a href="{{ route('oauth.redirect', 'google') }}"
        class="flex items-center justify-center gap-3 w-full px-4 py-2 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700  hover:bg-zinc-50 dark:hover:bg-zinc-800 transition text-sm font-medium">

        <!-- Google Icon -->
        <svg class="w-5 h-5" viewBox="0 0 48 48">
            <path fill="#EA4335"
                d="M24 9.5c3.54 0 6.7 1.22 9.2 3.6l6.9-6.9C35.9 2.7 30.4 0 24 0 14.6 0 6.4 5.4 2.7 13.3l8 6.2C12.4 13.2 17.8 9.5 24 9.5z" />
            <path fill="#4285F4"
                d="M46.5 24.5c0-1.6-.2-3.1-.5-4.5H24v9h12.7c-.6 3-2.4 5.5-4.9 7.2l7.6 5.9C43.9 37.4 46.5 31.6 46.5 24.5z" />
            <path fill="#FBBC05" d="M10.7 28.5c-1-3-1-6.2 0-9.2l-8-6.2C.9 16.3 0 20 0 24s.9 7.7 2.7 10.9l8-6.4z" />
            <path fill="#34A853"
                d="M24 48c6.4 0 11.9-2.1 15.9-5.7l-7.6-5.9c-2.1 1.4-4.8 2.2-8.3 2.2-6.2 0-11.6-3.7-13.3-9.4l-8 6.4C6.4 42.6 14.6 48 24 48z" />
        </svg>
        {{ __('Continue with Google') }}
    </a>

    <!-- Facebook -->
    <a href="{{ route('oauth.redirect', 'facebook') }}"
        class="flex items-center justify-center gap-3 w-full px-4 py-2 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700  hover:bg-zinc-50 dark:hover:bg-zinc-800 transition text-sm font-medium">

        <!-- Facebook Icon -->
        <svg class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9
                    1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12z" />
        </svg>
        {{ __('Continue with Facebook') }}
    </a>
</div>

<!-- Divider -->
<div class="flex items-center gap-4">
    <div class="flex-1 h-px bg-zinc-200 dark:bg-zinc-700"></div>
    <span class="text-xs text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
        {{ __('OR') }}
    </span>
    <div class="flex-1 h-px bg-zinc-200 dark:bg-zinc-700"></div>
</div>
