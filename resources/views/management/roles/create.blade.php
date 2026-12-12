@extends('layouts.app')

@section('title', __('message.management.roles.create.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <a href="{{ route('management.roles.index') }}" class="text-muted-foreground hover:text-foreground inline-flex cursor-pointer items-center gap-1.5 text-sm transition-colors">
                <x-lucide-arrow-left class="h-4 w-4" />
                {{ __('message.management.roles.index.title') }}
            </a>

            <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                {{ __('message.management.roles.create.title') }}
            </h1>

            <p class="text-muted-foreground mt-1 text-sm">
                {{ __('message.management.roles.create.subtitle') }}
            </p>
        </div>

        @include('management.roles.form')
    </div>
@endsection
