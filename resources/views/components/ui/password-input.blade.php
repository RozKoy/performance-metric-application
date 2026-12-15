@props(['name', 'id' => null])

@php
    $id = $id ?? $name;
@endphp

<div class="relative" x-data="{ visible: false }">
    <input id="{{ $id }}" type="password" name="{{ $name }}" x-bind:type="visible ? 'text' : 'password'" @if ($errors->has($name)) aria-invalid="true" @endif {{ $attributes->class(['flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 pr-10 text-sm shadow-sm transition-colors', 'placeholder:text-muted-foreground', 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background', 'disabled:cursor-not-allowed disabled:opacity-50', 'border-destructive focus-visible:ring-destructive' => $errors->has($name)]) }} />

    <button type="button" class="text-muted-foreground hover:text-foreground focus-visible:ring-ring absolute inset-y-0 right-0 flex w-10 cursor-pointer items-center justify-center rounded-r-md transition-colors focus-visible:outline-none focus-visible:ring-2" data-tooltip="{{ __('word.show_password') }}" x-bind:aria-label="visible ? @js(__('word.hide_password')) : @js(__('word.show_password'))" x-bind:data-tooltip="visible ? @js(__('word.hide_password')) : @js(__('word.show_password'))" @click="visible = ! visible">
        <x-lucide-eye class="h-4 w-4" x-show="! visible" />
        <x-lucide-eye-off class="h-4 w-4" x-show="visible" x-cloak />
    </button>
</div>
