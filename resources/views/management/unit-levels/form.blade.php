<x-ui.card class="p-6">
    <form class="space-y-6" action="{{ $unitLevel ? route('management.unit-levels.update', $unitLevel) : route('management.unit-levels.store') }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
        @csrf

        @if ($unitLevel)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="code" required :label="__('word.code')">
                <x-ui.input id="code" type="text" name="code" value="{{ old('code', $unitLevel?->code) }}" placeholder="{{ __('word.code') }}" x-bind:readonly="submitting" autofocus :invalid="$errors->has('code')" />
            </x-ui.field>

            <x-ui.field name="name" required :label="__('word.name')">
                <x-ui.input id="name" type="text" name="name" value="{{ old('name', $unitLevel?->name) }}" placeholder="{{ __('word.name') }}" x-bind:readonly="submitting" :invalid="$errors->has('name')" />
            </x-ui.field>
        </div>

        <x-ui.field name="position" required :label="__('word.position')" :hint="__('message.management.unit_levels.position_hint')">
            <x-ui.input id="position" type="number" name="position" value="{{ old('position', $unitLevel?->position ?? 0) }}" x-bind:readonly="submitting" min="0" :invalid="$errors->has('position')" />
        </x-ui.field>

        <x-ui.field name="description" :label="__('word.description')">
            <x-ui.textarea id="description" name="description" placeholder="{{ __('word.description') }}" x-bind:readonly="submitting" rows="3" :invalid="$errors->has('description')">{{ old('description', $unitLevel?->description) }}</x-ui.textarea>
        </x-ui.field>

        <div class="flex flex-wrap items-center justify-end gap-2 border-t pt-5">
            <x-ui.button :href="route('management.unit-levels.index')" variant="outline">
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
