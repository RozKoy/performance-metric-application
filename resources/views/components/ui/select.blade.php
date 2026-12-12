@props([
    'invalid' => false,
])

<select @if ($invalid) aria-invalid="true" @endif {{ $attributes->class(['flex h-10 w-full cursor-pointer rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors', 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background', 'disabled:cursor-not-allowed disabled:opacity-50', 'border-destructive focus-visible:ring-destructive' => $invalid]) }}>
    {{ $slot }}
</select>
