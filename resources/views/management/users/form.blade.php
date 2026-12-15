@php
    $oldRoles = old('roles', $user ? $user->roles->pluck('id')->all() : []);
    $selectedRoles = is_array($oldRoles) ? array_values($oldRoles) : [];
    $visibleRoles = $roles->filter(fn($role) => !$role->isSuperAdmin() || auth()->user()->isSuperAdmin())->values();
    $roleIds = $visibleRoles->pluck('id')->all();
    $oldUnits = old('units', $user ? $user->units->pluck('id')->all() : []);
    $selectedUnits = is_array($oldUnits) ? array_values($oldUnits) : [];
    $unitIds = $units->pluck('id')->all();
@endphp

<x-ui.card class="p-6">
    <form class="space-y-6" action="{{ $user ? route('management.users.update', $user) : route('management.users.store') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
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
            <x-ui.field name="name" required :label="__('word.name')">
                <x-ui.input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" placeholder="{{ __('word.name') }}" autocomplete="name" x-bind:readonly="submitting" autofocus :invalid="$errors->has('name')" />
            </x-ui.field>

            <x-ui.field name="email" required :label="__('word.email')">
                <x-ui.input id="email" type="text" name="email" value="{{ old('email', $user?->email) }}" placeholder="{{ __('word.email_placeholder') }}" autocomplete="email" x-bind:readonly="submitting" :invalid="$errors->has('email')" />
            </x-ui.field>
        </div>

        <div class="space-y-3" x-data="{
            selected: @js($selectedRoles),
            all: @js($roleIds),
            toggleAll(checked) { this.selected = checked ? [...this.all] : []; },
        }" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">
                        {{ __('word.roles') }}
                        <span class="text-destructive" aria-hidden="true">*</span>
                    </h2>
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

        <div class="space-y-3" x-data="{
            selected: @js($selectedUnits),
            all: @js($unitIds),
            toggleAll(checked) { this.selected = checked ? [...this.all] : []; },
        }" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">{{ __('word.units') }}</h2>
                    <p class="text-muted-foreground mt-1 text-xs">{{ __('message.management.users.units_hint') }}</p>
                </div>

                @if (count($unitIds) > 0)
                    <label class="border-input flex cursor-pointer items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-medium">
                        <input type="checkbox" class="border-input accent-primary h-4 w-4 rounded" x-on:change="toggleAll($event.target.checked)" @checked(count($selectedUnits) === count($unitIds) && count($unitIds) > 0) :checked="selected.length === all.length && all.length > 0" />
                        {{ __('word.select_all') }}
                    </label>
                @endif
            </div>

            @if ($units->isEmpty())
                <p class="text-muted-foreground text-xs">{{ __('message.management.users.units_empty') }}</p>
            @else
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($units as $unit)
                        <x-ui.checkbox name="units[]" value="{{ $unit->id }}" x-model="selected" :label="$unit->name" :description="$unit->level?->name . ' · ' . $unit->code" :checked="in_array($unit->id, $selectedUnits, true)" />
                    @endforeach
                </div>
            @endif

            @error('units')
                <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
            @enderror

            @error('units.*')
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

            <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting">
                <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                <x-lucide-save class="h-4 w-4" x-show="! submitting" />
                <span x-show="! submitting">{{ __('word.save') }}</span>
                <span x-show="submitting" x-cloak>{{ __('word.saving') }}</span>
            </x-ui.button>
        </div>
    </form>
</x-ui.card>
