@php
    $toasts = [];

    if (session('status')) {
        $toasts[] = ['type' => 'success', 'message' => session('status')];
    }

    if (session('error')) {
        $toasts[] = ['type' => 'error', 'message' => session('error')];
    }

    if ($errors->any() && !session('error')) {
        $toasts[] = ['type' => 'error', 'message' => __('message.common.validation_error')];
    }
@endphp

<div class="z-100 pointer-events-none fixed inset-x-0 top-4 flex flex-col items-center gap-2 px-4 sm:items-end sm:px-6" aria-live="polite" aria-atomic="false" x-data="toastStack(@js($toasts))">
    <template x-for="toast in items" :key="toast.id">
        <div class="bg-popover text-popover-foreground pointer-events-auto w-full max-w-sm rounded-lg border p-4 shadow-lg" x-show="true" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0" x-transition:leave-end="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2">
            <div class="flex items-start gap-3">
                <x-lucide-circle-check class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" x-show="toast.type === 'success'" />
                <x-lucide-circle-alert class="text-destructive mt-0.5 h-5 w-5 shrink-0" x-show="toast.type !== 'success'" />

                <p class="flex-1 text-sm leading-5" x-text="toast.message"></p>

                <button type="button" class="text-muted-foreground hover:bg-accent hover:text-accent-foreground -mr-1 -mt-1 grid h-7 w-7 shrink-0 cursor-pointer place-items-center rounded-md transition-colors" data-tooltip="{{ __('word.close') }}" aria-label="{{ __('word.close') }}" @click="remove(toast.id)">
                    <x-lucide-x class="h-4 w-4" />
                </button>
            </div>
        </div>
    </template>
</div>
