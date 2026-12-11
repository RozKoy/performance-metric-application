@props([
    'active' => false,
    'type' => 'button',
])

<button type="{{ $type }}" {{ $attributes->class(['flex w-full cursor-pointer items-center gap-2 rounded-md px-2 py-1.5 text-sm outline-none transition-colors', 'hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground', 'bg-accent text-accent-foreground' => $active]) }}>
    {{ $slot }}
</button>
