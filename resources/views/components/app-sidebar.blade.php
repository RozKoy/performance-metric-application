@php
    $user = auth()->user();
    $showManagement = $user->can(\App\Support\Permissions::UNITS_VIEW) || $user->can(\App\Support\Permissions::UNIT_LEVELS_VIEW) || $user->can(\App\Support\Permissions::USERS_VIEW) || $user->can(\App\Support\Permissions::ROLES_VIEW);
@endphp

<aside aria-label="{{ __('word.navigation') }}" {{ $attributes->class(['bg-background fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r transition-transform duration-200 lg:translate-x-0']) }} :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex h-16 items-center justify-between border-b px-4 lg:hidden">
        <x-brand />

        <x-ui.button @click="sidebarOpen = false" :aria-label="__('word.close')" variant="ghost" size="icon">
            <x-lucide-x class="h-5 w-5" />
        </x-ui.button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3">
        <x-app-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <x-lucide-layout-dashboard class="h-4 w-4 shrink-0" />
            <span>{{ __('word.dashboard') }}</span>
        </x-app-nav-link>

        @if ($showManagement)
            <div class="px-3 pb-1 pt-4">
                <p class="text-muted-foreground text-xs font-semibold uppercase tracking-wider">{{ __('word.management') }}</p>
            </div>

            @can(\App\Support\Permissions::UNITS_VIEW)
                <x-app-nav-link :href="route('management.units.index')" :active="request()->routeIs('management.units.*')">
                    <x-lucide-building-2 class="h-4 w-4 shrink-0" />
                    <span>{{ __('word.units') }}</span>
                </x-app-nav-link>
            @endcan

            @can(\App\Support\Permissions::UNIT_LEVELS_VIEW)
                <x-app-nav-link :href="route('management.unit-levels.index')" :active="request()->routeIs('management.unit-levels.*')">
                    <x-lucide-layers class="h-4 w-4 shrink-0" />
                    <span>{{ __('word.unit_levels') }}</span>
                </x-app-nav-link>
            @endcan

            @can(\App\Support\Permissions::USERS_VIEW)
                <x-app-nav-link :href="route('management.users.index')" :active="request()->routeIs('management.users.*')">
                    <x-lucide-users class="h-4 w-4 shrink-0" />
                    <span>{{ __('word.users') }}</span>
                </x-app-nav-link>
            @endcan

            @can(\App\Support\Permissions::ROLES_VIEW)
                <x-app-nav-link :href="route('management.roles.index')" :active="request()->routeIs('management.roles.*')">
                    <x-lucide-shield-check class="h-4 w-4 shrink-0" />
                    <span>{{ __('word.roles') }}</span>
                </x-app-nav-link>
            @endcan
        @endif
    </nav>
</aside>
