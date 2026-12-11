@props([
    'label',
    'value',
    'note' => null,
    'noteTone' => 'muted',
    'href' => null,
    'meter' => null,
    'meterLabel' => null,
])

@php
    $noteClasses = match ($noteTone) {
        'warning' => 'font-medium text-amber-700 dark:text-amber-400',
        'danger' => 'font-medium text-red-700 dark:text-red-400',
        'success' => 'text-emerald-700 dark:text-emerald-400',
        default => 'text-zinc-600 dark:text-zinc-400',
    };

    $hasMeter = is_numeric($meter);
    $meterPercent = $hasMeter ? max(0, min(100, (float) $meter)) : 0;

    $base = 'flex min-w-0 flex-col gap-1 rounded-xl border border-zinc-200 bg-white px-5 py-4 dark:border-white/10 dark:bg-transparent';
    $interactive = 'transition-colors hover:border-zinc-300 hover:bg-zinc-50 dark:hover:border-white/20 dark:hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $tag = filled($href) ? 'a' : 'div';
@endphp

<{{ $tag }}
    {{ $attributes->class([$base, $interactive => filled($href)]) }}
    @if (filled($href)) href="{{ $href }}" wire:navigate @endif
>
    <span class="text-[13px] text-zinc-600 dark:text-zinc-300">{{ $label }}</span>
    <span class="text-2xl font-semibold tabular-nums text-zinc-900 dark:text-zinc-100">{{ $value }}</span>

    @if (filled($note))
        <span @class(['text-[13px]', $noteClasses])>{{ $note }}</span>
    @endif

    @if ($hasMeter)
        <div
            role="img"
            @if (filled($meterLabel)) aria-label="{{ $meterLabel }}" @endif
            class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-white/10"
        >
            <div class="h-full rounded-full bg-accent" style="width: {{ $meterPercent }}%"></div>
        </div>
    @endif
</{{ $tag }}>
