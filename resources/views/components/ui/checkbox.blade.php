@props([
    'label' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
])

<label @class([
    'flex items-start gap-3 rounded-lg border px-3 py-2.5 transition-colors',
    'cursor-pointer hover:bg-accent/50' => !$disabled,
    'cursor-not-allowed opacity-60' => $disabled,
])>
    <input type="checkbox" @checked($checked) @disabled($disabled) {{ $attributes->except(['label', 'description', 'checked', 'disabled'])->class(['mt-0.5 h-4 w-4 cursor-pointer rounded border-input accent-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background', 'cursor-not-allowed' => $disabled]) }} />

    @if ($label || $description)
        <span class="space-y-0.5">
            @if ($label)
                <span class="block text-sm font-medium">{{ $label }}</span>
            @endif

            @if ($description)
                <span class="text-muted-foreground block text-xs leading-5">{{ $description }}</span>
            @endif
        </span>
    @endif
</label>
