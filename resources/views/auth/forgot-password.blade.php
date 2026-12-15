@extends('layouts.auth')

@section('title', __('message.auth.forgot_password.title') . ' — ' . config('app.name'))

@section('auth-content')
    <x-ui.card class="p-6 sm:p-8">
        <a href="{{ route('login') }}" class="text-muted-foreground hover:text-foreground mb-6 inline-flex cursor-pointer items-center gap-2 text-sm font-medium transition-colors">
            <x-lucide-arrow-left class="h-4 w-4" />
            {{ __('word.back_to_sign_in') }}
        </a>

        <div class="mb-6 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight">
                {{ __('message.auth.forgot_password.title') }}
            </h1>
            <p class="text-muted-foreground text-sm">
                {{ __('message.auth.forgot_password.subtitle') }}
            </p>
        </div>

        <form class="space-y-5" action="{{ route('password.email') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
            @csrf

            <x-ui.field name="email" required :label="__('word.email')">
                <x-ui.input id="email" type="text" name="email" value="{{ old('email') }}" placeholder="{{ __('word.email_placeholder') }}" autocomplete="username" x-bind:readonly="submitting" autofocus :invalid="$errors->has('email')" />
            </x-ui.field>

            <x-ui.button type="submit" class="w-full" x-bind:disabled="submitting">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <span x-show="! submitting">{{ __('word.send_reset_link') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.sending') }}</span>
            </x-ui.button>
        </form>
    </x-ui.card>
@endsection
