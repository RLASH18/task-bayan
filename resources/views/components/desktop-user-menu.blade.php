<flux:dropdown position="bottom" align="start">
    <flux:sidebar.profile
        :name="auth()->user()->name"
        :initials="auth()->user()->initials()"
        icon:trailing="chevrons-up-down"
        data-test="sidebar-menu-button"
        class="w-full rounded-xl hover:bg-slate-200/60 dark:hover:bg-slate-800/60 transition-colors p-2 [&_[data-flux-avatar]]:bg-gradient-to-br [&_[data-flux-avatar]]:from-emerald-500 [&_[data-flux-avatar]]:to-teal-700 [&_[data-flux-avatar]]:text-white [&_[data-flux-avatar]]:font-bold [&_[data-flux-avatar]]:ring-2 [&_[data-flux-avatar]]:ring-emerald-500/30"
    />

    <flux:menu class="w-64 p-2 shadow-2xl rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="flex items-center gap-3 px-2 py-2 text-start text-sm">
            <flux:avatar
                :name="auth()->user()->name"
                :initials="auth()->user()->initials()"
                class="size-9 bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold shadow-sm ring-2 ring-emerald-500/30"
            />
            <div class="grid flex-1 text-start text-sm leading-tight">
                <flux:heading class="truncate font-bold">{{ auth()->user()->name }}</flux:heading>
                <flux:text class="truncate text-xs opacity-75">{{ auth()->user()->email }}</flux:text>
                <span class="inline-block mt-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                    {{ auth()->user()->user_type->value }}
                </span>
            </div>
        </div>
        <flux:menu.separator />
        <flux:menu.radio.group>
            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate class="rounded-xl font-medium">
                {{ __('Settings') }}
            </flux:menu.item>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <flux:menu.item
                    as="button"
                    type="submit"
                    icon="arrow-right-start-on-rectangle"
                    class="w-full cursor-pointer rounded-xl font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30"
                    data-test="logout-button"
                >
                    {{ __('Log out') }}
                </flux:menu.item>
            </form>
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
