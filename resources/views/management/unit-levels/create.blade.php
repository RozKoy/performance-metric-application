@extends('layouts.app')

@section('title', __('message.management.unit_levels.create.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.unit_levels'), 'url' => route('management.unit-levels.index')], ['label' => __('message.management.unit_levels.create.title')]]" />

            <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                {{ __('message.management.unit_levels.create.title') }}
            </h1>

            <p class="text-muted-foreground mt-1 text-sm">
                {{ __('message.management.unit_levels.create.subtitle') }}
            </p>
        </div>

        @include('management.unit-levels.form')
    </div>
@endsection
