<?php

use Illuminate\Support\Facades\Blade;

function barChart(array $series, array $labels = [], array $titles = []): string
{
    return Blade::render(
        '<x-lnx-ui::bar-chart :series="$series" :labels="$labels" :titles="$titles" label="Requests" />',
        compact('series', 'labels', 'titles'),
    );
}

it('renders an accessible chart with bars and labels', function () {
    $html = barChart([10, 20], ['Mon', 'Tue']);

    expect($html)
        ->toContain('role="img"')->toContain('aria-label="Requests"')
        ->toContain('Mon')->toContain('Tue')
        ->toContain('height: 50%')->toContain('height: 100%');
});

it('scales the axis to a nice ceiling', function (array $series, string $max) {
    $html = barChart($series);

    expect($html)->toMatch('/>\s*'.preg_quote($max, '/').'\s*<\/span>/');
})->with([
    'max 34 -> 50' => [[34, 3], '50'],
    'max 0 -> 1' => [[0, 0], '1'],
    'max 7 -> 10' => [[7], '10'],
    'max 120 -> 200' => [[120], '200'],
]);

it('draws zero values with no height', function () {
    expect(barChart([0, 4], ['a', 'b']))->toContain('height: 0%');
});

it('uses titles as tooltips and falls back to label and value', function () {
    $withTitles = barChart([12], ['27 nov'], ['27 nov: 12 requests']);
    $fallback = barChart([12], ['27 nov']);

    expect($withTitles)->toContain('title="27 nov: 12 requests"')
        ->and($fallback)->toContain('title="27 nov: 12"');
});

it('adds a screen reader table with every value', function () {
    $html = barChart([12, 3], ['Mon', 'Tue']);

    expect($html)->toContain('<table class="sr-only">')
        ->toContain('<th scope="row">Mon</th>')->toContain('<td>12</td>')
        ->toContain('<td>3</td>');
});
