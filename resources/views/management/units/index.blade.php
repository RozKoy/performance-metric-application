@extends('layouts.app')

@section('title', __('message.management.units.index.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.units')]]" />

                <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                    {{ __('message.management.units.index.title') }}
                </h1>

                <p class="text-muted-foreground mt-1 text-sm">
                    {{ __('message.management.units.index.description') }}
                </p>
            </div>

            @can(\App\Support\Permissions::UNITS_CREATE)
                <x-ui.button class="gap-2" :href="route('management.units.create')">
                    <x-lucide-plus class="h-4 w-4" />
                    {{ __('message.management.units.create.title') }}
                </x-ui.button>
            @endcan
        </div>

        <form class="flex flex-wrap items-center gap-2" action="{{ route('management.units.index') }}" x-data="{ submitting: false }" @submit="submitting = true" method="GET">
            <div class="relative w-full sm:max-w-xs">
                <x-lucide-search class="text-muted-foreground pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" />
                <x-ui.input type="text" name="search" class="pl-9" value="{{ $search }}" placeholder="{{ __('word.search_units_placeholder') }}" x-bind:readonly="submitting" />
            </div>

            <x-ui.select name="level" class="w-full sm:w-48" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
                <option value="">{{ __('word.all_unit_levels') }}</option>
                @foreach ($levels as $level)
                    <option value="{{ $level->id }}" @selected($levelFilter === $level->id)>{{ $level->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting" variant="outline">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <span x-show="! submitting">{{ __('word.search') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.searching') }}</span>
            </x-ui.button>

            @if ($search !== '' || $levelFilter !== '')
                <x-ui.button :href="route('management.units.index')" variant="ghost">
                    {{ __('word.clear') }}
                </x-ui.button>
            @endif
        </form>

        <x-ui.card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground border-b text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 font-medium">{{ __('word.unit') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.level') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.parent_unit') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.members') }}</th>
                            <th class="px-4 py-3 text-right font-medium">{{ __('word.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($units as $unit)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-medium">{{ $unit->name }}</span>
                                        <x-ui.badge variant="secondary">{{ $unit->code }}</x-ui.badge>
                                    </div>

                                    @if ($unit->description)
                                        <p class="text-muted-foreground mt-1 max-w-md text-xs leading-5">{{ $unit->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($unit->level)
                                        <x-ui.badge variant="outline">{{ $unit->level->name }}</x-ui.badge>
                                    @else
                                        <span class="text-muted-foreground text-xs">—</span>
                                    @endif
                                </td>
                                <td class="text-muted-foreground px-4 py-3 align-top text-xs">
                                    {{ $unit->parent?->name ?? '—' }}
                                </td>
                                <td class="text-muted-foreground px-4 py-3 align-top text-xs">
                                    {{ $unit->users_count }} {{ __('word.members') }}
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center justify-end gap-1">
                                        @can(\App\Support\Permissions::UNITS_UPDATE)
                                            <x-ui.button :href="route('management.units.edit', $unit)" variant="ghost" size="icon" :aria-label="__('word.edit')">
                                                <x-lucide-pencil class="h-4 w-4" />
                                            </x-ui.button>
                                        @endcan

                                        @can(\App\Support\Permissions::UNITS_DELETE)
                                            <x-ui.confirm-dialog :action="route('management.units.destroy', $unit)" :title="__('message.management.units.delete.title')" :message="__('message.management.units.delete.confirm', ['name' => $unit->name])">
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
                                <td class="text-muted-foreground px-4 py-12 text-center text-sm" colspan="5">
                                    {{ __('message.management.units.index.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{ $units->links('pagination.app') }}
    </div>
@endsection
