@php
    $oldPermissions = old('permissions', $role ? $role->permissions->pluck('slug')->all() : []);
    $selectedPermissions = is_array($oldPermissions) ? array_values($oldPermissions) : [];
    $isProtected = $role?->is_protected ?? false;
    $permissionGroups = \App\Support\Permissions::grouped();
    $allPermissions = array_merge(...array_values($permissionGroups));
@endphp

<x-ui.card class="p-6">
    <form class="space-y-6" action="{{ $role ? route('management.roles.update', $role) : route('management.roles.store') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
        @csrf

        @if ($role)
            @method('PUT')
        @endif

        @if ($isProtected)
            <x-ui.alert variant="default" :title="__('word.protected')">
                {{ __('message.management.roles.edit.protected') }}
            </x-ui.alert>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="name" required :label="__('word.name')">
                <x-ui.input id="name" type="text" name="name" value="{{ old('name', $role?->name) }}" placeholder="{{ __('word.name') }}" x-bind:readonly="submitting" autofocus :invalid="$errors->has('name')" />
            </x-ui.field>
        </div>

        <x-ui.field name="description" :label="__('word.description')">
            <x-ui.textarea id="description" name="description" placeholder="{{ __('word.description') }}" x-bind:readonly="submitting" rows="3" :invalid="$errors->has('description')">{{ old('description', $role?->description) }}</x-ui.textarea>
        </x-ui.field>

        <div class="space-y-3" x-data="{
            selected: @js($selectedPermissions),
            all: @js($allPermissions),
            toggleAll(checked) { this.selected = checked ? [...this.all] : []; },
            toggleGroup(values, checked) {
                this.selected = checked ? [...new Set([...this.selected, ...values])] :
                    this.selected.filter((value) => !values.includes(value));
            },
            groupChecked(values) { return values.length > 0 && values.every((value) => this.selected.includes(value)); },
        }" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">{{ __('word.permissions') }}</h2>
                    <p class="text-muted-foreground mt-1 text-xs">{{ __('message.management.roles.permissions_hint') }}</p>
                </div>

                <label @class([
                    'border-input flex items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-medium',
                    'cursor-pointer' => !$isProtected,
                    'cursor-not-allowed opacity-60' => $isProtected,
                ])>
                    <input type="checkbox" class="border-input accent-primary h-4 w-4 rounded" x-on:change="toggleAll($event.target.checked)" @checked(!$isProtected && count($selectedPermissions) === count($allPermissions)) @disabled($isProtected) :checked="selected.length === all.length && all.length > 0" />
                    {{ __('word.select_all') }}
                </label>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($permissionGroups as $group => $permissions)
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-muted-foreground text-xs font-semibold uppercase tracking-wide">
                                {{ __('word.permission_groups.' . $group) }}
                            </p>

                            <label @class([
                                'text-muted-foreground flex items-center gap-1.5 text-xs font-medium',
                                'cursor-pointer' => !$isProtected,
                                'cursor-not-allowed opacity-60' => $isProtected,
                            ])>
                                <input type="checkbox" class="border-input accent-primary h-3.5 w-3.5 rounded" x-on:change="toggleGroup(@js($permissions), $event.target.checked)" @checked(!$isProtected && collect($permissions)->every(fn($permission) => in_array($permission, $selectedPermissions, true))) @disabled($isProtected) :checked="groupChecked(@js($permissions))" />
                                {{ __('word.select_all_in_group') }}
                            </label>
                        </div>

                        <div class="space-y-2">
                            @foreach ($permissions as $permission)
                                <x-ui.checkbox name="permissions[]" value="{{ $permission }}" x-model="selected" :label="__('word.permission_labels.' . $permission)" :checked="in_array($permission, $selectedPermissions, true)" :disabled="$isProtected" />
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($errors->has('permissions') || $errors->has('permissions.*'))
                <p class="text-destructive text-sm font-medium" role="alert">{{ $errors->first('permissions') ?: $errors->first('permissions.*') }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 border-t pt-5">
            <x-ui.button :href="route('management.roles.index')" variant="outline">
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
