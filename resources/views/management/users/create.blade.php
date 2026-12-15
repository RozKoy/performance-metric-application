@extends('layouts.app')

@section('title', __('message.management.users.create.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.users'), 'url' => route('management.users.index')], ['label' => __('message.management.users.create.title')]]" />

            <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                {{ __('message.management.users.create.title') }}
            </h1>

            <p class="text-muted-foreground mt-1 text-sm">
                {{ __('message.management.users.create.subtitle') }}
            </p>
        </div>

        @include('management.users.form')
    </div>
@endsection
