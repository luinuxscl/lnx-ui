<?php

use Illuminate\Support\Facades\Blade;

function pageTabsItems(): array
{
    return [
        ['label' => 'General', 'href' => '/admin/general', 'current' => true],
        ['label' => 'Usuarios', 'href' => '/admin/users', 'badge' => '12'],
        ['label' => 'Roles', 'href' => '/admin/roles', 'icon' => 'shield-check'],
    ];
}

it('renders the horizontal variant with links, badge and aria-label', function () {
    $html = Blade::render('<x-lnx-ui::page-tabs :items="$items" label="Secciones de usuarios" />', ['items' => pageTabsItems()]);

    expect($html)
        ->toContain('<nav')
        ->toContain('aria-label="Secciones de usuarios"')
        ->toContain('href="/admin/general"')
        ->toContain('href="/admin/users"')
        ->toContain('href="/admin/roles"')
        ->toContain('wire:navigate')
        ->toContain('>12</span>')
        ->toContain('border-b-2')
        ->not->toContain('lg:flex-col');

    expect(substr_count($html, 'aria-current="page"'))->toBe(1);
    expect($html)->toMatch('/href="\/admin\/general"[^>]*aria-current="page"/s');
});

it('renders the vertical variant', function () {
    $html = Blade::render('<x-lnx-ui::page-tabs :items="$items" variant="vertical" />', ['items' => pageTabsItems()]);

    expect($html)
        ->toContain('lg:flex-col')
        ->toContain('bg-accent/10')
        ->toContain('href="/admin/users"')
        ->toContain('>12</span>');

    expect(substr_count($html, 'aria-current="page"'))->toBe(1);
});

it('uses the translated default aria-label', function () {
    app()->setLocale('en');
    expect(Blade::render('<x-lnx-ui::page-tabs :items="$items" />', ['items' => pageTabsItems()]))
        ->toContain('aria-label="Sections"');

    app()->setLocale('es');
    expect(Blade::render('<x-lnx-ui::page-tabs :items="$items" />', ['items' => pageTabsItems()]))
        ->toContain('aria-label="Secciones"');
});

it('marks no item as current when none is active', function () {
    $items = [['label' => 'A', 'href' => '/a'], ['label' => 'B', 'href' => '/b']];

    expect(Blade::render('<x-lnx-ui::page-tabs :items="$items" />', ['items' => $items]))
        ->not->toContain('aria-current');
});
