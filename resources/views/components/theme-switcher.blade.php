@php
    $themes = [['value' => 'system', 'label' => __('word.theme_system'), 'icon' => 'monitor'], ['value' => 'light', 'label' => __('word.theme_light'), 'icon' => 'sun'], ['value' => 'dark', 'label' => __('word.theme_dark'), 'icon' => 'moon']];
@endphp

<x-ui.dropdown width="w-44">
    <x-slot:trigger>
        <x-ui.button x-bind:aria-label="'{{ __('word.theme') }}'" @click="open = ! open" variant="ghost" size="icon">
            <x-lucide-sun class="h-4 w-4" x-show="$store.theme.value === 'light'" x-cloak />
            <x-lucide-moon class="h-4 w-4" x-show="$store.theme.value === 'dark'" x-cloak />
            <x-lucide-monitor class="h-4 w-4" x-show="$store.theme.value === 'system'" x-cloak />
        </x-ui.button>
    </x-slot:trigger>

    @foreach ($themes as $theme)
        <x-ui.dropdown-item x-bind:class="$store.theme.value === '{{ $theme['value'] }}' ? 'bg-accent text-accent-foreground' : ''" @click="$store.theme.set('{{ $theme['value'] }}'); open = false">
            @switch($theme['icon'])
                @case('sun')
                    <x-lucide-sun class="h-4 w-4" />
                @break

                @case('moon')
                    <x-lucide-moon class="h-4 w-4" />
                @break

                @default
                    <x-lucide-monitor class="h-4 w-4" />
            @endswitch

            <span>{{ $theme['label'] }}</span>

            <x-lucide-check class="ml-auto h-4 w-4" x-show="$store.theme.value === '{{ $theme['value'] }}'" x-cloak />
        </x-ui.dropdown-item>
    @endforeach
</x-ui.dropdown>
