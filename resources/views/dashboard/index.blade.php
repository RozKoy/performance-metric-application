@extends('layouts.app')

@section('title', __('message.dashboard.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="space-y-8">
        <div>
            <x-ui.breadcrumb :items="[['label' => __('word.dashboard')]]" />
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ __('message.dashboard.title') }}</h1>
            <p class="text-muted-foreground mt-2 text-sm">
                {{ __('message.dashboard.subtitle', ['name' => auth()->user()->name]) }}
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (['account', 'security', 'language'] as $card)
                <x-ui.card class="p-6">
                    <span class="bg-muted text-muted-foreground grid h-10 w-10 place-items-center rounded-lg">
                        @switch($card)
                            @case('account')
                                <x-lucide-user class="h-5 w-5" />
                            @break

                            @case('security')
                                <x-lucide-shield-check class="h-5 w-5" />
                            @break

                            @default
                                <x-lucide-languages class="h-5 w-5" />
                        @endswitch
                    </span>

                    <h2 class="mt-4 text-sm font-semibold">
                        {{ __('message.dashboard.cards.' . $card . '.title') }}
                    </h2>

                    <p class="text-muted-foreground mt-1.5 text-sm leading-6">
                        {{ __('message.dashboard.cards.' . $card . '.description') }}
                    </p>
                </x-ui.card>
            @endforeach
        </div>

        <x-ui.card class="p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="bg-primary text-primary-foreground grid h-11 w-11 place-items-center rounded-full text-sm font-semibold">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>

                    <div>
                        <p class="text-sm font-medium">{{ __('word.signed_in_as') }}</p>
                        <p class="text-muted-foreground text-sm">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                    @csrf

                    <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting" variant="outline">
                        <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                        <x-lucide-log-out class="h-4 w-4" x-show="! submitting" />
                        {{ __('word.sign_out') }}
                    </x-ui.button>
                </form>
            </div>
        </x-ui.card>
    </div>
@endsection
