<?php

use Illuminate\Support\Facades\Blade;

it('renders name, status pill and detail with merged attributes', function () {
    $html = Blade::render('<x-lnx-ui::check-card name="Database" status="Operational" detail="12 ms" data-test="check" data-state="ok" />');

    expect($html)
        ->toContain('Database')->toContain('Operational')->toContain('12 ms')
        ->toContain('data-test="check"')->toContain('data-state="ok"');
});

it('renders the action link only with href and action', function () {
    $with = Blade::render('<x-lnx-ui::check-card name="Queue" status="Delayed" tone="warning" href="/queue" action="Review" />');
    $without = Blade::render('<x-lnx-ui::check-card name="Queue" status="Delayed" href="/queue" />');

    expect($with)->toContain('href="/queue"')->toContain('Review')
        ->and($without)->not->toContain('href="/queue"');
});

it('colors the pill by tone', function (string $tone, string $color) {
    $html = Blade::render('<x-lnx-ui::check-card name="N" status="S" tone="'.$tone.'" />');

    expect($html)->toContain($color);
})->with([
    'ok' => ['ok', 'green'],
    'warning' => ['warning', 'amber'],
    'critical' => ['critical', 'red'],
    'info' => ['info', 'zinc'],
]);
