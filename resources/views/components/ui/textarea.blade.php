@props([
    'invalid' => false,
])

<textarea @if ($invalid) aria-invalid="true" @endif {{ $attributes->class(['flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors', 'placeholder:text-muted-foreground', 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background', 'disabled:cursor-not-allowed disabled:opacity-50', 'border-destructive focus-visible:ring-destructive' => $invalid]) }}>{{ $slot }}</textarea>
