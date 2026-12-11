@extends('layouts.base')

@section('content')
    <div class="relative min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-zinc-950 text-zinc-50 lg:flex">
            <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-24 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <div class="relative z-10 flex w-full flex-col justify-between p-10 xl:p-14">
                <div class="inline-flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 ring-1 ring-white/15">
                        <x-lucide-chart-line class="h-5 w-5" />
                    </span>
                    <span class="text-sm font-semibold tracking-tight">{{ config('app.name') }}</span>
                </div>

                <div class="max-w-md space-y-5">
                    <h2 class="text-3xl font-semibold tracking-tight xl:text-4xl">
                        {{ __('message.auth.layout.tagline') }}
                    </h2>

                    <p class="text-sm leading-6 text-zinc-400">
                        {{ __('message.auth.layout.description') }}
                    </p>

                    <ul class="space-y-4 pt-3">
                        @foreach (['secure', 'language', 'theme'] as $feature)
                            <li class="flex gap-3">
                                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-white/10 ring-1 ring-white/15">
                                    @switch($feature)
                                        @case('secure')
                                            <x-lucide-shield-check class="h-3.5 w-3.5" />
                                        @break

                                        @case('language')
                                            <x-lucide-languages class="h-3.5 w-3.5" />
                                        @break

                                        @default
                                            <x-lucide-sun class="h-3.5 w-3.5" />
                                    @endswitch
                                </span>

                                <div class="space-y-1">
                                    <p class="text-sm font-medium">
                                        {{ __('message.auth.layout.features.' . $feature . '.title') }}
                                    </p>
                                    <p class="text-sm leading-5 text-zinc-400">
                                        {{ __('message.auth.layout.features.' . $feature . '.description') }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="text-xs text-zinc-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}
                </p>
            </div>
        </aside>

        <main class="flex min-h-screen flex-col">
            <header class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-10">
                <div class="lg:hidden">
                    <x-brand />
                </div>

                <div class="ml-auto flex items-center gap-1">
                    <x-language-switcher />
                    <x-theme-switcher />
                </div>
            </header>

            <div class="flex flex-1 items-start justify-center px-4 pb-12 pt-6 sm:px-6 sm:pt-10 lg:items-center lg:px-10">
                <div class="w-full max-w-md">
                    @yield('auth-content')
                </div>
            </div>
        </main>
    </div>
@endsection
