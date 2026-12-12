@php
    $oldRoles = old('roles', $user ? $user->roles->pluck('id')->all() : []);
    $selectedRoles = is_array($oldRoles) ? array_values($oldRoles) : [];
    $visibleRoles = $roles->filter(fn($role) => !$role->isSuperAdmin() || auth()->user()->isSuperAdmin())->values();
    $roleIds = $visibleRoles->pluck('id')->all();
@endphp

<x-ui.card class="p-6">
    <form class="space-y-6" action="{{ $user ? route('management.users.update', $user) : route('management.users.store') }}" method="POST">
        @csrf

        @if ($user)
            @method('PUT')
        @endif

        @unless ($user)
            <x-ui.alert>
                {{ __('message.management.users.form.activation_hint') }}
            </x-ui.alert>
        @endunless

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="name" :label="__('word.name')">
                <x-ui.input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" placeholder="{{ __('word.name') }}" autocomplete="name" autofocus :invalid="$errors->has('name')" />
            </x-ui.field>

            <x-ui.field name="email" :label="__('word.email')">
                <x-ui.input id="email" type="text" name="email" value="{{ old('email', $user?->email) }}" placeholder="{{ __('word.email_placeholder') }}" autocomplete="email" :invalid="$errors->has('email')" />
            </x-ui.field>
        </div>

        <div class="space-y-3" x-data="{
            selected: @js($selectedRoles),
            all: @js($roleIds),
            toggleAll(checked) { this.selected = checked ? [...this.all] : []; },
        }">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">{{ __('word.roles') }}</h2>
                    <p class="text-muted-foreground mt-1 text-xs">{{ __('message.management.users.roles_hint') }}</p>
                </div>

                @if (count($roleIds) > 0)
                    <label class="border-input flex cursor-pointer items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-medium">
                        <input type="checkbox" class="border-input accent-primary h-4 w-4 rounded" x-on:change="toggleAll($event.target.checked)" @checked(count($selectedRoles) === count($roleIds) && count($roleIds) > 0) :checked="selected.length === all.length && all.length > 0" />
                        {{ __('word.select_all') }}
                    </label>
                @endif
            </div>

            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($visibleRoles as $role)
                    <x-ui.checkbox name="roles[]" value="{{ $role->id }}" x-model="selected" :label="$role->name" :description="$role->description" :checked="in_array($role->id, $selectedRoles, true)" />
                @endforeach
            </div>

            @error('roles')
                <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
            @enderror

            @error('roles.*')
                <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
            @enderror
        </div>

        @if ($user && $user->isLocked())
            <x-ui.alert variant="destructive" :title="__('word.locked')">
                {{ __('message.management.users.edit.locked_hint') }}
            </x-ui.alert>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2 border-t pt-5">
            <x-ui.button :href="route('management.users.index')" variant="outline">
                {{ __('word.cancel') }}
            </x-ui.button>

            <x-ui.button type="submit" class="gap-2">
                <x-lucide-save class="h-4 w-4" />
                {{ __('word.save') }}
            </x-ui.button>
        </div>
    </form>
</x-ui.card>
