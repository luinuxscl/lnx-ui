@props([
    'series' => [],
    'labels' => [],
    'titles' => [],
    'label',
    'height' => 180,
])

@php
    $values = array_values(array_map(fn ($v) => max(0, (float) $v), (array) $series));
    $labels = array_values((array) $labels);
    $titles = array_values((array) $titles);
    $peak = $values === [] ? 0 : max($values);

    // "Nice" ceiling: 1, 2 or 5 × 10^n, never below 1.
    $axisMax = 1;
    if ($peak > 1) {
        $magnitude = 10 ** (int) floor(log10($peak));
        foreach ([1, 2, 5, 10] as $step) {
            $axisMax = $step * $magnitude;
            if ($axisMax >= $peak) {
                break;
            }
        }
    }

    $fmt = fn ($n) => rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    $ticks = [$axisMax, $axisMax / 2, 0];
@endphp

<div {{ $attributes->class('min-w-0') }}>
<div class="flex min-w-0 gap-2" role="img" aria-label="{{ $label }}">
    <div class="flex shrink-0 flex-col justify-between text-right text-xs tabular-nums text-zinc-500 dark:text-zinc-400" style="height: {{ (int) $height }}px; min-width: 20px" aria-hidden="true">
        @foreach ($ticks as $tick)
            <span class="leading-none">{{ $fmt($tick) }}</span>
        @endforeach
    </div>

    <div class="min-w-0 flex-1">
        <div class="relative border-b border-zinc-300 dark:border-white/20" style="height: {{ (int) $height }}px">
            <div class="pointer-events-none absolute inset-x-0 top-0 border-t border-zinc-100 dark:border-white/10"></div>
            <div class="pointer-events-none absolute inset-x-0 top-1/2 border-t border-zinc-100 dark:border-white/5"></div>

            <div class="relative flex h-full items-end gap-0.5">
                @foreach ($values as $i => $value)
                    <div
                        class="flex-1 rounded-t-[4px] bg-accent hover:opacity-75"
                        style="height: {{ round($value / $axisMax * 100, 2) }}%"
                        title="{{ $titles[$i] ?? (($labels[$i] ?? $i + 1).': '.$fmt($value)) }}"
                    ></div>
                @endforeach
            </div>
        </div>

        <div class="mt-1.5 flex gap-0.5 text-center text-xs text-zinc-500 dark:text-zinc-400">
            @foreach ($values as $i => $value)
                <span class="min-w-0 flex-1 truncate">{{ $labels[$i] ?? '' }}</span>
            @endforeach
        </div>
    </div>
</div>

    <table class="sr-only">
        <tbody>
            @foreach ($values as $i => $value)
                <tr>
                    <th scope="row">{{ $labels[$i] ?? $i + 1 }}</th>
                    <td>{{ $fmt($value) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
