<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 antialiased dark:bg-slate-950 font-sans selection:bg-emerald-500 selection:text-white">
        <div class="relative flex min-h-svh flex-col items-center justify-center p-4 sm:p-6 md:p-10 overflow-hidden">
            {{-- Ambient Background Glows (Emerald Green & Amber Orange matching TaskBayan logo) --}}
            <div class="absolute -top-32 -left-32 size-96 rounded-full bg-emerald-500/15 dark:bg-emerald-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 size-96 rounded-full bg-amber-500/15 dark:bg-amber-500/10 blur-3xl pointer-events-none"></div>

            <div class="flex w-full max-w-md flex-col gap-6 relative z-10">
                {{-- Clean Brand Header (Icon Only) --}}
                <a href="{{ route('home') }}" class="flex items-center justify-center group transition-transform duration-300 hover:scale-[1.05]" wire:navigate>
                    <img src="{{ asset('img/task-bayan-no-bg-icon.png') }}" alt="TaskBayan" class="size-16 object-contain drop-shadow-md group-hover:drop-shadow-xl transition-all" />
                </a>

                {{-- Auth Card Container --}}
                <div class="rounded-3xl border border-slate-200/80 dark:border-slate-800/80 bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl shadow-2xl shadow-slate-900/5 dark:shadow-slate-950/50 overflow-hidden">
                    <div class="p-6 sm:p-8 md:p-9">{{ $slot }}</div>
                </div>

                {{-- Footer Link back home --}}
                <div class="text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors" wire:navigate>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>{{ __('Back to homepage') }}</span>
                    </a>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
