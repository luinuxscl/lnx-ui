<?php

use Illuminate\Support\Facades\Blade;

it('renders a tile with label, value and note as a div', function () {
    $html = Blade::render('<x-lnx-ui::kpi-tile label="Open" value="18" note="3 pending" data-test="kpi" />');

    expect($html)
        ->toContain('Open')->toContain('18')->toContain('3 pending')
        ->toContain('data-test="kpi"')
        ->toContain('<div')
        ->not->toContain('<a ');
});

it('turns the whole tile into a link with href', function () {
    $html = Blade::render('<x-lnx-ui::kpi-tile label="Open" value="18" href="/open" />');

    expect($html)->toContain('<a')->toContain('href="/open"')->toContain('hover:border-zinc-300');
});

it('applies the note tone', function () {
    $tone = fn (string $t) => Blade::render('<x-lnx-ui::kpi-tile label="L" value="1" note="n" note-tone="'.$t.'" />');

    expect($tone('warning'))->toContain('text-amber-700')
        ->and($tone('danger'))->toContain('text-red-700')
        ->and($tone('success'))->toContain('text-emerald-700')
        ->and($tone('muted'))->toContain('text-zinc-600');
});

it('renders an accessible meter clamped between 0 and 100', function () {
    $html = Blade::render('<x-lnx-ui::kpi-tile label="L" value="1" :meter="92" meter-label="SLA 92%" />');
    $over = Blade::render('<x-lnx-ui::kpi-tile label="L" value="1" :meter="150" />');
    $under = Blade::render('<x-lnx-ui::kpi-tile label="L" value="1" :meter="-5" />');
    $none = Blade::render('<x-lnx-ui::kpi-tile label="L" value="1" />');

    expect($html)->toContain('role="img"')->toContain('aria-label="SLA 92%"')->toContain('width: 92%')
        ->and($over)->toContain('width: 100%')
        ->and($under)->toContain('width: 0%')
        ->and($none)->not->toContain('role="img"');
});
