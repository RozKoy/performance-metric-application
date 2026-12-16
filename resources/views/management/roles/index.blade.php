@extends('layouts.app')

@section('title', __('message.management.roles.index.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.roles')]]" />

                <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                    {{ __('message.management.roles.index.title') }}
                </h1>

                <p class="text-muted-foreground mt-1 text-sm">
                    {{ __('message.management.roles.index.description') }}
                </p>
            </div>

            @can(\App\Support\Permissions::ROLES_CREATE)
                <x-ui.button class="gap-2" :href="route('management.roles.create')">
                    <x-lucide-plus class="h-4 w-4" />
                    {{ __('message.management.roles.create.title') }}
                </x-ui.button>
            @endcan
        </div>

        <form class="flex flex-wrap items-center gap-2" action="{{ route('management.roles.index') }}" x-data="{ submitting: false }" @submit="submitting = true" method="GET">
            <div class="relative w-full sm:max-w-xs">
                <x-lucide-search class="text-muted-foreground pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" />
                <x-ui.input type="text" name="search" class="pl-9" value="{{ $search }}" placeholder="{{ __('word.search_roles_placeholder') }}" x-bind:readonly="submitting" />
            </div>

            <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting" variant="outline">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <span x-show="! submitting">{{ __('word.search') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.searching') }}</span>
            </x-ui.button>

            @if ($search !== '')
                <x-ui.button :href="route('management.roles.index')" variant="ghost">
                    {{ __('word.clear') }}
                </x-ui.button>
            @endif
        </form>

        <x-ui.card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground border-b text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 font-medium">{{ __('word.role') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.permissions') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.users') }}</th>
                            <th class="px-4 py-3 text-right font-medium">{{ __('word.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($roles as $role)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-medium">{{ $role->name }}</span>

                                        @if ($role->is_protected)
                                            <x-ui.badge variant="outline">
                                                <x-lucide-lock class="h-3 w-3" />
                                                {{ __('word.protected') }}
                                            </x-ui.badge>
                                        @endif
                                    </div>

                                    @if ($role->description)
                                        <p class="text-muted-foreground mt-1 max-w-md text-xs leading-5">{{ $role->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($role->permissions->isEmpty())
                                        <span class="text-muted-foreground text-xs">—</span>
                                    @else
                                        <div class="flex max-w-md flex-wrap gap-1">
                                            @foreach ($role->permissions->take(3) as $permission)
                                                <x-ui.badge variant="secondary">{{ __('word.permission_labels.' . $permission->slug) }}</x-ui.badge>
                                            @endforeach

                                            @if ($role->permissions->count() > 3)
                                                <x-ui.badge variant="outline">+{{ $role->permissions->count() - 3 }}</x-ui.badge>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="text-muted-foreground px-4 py-3 align-top text-xs">
                                    {{ $role->users_count }} {{ __('word.users') }}
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center justify-end gap-1">
                                        @can(\App\Support\Permissions::ROLES_UPDATE)
                                            @if (!$role->is_protected || auth()->user()->isSuperAdmin())
                                                <x-ui.button :href="route('management.roles.edit', $role)" variant="ghost" size="icon" :aria-label="__('word.edit')">
                                                    <x-lucide-pencil class="h-4 w-4" />
                                                </x-ui.button>
                                            @endif
                                        @endcan

                                        @can(\App\Support\Permissions::ROLES_DELETE)
                                            @if (!$role->is_protected)
                                                <x-ui.confirm-dialog :action="route('management.roles.destroy', $role)" :title="__('message.management.roles.delete.title')" :message="__('message.management.roles.delete.confirm', ['name' => $role->name])">
                                                    <x-slot:trigger>
                                                        <x-ui.button class="text-destructive hover:bg-destructive/10 hover:text-destructive" @click="open = true" variant="ghost" size="icon" :aria-label="__('word.delete')">
                                                            <x-lucide-trash-2 class="h-4 w-4" />
                                                        </x-ui.button>
                                                    </x-slot:trigger>
                                                </x-ui.confirm-dialog>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted-foreground px-4 py-12 text-center text-sm" colspan="4">
                                    {{ __('message.management.roles.index.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{ $roles->links('pagination.app') }}
    </div>
@endsection
