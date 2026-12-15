@props(['action', 'method' => 'DELETE', 'title', 'message' => null, 'confirmLabel' => null])

<div
    class="inline-flex" x-data="{ open: false }" x-init="$watch('open', (value) => { if (value) $nextTick(() => $refs.cancel?.focus()); })">
    {{ $trigger }}

    <template x-teleport="body">
        <div class="z-60 fixed inset-0 flex items-center justify-center bg-black/50 p-4 sm:p-6" aria-modal="true" aria-label="{{ $title }}" x-show="open" x-cloak x-transition.opacity @click.self="open = false" @keydown.escape.window="open = false" role="dialog">
            <div class="bg-card text-card-foreground w-full max-w-md rounded-xl border p-6 shadow-lg">
                <div class="flex items-start gap-4">
                    <span class="bg-destructive/10 text-destructive grid h-10 w-10 shrink-0 place-items-center rounded-full">
                        <x-lucide-triangle-alert class="h-5 w-5" />
                    </span>

                    <div class="space-y-1.5">
                        <h2 class="text-lg font-semibold tracking-tight">{{ $title }}</h2>

                        @if ($message)
                            <p class="text-muted-foreground text-sm leading-6">{{ $message }}</p>
                        @endif
                    </div>
                </div>

                <form class="mt-6 flex flex-wrap items-center justify-end gap-2" action="{{ $action }}" x-data="{ submitting: false }" @submit="submitting = true" method="POST">
                    @csrf

                    @method($method)

                    <x-ui.button type="button" x-ref="cancel" @click="open = false" variant="outline">
                        {{ __('word.cancel') }}
                    </x-ui.button>

                    <x-ui.button type="submit" class="gap-2" x-bind:disabled="submitting" variant="destructive">
                        <x-lucide-loader-circle class="h-4 w-4 animate-spin" x-show="submitting" x-cloak />
                        <x-lucide-trash-2 class="h-4 w-4" x-show="! submitting" />
                        <span x-show="! submitting">{{ $confirmLabel ?? __('word.delete') }}</span>
                        <span x-show="submitting" x-cloak>{{ __('word.deleting') }}</span>
                    </x-ui.button>
                </form>
            </div>
        </div>
    </template>
</div>
