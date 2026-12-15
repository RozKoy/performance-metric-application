@extends('layouts.base')

@section('content')
    @php
        $user = auth()->user();
        $initial = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <div class="bg-muted/30 min-h-screen" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <x-app-sidebar />

        <div class="fixed inset-0 z-40 bg-black/50 lg:hidden" x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"></div>

        <div class="flex min-h-screen flex-col lg:pl-64">
            <header class="bg-background/90 sticky top-0 z-30 border-b backdrop-blur">
                <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <x-ui.button class="lg:hidden" @click="sidebarOpen = true" :aria-label="__('word.open_menu')" variant="ghost" size="icon">
                        <x-lucide-menu class="h-5 w-5" />
                    </x-ui.button>

                    <x-brand />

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

                            <form action="{{ route('logout') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                                @csrf

                                <x-ui.dropdown-item type="submit" class="text-destructive hover:bg-destructive/10 hover:text-destructive focus:bg-destructive/10 focus:text-destructive" x-bind:disabled="submitting">
                                    <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                                    <x-lucide-log-out class="h-4 w-4" x-show="! submitting" />
                                    <span>{{ __('word.sign_out') }}</span>
                                </x-ui.dropdown-item>
                            </form>
                        </x-ui.dropdown>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @yield('app-content')
            </main>
        </div>
    </div>
@endsection
