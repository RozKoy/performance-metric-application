@extends('layouts.base')

@section('content')
    @php
        $user = auth()->user();
        $initial = strtoupper(mb_substr($user->name, 0, 1));
        $showManagement = $user->can(\App\Support\Permissions::ROLES_VIEW) || $user->can(\App\Support\Permissions::USERS_VIEW);
    @endphp

    <div class="bg-muted/30 min-h-screen">
        <header class="bg-background/90 sticky top-0 z-40 border-b backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center gap-4 px-4 sm:px-6 lg:px-8">
                <x-brand />

                @if ($showManagement)
                    <x-ui.dropdown width="w-56">
                        <x-slot:trigger>
                            <x-ui.button class="text-muted-foreground {{ request()->routeIs('management.*') ? 'bg-accent text-accent-foreground' : '' }} gap-2" @click="open = ! open" variant="ghost" size="sm">
                                <x-lucide-settings-2 class="h-4 w-4" />
                                <span class="hidden sm:inline">{{ __('word.management') }}</span>
                                <x-lucide-chevron-down class="h-3.5 w-3.5" />
                            </x-ui.button>
                        </x-slot:trigger>

                        @can(\App\Support\Permissions::ROLES_VIEW)
                            <x-ui.dropdown-item @click="open = false" :href="route('management.roles.index')" :active="request()->routeIs('management.roles.*')">
                                <x-lucide-shield-check class="h-4 w-4" />
                                <span>{{ __('word.roles') }}</span>
                            </x-ui.dropdown-item>
                        @endcan

                        @can(\App\Support\Permissions::USERS_VIEW)
                            <x-ui.dropdown-item @click="open = false" :href="route('management.users.index')" :active="request()->routeIs('management.users.*')">
                                <x-lucide-users class="h-4 w-4" />
                                <span>{{ __('word.users') }}</span>
                            </x-ui.dropdown-item>
                        @endcan
                    </x-ui.dropdown>
                @endif

                <div class="ml-auto flex items-center gap-1">
                    <x-language-switcher />
                    <x-theme-switcher />

                    <div class="bg-border mx-1 hidden h-6 w-px sm:block"></div>

                    <x-ui.dropdown width="w-60">
                        <x-slot:trigger>
                            <x-ui.button class="gap-2 px-2" @click="open = ! open" variant="ghost" size="sm">
                                <span class="bg-primary text-primary-foreground grid h-7 w-7 place-items-center rounded-full text-xs font-semibold">
                                    {{ $initial }}
                                </span>
                                <span class="hidden max-w-32 truncate sm:inline">{{ $user->name }}</span>
                                <x-lucide-chevron-down class="text-muted-foreground h-3.5 w-3.5" />
                            </x-ui.button>
                        </x-slot:trigger>

                        <div class="px-2 py-1.5">
                            <p class="truncate text-sm font-medium">{{ $user->name }}</p>
                            <p class="text-muted-foreground truncate text-xs">{{ $user->email }}</p>
                        </div>

                        <div class="bg-border -mx-1 my-1 h-px"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <x-ui.dropdown-item type="submit" class="text-destructive hover:bg-destructive/10 hover:text-destructive focus:bg-destructive/10 focus:text-destructive">
                                <x-lucide-log-out class="h-4 w-4" />
                                <span>{{ __('word.sign_out') }}</span>
                            </x-ui.dropdown-item>
                        </form>
                    </x-ui.dropdown>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('app-content')
        </main>
    </div>
@endsection
