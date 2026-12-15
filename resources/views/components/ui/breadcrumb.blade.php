@props(['items' => []])

<nav aria-label="{{ __('word.breadcrumb') }}">
    <ol class="text-muted-foreground flex flex-wrap items-center gap-1.5 text-sm">
        @foreach ($items as $item)
            @php
                $label = $item['label'] ?? '';
                $url = $item['url'] ?? null;
                $isLast = $loop->last;
            @endphp

            <li class="flex items-center gap-1.5">
                @unless ($loop->first)
                    <x-lucide-chevron-right class="text-muted-foreground/60 h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                @endunless

                @if ($url && !$isLast)
                    <a href="{{ $url }}" class="hover:text-foreground cursor-pointer transition-colors">{{ $label }}</a>
                @else
                    <span @class(['text-foreground font-medium' => $isLast]) @if ($isLast) aria-current="page" @endif>{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
