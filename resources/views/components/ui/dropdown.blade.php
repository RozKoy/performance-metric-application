@props([
    'align' => 'end',
    'width' => 'w-44',
])

<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
    <div>{{ $trigger }}</div>

    <div class="{{ $align === 'end' ? 'right-0' : 'left-0' }} {{ $width }} bg-popover text-popover-foreground absolute z-50 mt-2 rounded-lg border p-1 shadow-lg" x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1">
        {{ $slot }}
    </div>
</div>
