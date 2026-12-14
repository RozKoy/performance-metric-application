@props(['href', 'active' => false])

@php
    $classes = ['group flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors', 'text-muted-foreground hover:bg-accent hover:text-accent-foreground', 'bg-accent text-accent-foreground' => $active];
@endphp

<a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->class($classes) }}>
    {{ $slot }}
</a>
