@extends('layouts.auth')

@section('title', __('message.auth.login.title') . ' — ' . config('app.name'))

@section('auth-content')
    <x-ui.card class="p-6 sm:p-8">
        <div class="mb-6 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight">
                {{ __('message.auth.login.title') }}
            </h1>
            <p class="text-muted-foreground text-sm">
                {{ __('message.auth.login.subtitle') }}
            </p>
        </div>

        <form class="space-y-5" action="{{ route('login') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
            @csrf

            <x-ui.field name="email" required :label="__('word.email')">
                <x-ui.input id="email" type="text" name="email" value="{{ old('email') }}" placeholder="{{ __('word.email_placeholder') }}" autocomplete="username" x-bind:readonly="submitting" autofocus :invalid="$errors->has('email')" />
            </x-ui.field>

            <x-ui.field name="password">
                <div class="flex items-center justify-between gap-4">
                    <x-ui.label for="password" required>{{ __('word.password') }}</x-ui.label>

                    <a href="{{ route('password.request') }}" class="text-muted-foreground hover:text-foreground cursor-pointer text-sm font-medium underline-offset-4 transition-colors hover:underline">
                        {{ __('word.forgot_password') }}
                    </a>
                </div>

                <x-ui.password-input id="password" name="password" placeholder="{{ __('word.password_placeholder') }}" autocomplete="current-password" x-bind:readonly="submitting" />
            </x-ui.field>

            <x-ui.button type="submit" class="w-full" x-bind:disabled="submitting">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <span x-show="! submitting">{{ __('word.sign_in') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.signing_in') }}</span>
            </x-ui.button>
        </form>
    </x-ui.card>

    <p class="text-muted-foreground mt-6 text-center text-sm">
        {{ now()->format('Y') }} {{ config('app.name') }}
    </p>
@endsection
