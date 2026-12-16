@extends('layouts.app')

@section('title', __('message.management.unit_levels.index.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.unit_levels')]]" />

                <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                    {{ __('message.management.unit_levels.index.title') }}
                </h1>

                <p class="text-muted-foreground mt-1 text-sm">
                    {{ __('message.management.unit_levels.index.description') }}
                </p>
            </div>

            @can(\App\Support\Permissions::UNIT_LEVELS_CREATE)
                <x-ui.button class="gap-2" :href="route('management.unit-levels.create')">
                    <x-lucide-plus class="h-4 w-4" />
                    {{ __('message.management.unit_levels.create.title') }}
                </x-ui.button>
            @endcan
        </div>

        <x-ui.card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground border-b text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 font-medium">{{ __('word.unit_level') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.position') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.units') }}</th>
                            <th class="px-4 py-3 text-right font-medium">{{ __('word.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($unitLevels as $unitLevel)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-medium">{{ $unitLevel->name }}</span>
                                        <x-ui.badge variant="secondary">{{ $unitLevel->code }}</x-ui.badge>
                                    </div>

                                    @if ($unitLevel->description)
                                        <p class="text-muted-foreground mt-1 max-w-md text-xs leading-5">{{ $unitLevel->description }}</p>
                                    @endif
                                </td>
                                <td class="text-muted-foreground px-4 py-3 align-top text-xs">
                                    {{ $unitLevel->position }}
                                </td>
                                <td class="text-muted-foreground px-4 py-3 align-top text-xs">
                                    {{ $unitLevel->units_count }} {{ __('word.units') }}
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center justify-end gap-1">
                                        @can(\App\Support\Permissions::UNIT_LEVELS_UPDATE)
                                            <x-ui.button :href="route('management.unit-levels.edit', $unitLevel)" variant="ghost" size="icon" :aria-label="__('word.edit')">
                                                <x-lucide-pencil class="h-4 w-4" />
                                            </x-ui.button>
                                        @endcan

                                        @can(\App\Support\Permissions::UNIT_LEVELS_DELETE)
                                            <x-ui.confirm-dialog :action="route('management.unit-levels.destroy', $unitLevel)" :title="__('message.management.unit_levels.delete.title')" :message="__('message.management.unit_levels.delete.confirm', ['name' => $unitLevel->name])">
                                                <x-slot:trigger>
                                                    <x-ui.button class="text-destructive hover:bg-destructive/10 hover:text-destructive" @click="open = true" variant="ghost" size="icon" :aria-label="__('word.delete')">
                                                        <x-lucide-trash-2 class="h-4 w-4" />
                                                    </x-ui.button>
                                                </x-slot:trigger>
                                            </x-ui.confirm-dialog>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted-foreground px-4 py-12 text-center text-sm" colspan="4">
                                    {{ __('message.management.unit_levels.index.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{ $unitLevels->links('pagination.app') }}
    </div>
@endsection
