@props([
    'items' => [],
    'variant' => 'horizontal',
    'label' => null,
])

@php
    $vertical = $variant === 'vertical';
    $label ??= __('lnx-ui::components.page_tabs');
@endphp

<nav
    aria-label="{{ $label }}"
    {{ $attributes->class([
        'max-w-full overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden',
        'border-b border-zinc-200 dark:border-zinc-700' => ! $vertical,
        'lg:overflow-visible' => $vertical,
    ]) }}
>
    <ul @class([
        'flex gap-1',
        '-mb-px gap-4' => ! $vertical,
        'lg:flex-col' => $vertical,
    ])>
        @foreach ($items as $item)
            @php
                $current = (bool) ($item['current'] ?? false);
                $badge = $item['badge'] ?? null;
                $icon = $item['icon'] ?? null;
            @endphp

            <li class="shrink-0">
                <a
                    href="{{ $item['href'] ?? '#' }}"
                    wire:navigate
                    @if ($current) aria-current="page" @endif
                    @class([
                        'inline-flex items-center gap-2 whitespace-nowrap text-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
                        'h-10 border-b-2 px-1' => ! $vertical,
                        'border-accent font-medium text-zinc-900 dark:text-white' => ! $vertical && $current,
                        'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200' => ! $vertical && ! $current,
                        'h-9 w-full rounded-lg px-3 lg:h-10' => $vertical,
                        'bg-accent/10 font-medium text-accent-content' => $vertical && $current,
                        'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200' => $vertical && ! $current,
                    ])
                >
                    @if (filled($icon))
                        <flux:icon :icon="$icon" variant="micro" class="shrink-0" />
                    @endif

                    <span>{{ $item['label'] ?? '' }}</span>

                    @if (filled($badge))
                        <span @class([
                            'ms-auto rounded-full px-1.5 py-0.5 text-xs font-medium leading-none',
                            'bg-accent/10 text-accent-content' => $current,
                            'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' => ! $current,
                        ])>{{ $badge }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>
