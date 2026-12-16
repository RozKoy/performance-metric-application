@extends('layouts.app')

@section('title', __('message.management.users.index.title') . ' — ' . config('app.name'))

@section('app-content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <x-ui.breadcrumb :items="[['label' => __('word.dashboard'), 'url' => route('dashboard')], ['label' => __('word.users')]]" />

                <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                    {{ __('message.management.users.index.title') }}
                </h1>

                <p class="text-muted-foreground mt-1 text-sm">
                    {{ __('message.management.users.index.description') }}
                </p>
            </div>

            @can(\App\Support\Permissions::USERS_CREATE)
                <x-ui.button class="gap-2" :href="route('management.users.create')">
                    <x-lucide-user-plus class="h-4 w-4" />
                    {{ __('message.management.users.create.title') }}
                </x-ui.button>
            @endcan
        </div>

        <form class="flex flex-wrap items-center gap-2" action="{{ route('management.users.index') }}" x-data="{ submitting: false }" @submit="submitting = true" method="GET">
            <div class="relative w-full sm:max-w-xs">
                <x-lucide-search class="text-muted-foreground pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" />
                <x-ui.input type="text" name="search" class="pl-9" value="{{ $search }}" placeholder="{{ __('word.search_placeholder') }}" x-bind:readonly="submitting" />
            </div>

            <x-ui.select name="role" class="w-full sm:w-48" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
                <option value="">{{ __('word.all_roles') }}</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected($roleFilter === $role->id)>{{ $role->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="status" class="w-full sm:w-44" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
                <option value="">{{ __('word.all_statuses') }}</option>
                <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected($statusFilter === \App\Models\User::STATUS_ACTIVE)>{{ __('word.active') }}</option>
                <option value="{{ \App\Models\User::STATUS_INACTIVE }}" @selected($statusFilter === \App\Models\User::STATUS_INACTIVE)>{{ __('word.inactive') }}</option>
            </x-ui.select>

            <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting" variant="outline">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <span x-show="! submitting">{{ __('word.search') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.searching') }}</span>
            </x-ui.button>

            @if ($search !== '' || $roleFilter !== '' || $statusFilter !== '')
                <x-ui.button :href="route('management.users.index')" variant="ghost">
                    {{ __('word.clear') }}
                </x-ui.button>
            @endif
        </form>

        <x-ui.card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground border-b text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 font-medium">{{ __('word.user') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.roles') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('word.status') }}</th>
                            <th class="px-4 py-3 text-right font-medium">{{ __('word.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($users as $user)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-3">
                                        <span class="bg-primary text-primary-foreground grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-semibold">
                                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                        </span>

                                        <div class="min-w-0">
                                            <p class="truncate font-medium">{{ $user->name }}</p>
                                            <p class="text-muted-foreground truncate text-xs">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($user->roles->isEmpty())
                                        <span class="text-muted-foreground text-xs">—</span>
                                    @else
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($user->roles as $role)
                                                <x-ui.badge :variant="$role->isSuperAdmin() ? 'default' : 'secondary'">{{ $role->name }}</x-ui.badge>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex flex-wrap items-center gap-1">
                                        @if ($user->isActive())
                                            <x-ui.badge variant="success">
                                                <x-lucide-circle-check class="h-3 w-3" />
                                                {{ __('word.active') }}
                                            </x-ui.badge>
                                        @else
                                            <x-ui.badge variant="warning">
                                                <x-lucide-circle-dashed class="h-3 w-3" />
                                                {{ __('word.inactive') }}
                                            </x-ui.badge>
                                        @endif

                                        @if ($user->isLocked())
                                            <x-ui.badge variant="destructive">
                                                <x-lucide-lock class="h-3 w-3" />
                                                {{ __('word.locked') }}
                                            </x-ui.badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center justify-end gap-1">
                                        @can(\App\Support\Permissions::USERS_UPDATE)
                                            @if (!$user->is(auth()->user()) || $user->isInactive())
                                                <form action="{{ route('management.users.status', $user) }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                                                    @csrf

                                                    <x-ui.button type="submit" x-bind:disabled="submitting" variant="ghost" size="icon" :aria-label="$user->isActive() ? __('word.deactivate') : __('word.activate')">
                                                        <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                                                        @if ($user->isActive())
                                                            <x-lucide-power class="h-4 w-4" x-show="! submitting" />
                                                        @else
                                                            <x-lucide-power class="h-4 w-4 text-emerald-600 dark:text-emerald-400" x-show="! submitting" />
                                                        @endif
                                                    </x-ui.button>
                                                </form>
                                            @endif
                                        @endcan

                                        @can(\App\Support\Permissions::USERS_UNLOCK)
                                            @if ($user->isLocked())
                                                <form action="{{ route('management.users.unlock', $user) }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                                                    @csrf

                                                    <x-ui.button type="submit" x-bind:disabled="submitting" variant="ghost" size="icon" :aria-label="__('word.unlock')">
                                                        <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                                                        <x-lucide-lock-open class="h-4 w-4" x-show="! submitting" />
                                                    </x-ui.button>
                                                </form>
                                            @endif
                                        @endcan

                                        @can(\App\Support\Permissions::USERS_UPDATE)
                                            <x-ui.button :href="route('management.users.edit', $user)" variant="ghost" size="icon" :aria-label="__('word.edit')">
                                                <x-lucide-pencil class="h-4 w-4" />
                                            </x-ui.button>
                                        @endcan

                                        @can(\App\Support\Permissions::USERS_DELETE)
                                            @if (!$user->is(auth()->user()) && !$user->isLastSuperAdmin() && (!$user->isSuperAdmin() || auth()->user()->isSuperAdmin()))
                                                <x-ui.confirm-dialog :action="route('management.users.destroy', $user)" :title="__('message.management.users.delete.title')" :message="__('message.management.users.delete.confirm', ['name' => $user->name])">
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
                                    {{ __('message.management.users.index.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{ $users->links('pagination.app') }}
    </div>
@endsection
