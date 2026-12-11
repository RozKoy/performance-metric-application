@php
    $current = app()->getLocale();
    $currentLabel = config('localization.supported.' . $current, strtoupper($current));
@endphp

<x-ui.dropdown width="w-52">
    <x-slot:trigger>
        <x-ui.button class="text-muted-foreground gap-2" x-bind:aria-label="'{{ __('word.language') }}'" @click="open = ! open" variant="ghost" size="sm">
            <x-lucide-languages class="h-4 w-4" />
            <span class="hidden sm:inline">{{ $currentLabel }}</span>
            <x-lucide-chevron-down class="h-3.5 w-3.5" />
        </x-ui.button>
    </x-slot:trigger>

    @foreach (config('localization.supported') as $locale => $label)
        <form action="{{ route('locale.update') }}" method="POST">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">

            <x-ui.dropdown-item type="submit" @click="open = false" :active="$locale === $current">
                <span class="text-muted-foreground text-xs font-semibold uppercase">{{ $locale }}</span>
                <span>{{ $label }}</span>

                @if ($locale === $current)
                    <x-lucide-check class="ml-auto h-4 w-4" />
                @endif
            </x-ui.dropdown-item>
        </form>
    @endforeach
</x-ui.dropdown>
