@props([
    'name',
    'status',
    'tone' => 'ok',
    'detail' => null,
    'href' => null,
    'action' => null,
])

@php
    [$color, $icon] = match ($tone) {
        'warning' => ['amber', 'clock'],
        'critical' => ['red', 'exclamation-triangle'],
        'info' => ['zinc', 'information-circle'],
        default => ['green', 'check-circle'],
    };
@endphp

<div {{ $attributes->class('flex min-w-0 flex-col gap-1.5 rounded-xl border border-zinc-200 bg-white px-4 py-3.5 dark:border-white/10 dark:bg-zinc-900') }}>
    <div class="flex items-center justify-between gap-3">
        <span class="min-w-0 text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $name }}</span>
        <flux:badge size="sm" variant="pill" :color="$color" :icon="$icon" class="shrink-0">{{ $status }}</flux:badge>
    </div>

    @if (filled($detail))
        <span class="text-[13px] text-zinc-600 dark:text-zinc-400">{{ $detail }}</span>
    @endif

    @if (filled($href) && filled($action))
        <flux:link :href="$href" wire:navigate class="text-[13px] font-medium">{{ $action }}</flux:link>
    @endif
</div>
