<?php

use Illuminate\Support\Facades\Blade;

it('renders a widget shell with its title, description, link and body', function () {
    $html = Blade::render(
        '<x-lnx-ui::widget title="Contacts" description="All contacts" href="/contacts" href-label="View all"><p>Body</p></x-lnx-ui::widget>'
    );

    expect($html)
        ->toContain('Contacts')
        ->toContain('All contacts')
        ->toContain('href="/contacts"')
        ->toContain('aria-label="View all"')
        ->toContain('Body');
});

it('renders the empty state when the widget has no content', function () {
    $html = Blade::render('<x-lnx-ui::widget title="Contacts" empty="No contacts yet." />');

    expect($html)->toContain('No contacts yet.');
});

it('renders the empty state when the slot only carries livewire block markers', function () {
    $html = Blade::render(
        '<x-lnx-ui::widget title="Contacts" empty="No contacts yet."><!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]--></x-lnx-ui::widget>'
    );

    expect($html)->toContain('No contacts yet.');
});

it('renders the actions slot next to the title', function () {
    $html = Blade::render(
        '<x-lnx-ui::widget title="Contacts"><x-slot:actions><a href="/new">New</a></x-slot:actions><p>Body</p></x-lnx-ui::widget>'
    );

    expect($html)
        ->toContain('New')
        ->toContain('Body');
});

it('renders the meta slot inline next to the title', function () {
    $html = Blade::render(
        '<x-lnx-ui::widget title="Health"><x-slot:meta><span data-test="pill">1 warning</span></x-slot:meta><p>Body</p></x-lnx-ui::widget>'
    );

    expect($html)
        ->toContain('data-test="pill"')
        ->toContain('flex flex-wrap items-center gap-3');
});

it('renders a text link instead of the arrow button with href-variant text', function () {
    $html = Blade::render(
        '<x-lnx-ui::widget title="Health" href="/health" href-variant="text" href-label="View detail"><p>Body</p></x-lnx-ui::widget>'
    );

    expect($html)
        ->toContain('href="/health"')
        ->toContain('View detail')
        ->toContain('text-[13px]')
        ->not->toContain('aria-label="View detail"');
});

it('falls back to the default label for the text link', function () {
    $html = Blade::render('<x-lnx-ui::widget title="Health" href="/health" href-variant="text"><p>Body</p></x-lnx-ui::widget>');

    expect($html)->toContain('View all');
});

it('keeps the full height by default and uses natural height with stretch false', function () {
    $stretched = Blade::render('<x-lnx-ui::widget title="A"><p>Body</p></x-lnx-ui::widget>');
    $natural = Blade::render('<x-lnx-ui::widget title="A" :stretch="false"><p>Body</p></x-lnx-ui::widget>');

    expect($stretched)->toContain('h-full')->not->toContain('self-start')
        ->and($natural)->toContain('self-start')->not->toContain('h-full');
});
