@props([
    'variant' => 'default',
    'size' => 'default',
    'type' => 'button',
    'href' => null,
    'tooltip' => null,
])

@php
    $variants = [
        'default' => 'bg-primary text-primary-foreground shadow-sm hover:bg-primary/90',
        'secondary' => 'bg-secondary text-secondary-foreground shadow-sm hover:bg-secondary/80',
        'outline' => 'border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground',
        'ghost' => 'hover:bg-accent hover:text-accent-foreground',
        'destructive' => 'bg-destructive text-destructive-foreground shadow-sm hover:bg-destructive/90',
        'link' => 'text-primary underline-offset-4 hover:underline',
    ];

    $sizes = [
        'default' => 'h-10 px-4 py-2',
        'sm' => 'h-9 rounded-md px-3',
        'lg' => 'h-11 rounded-md px-8',
        'icon' => 'h-9 w-9',
    ];

    $tooltip ??= $size === 'icon' ? $attributes->get('aria-label') : null;

    $classes = ['inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors', 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background', 'disabled:pointer-events-none disabled:opacity-50', $variants[$variant] ?? $variants['default'], $sizes[$size] ?? $sizes['default']];
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($tooltip) data-tooltip="{{ $tooltip }}" @endif {{ $attributes->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if ($tooltip) data-tooltip="{{ $tooltip }}" @endif {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
