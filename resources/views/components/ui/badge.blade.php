@props([
    'variant' => 'default',
])

@php
    $variants = [
        'default' => 'border-transparent bg-primary text-primary-foreground',
        'secondary' => 'border-transparent bg-secondary text-secondary-foreground',
        'outline' => 'text-foreground',
        'destructive' => 'border-transparent bg-destructive text-destructive-foreground',
        'success' => 'border-transparent bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
        'warning' => 'border-transparent bg-amber-500/15 text-amber-700 dark:text-amber-300',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-xs font-medium', $variants[$variant] ?? $variants['default']]) }}>
    {{ $slot }}
</span>
