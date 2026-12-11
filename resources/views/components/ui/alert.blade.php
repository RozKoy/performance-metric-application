@props([
    'variant' => 'default',
    'title' => null,
])

@php
    $variants = [
        'default' => 'border-border bg-muted/40 text-foreground',
        'destructive' => 'border-destructive/30 bg-destructive/10 text-destructive',
        'success' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
    ];
@endphp

<div role="alert" {{ $attributes->class(['rounded-lg border px-4 py-3 text-sm', $variants[$variant] ?? $variants['default']]) }}>
    <div class="flex items-start gap-3">
        @isset($icon)
            <div class="mt-0.5 shrink-0">{{ $icon }}</div>
        @endisset

        <div class="space-y-1">
            @if ($title)
                <p class="font-medium">{{ $title }}</p>
            @endif

            <div>{{ $slot }}</div>
        </div>
    </div>
</div>
