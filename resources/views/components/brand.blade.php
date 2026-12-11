@props([
    'showName' => true,
])

<div {{ $attributes->class(['inline-flex min-w-0 items-center gap-2.5']) }}>
    <span class="bg-primary text-primary-foreground grid h-9 w-9 shrink-0 place-items-center rounded-lg shadow-sm">
        <x-lucide-chart-line class="h-5 w-5" />
    </span>

    @if ($showName)
        <span class="truncate text-sm font-semibold tracking-tight">{{ config('app.name') }}</span>
    @endif
</div>
