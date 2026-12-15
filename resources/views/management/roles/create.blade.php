@extends('layouts.app')

@section('title', __('message.management.roles.create.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.roles'), 'url' => route('management.roles.index')], ['label' => __('message.management.roles.create.title')]]" />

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
