@props(['name', 'label' => null, 'hint' => null, 'required' => false])

<div {{ $attributes->class(['space-y-2']) }}>
    @if ($label)
        <x-ui.label :for="$name" :required="$required">{{ $label }}</x-ui.label>
    @endif

    {{ $slot }}

    @if ($hint && !$errors->has($name))
        <p class="text-muted-foreground text-xs">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-destructive text-sm font-medium" role="alert">{{ $message }}</p>
    @enderror
</div>
