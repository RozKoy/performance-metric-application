@php
    $oldUsers = old('users', $unit ? $unit->users->pluck('id')->all() : []);
    $selectedUsers = is_array($oldUsers) ? array_values($oldUsers) : [];
    $userIds = $users->pluck('id')->all();
@endphp

<x-ui.card class="p-6">
    <form class="space-y-6" action="{{ $unit ? route('management.units.update', $unit) : route('management.units.store') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
        @csrf

        @if ($unit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="code" required :label="__('word.code')">
                <x-ui.input id="code" type="text" name="code" value="{{ old('code', $unit?->code) }}" placeholder="{{ __('word.code') }}" x-bind:readonly="submitting" autofocus :invalid="$errors->has('code')" />
            </x-ui.field>

            <x-ui.field name="name" required :label="__('word.name')">
                <x-ui.input id="name" type="text" name="name" value="{{ old('name', $unit?->name) }}" placeholder="{{ __('word.name') }}" x-bind:readonly="submitting" :invalid="$errors->has('name')" />
            </x-ui.field>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="unit_level_id" required :label="__('word.level')" :hint="__('message.management.units.form.level_hint')">
                <x-ui.select id="unit_level_id" name="unit_level_id" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''" :invalid="$errors->has('unit_level_id')">
                    <option value="">{{ __('word.select_level') }}</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected(old('unit_level_id', $unit?->unit_level_id) === $level->id)>{{ $level->name }}</option>
                    @endforeach
                </x-ui.select>
            </x-ui.field>

            <x-ui.field name="parent_id" :label="__('word.parent_unit')" :hint="__('message.management.units.form.parent_hint')">
                <x-ui.select id="parent_id" name="parent_id" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''" :invalid="$errors->has('parent_id')">
                    <option value="">{{ __('word.no_parent') }}</option>
                    @foreach ($parentOptions as $parentOption)
                        <option value="{{ $parentOption->id }}" @selected(old('parent_id', $unit?->parent_id) === $parentOption->id)>
                            {{ $parentOption->name }} — {{ $parentOption->level?->name }}
                        </option>
                    @endforeach
                </x-ui.select>
            </x-ui.field>
        </div>

        <x-ui.field name="description" :label="__('word.description')">
            <x-ui.textarea id="description" name="description" placeholder="{{ __('word.description') }}" x-bind:readonly="submitting" rows="3" :invalid="$errors->has('description')">{{ old('description', $unit?->description) }}</x-ui.textarea>
        </x-ui.field>

        <div class="space-y-3" x-data="{
            selected: @js($selectedUsers),
            all: @js($userIds),
            toggleAll(checked) { this.selected = checked ? [...this.all] : []; },
        }" x-bind:class="submitting ? 'pointer-events-none opacity-60' : ''">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">{{ __('word.members') }}</h2>
                    <p class="text-muted-foreground mt-1 text-xs">{{ __('message.management.units.form.members_hint') }}</p>
                </div>

                @if (count($userIds) > 0)
                    <label class="border-input flex cursor-pointer items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-medium">
                        <input type="checkbox" class="border-input accent-primary h-4 w-4 rounded" x-on:change="toggleAll($event.target.checked)" @checked(count($selectedUsers) === count($userIds) && count($userIds) > 0) :checked="selected.length === all.length && all.length > 0" />
                        {{ __('word.select_all') }}
                    </label>
                @endif
            </div>

            @if ($users->isEmpty())
                <p class="text-muted-foreground text-xs">{{ __('message.management.units.form.no_users') }}</p>
            @else
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($users as $user)
                        <x-ui.checkbox name="users[]" value="{{ $user->id }}" x-model="selected" :label="$user->name" :description="$user->email . ' · ' . __('word.' . $user->status)" :checked="in_array($user->id, $selectedUsers, true)" />
                    @endforeach
                </div>
            @endif

            @error('users')
                <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
            @enderror

            @error('users.*')
                <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 border-t pt-5">
            <x-ui.button :href="route('management.units.index')" variant="outline">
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
