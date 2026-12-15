@props(['required' => false])

<label {{ $attributes->class(['text-sm font-medium leading-none']) }}>
    {{ $slot }}
    @if ($required)
        <span class="text-destructive ml-0.5" aria-hidden="true">*</span>
    @endif
</label>
