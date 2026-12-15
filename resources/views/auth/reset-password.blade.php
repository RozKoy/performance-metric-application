@extends('layouts.auth')

@section('title', __('message.auth.reset_password.title') . ' — ' . config('app.name'))

@section('auth-content')
    <x-ui.card class="p-6 sm:p-8">
        <div class="mb-6 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight">
                {{ __('message.auth.reset_password.title') }}
            </h1>
            <p class="text-muted-foreground text-sm">
                {{ __('message.auth.reset_password.subtitle') }}
            </p>
        </div>

        @if (!$valid)
            <x-ui.alert class="mb-5" variant="destructive">
                <x-slot:icon>
                    <x-lucide-circle-alert class="h-5 w-5" />
                </x-slot:icon>

                {{ __('message.auth.reset_password.invalid_token') }}
            </x-ui.alert>

            <div class="space-y-3">
                <x-ui.button class="w-full" :href="route('password.request')">
                    {{ __('word.send_reset_link') }}
                </x-ui.button>

                <x-ui.button class="w-full" :href="route('login')" variant="outline">
                    {{ __('word.back_to_sign_in') }}
                </x-ui.button>
            </div>
        @else
            @error('token')
                <x-ui.alert class="mb-5" variant="destructive">
                    <x-slot:icon>
                        <x-lucide-circle-alert class="h-5 w-5" />
                    </x-slot:icon>

                    {{ $message }}
                </x-ui.alert>
            @enderror

            <div class="space-y-5" x-data="resetTokenCountdown(@js($expiresAt))">
                <div class="bg-muted/40 flex items-center justify-between gap-4 rounded-lg border px-3 py-2 text-sm">
                    <span class="text-muted-foreground flex items-center gap-2">
                        <x-lucide-clock class="h-4 w-4" />
                        {{ __('word.expires_in') }}
                    </span>

                    <span class="font-mono font-semibold tabular-nums" x-text="formatted"></span>
                </div>

                <x-ui.alert x-show="expired" x-cloak variant="destructive">
                    <x-slot:icon>
                        <x-lucide-circle-alert class="h-5 w-5" />
                    </x-slot:icon>

                    {{ __('message.auth.reset_password.expired') }}
                </x-ui.alert>

                <form
                    class="space-y-5" action="{{ route('password.update') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ old('email', $email) }}">

                    <div class="bg-muted/30 rounded-lg border px-3 py-2 text-sm">
                        <span class="text-muted-foreground">{{ __('word.email') }}:</span>
                        <span class="font-medium">{{ old('email', $email) }}</span>
                    </div>

                    <x-ui.field name="password" required :label="__('word.new_password')" :hint="__('word.password_requirements')">
                        <x-ui.password-input id="password" name="password" placeholder="{{ __('word.new_password_placeholder') }}" autocomplete="new-password" x-bind:readonly="submitting" x-bind:disabled="expired" />
                    </x-ui.field>

                    <x-ui.field name="password_confirmation" required :label="__('word.password_confirmation')">
                        <x-ui.password-input id="password_confirmation" name="password_confirmation" placeholder="{{ __('word.confirm_password_placeholder') }}" autocomplete="new-password" x-bind:readonly="submitting" x-bind:disabled="expired" />
                    </x-ui.field>

                    <x-ui.button type="submit" class="w-full" x-bind:disabled="submitting || expired">
                        <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                        <span x-show="! submitting">{{ __('word.reset_password') }}</span>
                        <span x-show="submitting" x-cloak>{{ __('word.resetting') }}</span>
                    </x-ui.button>
                </form>

                <a href="{{ route('login') }}" class="text-muted-foreground hover:text-foreground flex cursor-pointer items-center justify-center gap-2 text-sm font-medium transition-colors">
                    <x-lucide-arrow-left class="h-4 w-4" />
                    {{ __('word.back_to_sign_in') }}
                </a>
            </div>
        @endif
    </x-ui.card>
@endsection
