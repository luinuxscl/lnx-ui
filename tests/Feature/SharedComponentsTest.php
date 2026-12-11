<?php

use Illuminate\Support\Facades\Blade;

it('renders the stat component', function () {
    $html = Blade::render('<x-lnx-ui::stat label="Users" value="1,234" icon="users" color="blue" />');

    expect($html)
        ->toContain('Users')
        ->toContain('1,234');
});

it('renders the stat card wrapping the stat component', function () {
    $html = Blade::render('<x-lnx-ui::stat-card label="Users" value="1,234" icon="users" />');

    expect($html)
        ->toContain('Users')
        ->toContain('1,234')
        ->not->toContain('<a ');
});

it('renders the zinc tone on the stat icon instead of falling back to the accent', function () {
    $html = Blade::render('<x-lnx-ui::stat label="Archived" value="8" icon="no-symbol" color="zinc" />');

    expect($html)
        ->toContain('bg-zinc-100 text-zinc-600')
        ->toContain('dark:bg-zinc-500/15 dark:text-zinc-400');
});

it('turns the stat card into a link and marks the active filter', function () {
    $link = Blade::render('<x-lnx-ui::stat-card label="Users" value="1,234" icon="users" href="/users" />');
    $active = Blade::render('<x-lnx-ui::stat-card label="Users" value="1,234" icon="users" href="/users" active />');

    expect($link)
        ->toContain('href="/users"')
        ->not->toContain('aria-current');

    expect($active)
        ->toContain('href="/users"')
        ->toContain('aria-current="page"')
        ->toContain('ring-accent/40');
});

it('renders the statistics panel with its title, accessible group and slot', function () {
    $html = Blade::render(
        '<x-lnx-ui::statistics-panel title="Statistics"><p>metric</p></x-lnx-ui::statistics-panel>'
    );

    expect($html)
        ->toContain('Statistics')
        ->toContain('metric')
        ->toContain('role="group"')
        ->toContain('aria-label="Statistics"');
});

it('renders only the metrics when no title is given', function () {
    $html = Blade::render(
        '<x-lnx-ui::statistics-panel updated-label="Updated 1 month ago"><x-slot:actions><button>Export</button></x-slot:actions><p>metric</p></x-lnx-ui::statistics-panel>'
    );

    expect($html)
        ->toContain('metric')
        ->toContain('grid-cols-12')
        ->not->toContain('aria-label')
        ->not->toContain('Export')
        ->not->toContain('cursor-help');
});

it('shows the update metadata only when a label is given', function () {
    $withLabel = Blade::render(
        '<x-lnx-ui::statistics-panel title="Statistics" updated-label="Updated 1 month ago" updated-icon="clock" />'
    );
    $withoutLabel = Blade::render('<x-lnx-ui::statistics-panel title="Statistics" />');

    expect($withLabel)
        ->toContain('Updated 1 month ago')
        ->toContain('aria-label="Updated 1 month ago"')
        ->toContain('cursor-help');

    expect($withoutLabel)->not->toContain('cursor-help');
});

it('renders the header actions slot and the empty state', function () {
    $actions = Blade::render(
        '<x-lnx-ui::statistics-panel title="Statistics"><x-slot:actions><button>Export</button></x-slot:actions><p>metric</p></x-lnx-ui::statistics-panel>'
    );
    $empty = Blade::render(
        '<x-lnx-ui::statistics-panel title="Statistics"><x-slot:empty><p>no data</p></x-slot:empty></x-lnx-ui::statistics-panel>'
    );

    expect($actions)->toContain('Export');
    expect($empty)
        ->toContain('no data')
        ->not->toContain('grid-cols-12');
});

it('renders the tool card and marks external links', function () {
    $internal = Blade::render('<x-lnx-ui::tool-card title="Chat" description="Talk" icon="chat-bubble-left-right" href="/chat" />');
    $external = Blade::render('<x-lnx-ui::tool-card title="Repo" description="Code" icon="users" href="https://example.com" external />');

    expect($internal)
        ->toContain('Chat')
        ->toContain('wire:navigate')
        ->not->toContain('target="_blank"');

    expect($external)
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"');
});

it('renders the placeholder pattern', function () {
    $html = Blade::render('<x-lnx-ui::placeholder-pattern id="demo" />');

    expect($html)->toContain('pattern-demo');
});

it('renders the auth header', function () {
    $html = Blade::render('<x-lnx-ui::auth-header title="Log in" description="Welcome back" />');

    expect($html)
        ->toContain('Log in')
        ->toContain('Welcome back');
});

it('renders the auth session status only when a status exists', function () {
    $withStatus = Blade::render('<x-lnx-ui::auth-session-status status="Sent!" />');
    $withoutStatus = Blade::render('<x-lnx-ui::auth-session-status :status="null" />');

    expect($withStatus)->toContain('Sent!');
    expect(trim($withoutStatus))->toBe('');
});

it('renders the page header with title, subtitle and actions', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lnx-ui::page-header
            title="Users"
            subtitle="Manage accounts."
            icon="users"
            color="blue"
        >
            <x-slot:actions><button>Export</button></x-slot:actions>
        </x-lnx-ui::page-header>
    BLADE);

    expect($html)
        ->toContain('Users')
        ->toContain('Manage accounts.')
        ->toContain('Export')
        ->toContain('<h1');
});

it('renders the page header eyebrow as text or slot', function () {
    $text = Blade::render('<x-lnx-ui::page-header title="Dashboard" eyebrow="Monday, November 2, 2026" />');

    $slot = Blade::render(<<<'BLADE'
        <x-lnx-ui::page-header title="Dashboard">
            <x-slot:eyebrow><time datetime="2026-11-02">Monday, November 2, 2026</time></x-slot:eyebrow>
        </x-lnx-ui::page-header>
    BLADE);

    $without = Blade::render('<x-lnx-ui::page-header title="Dashboard" />');

    expect($text)
        ->toContain('Monday, November 2, 2026')
        ->toContain('mb-1 text-sm font-semibold')
        ->and($slot)
        ->toContain('<time datetime="2026-11-02">')
        ->and($without)
        ->not->toContain('mb-1 text-sm font-semibold');
});

it('does not render a breadcrumb trail', function () {
    $html = Blade::render('<x-lnx-ui::page-header title="Users" />');

    expect($html)
        ->toContain('Users')
        ->not->toContain('wire:navigate');
});

it('keeps the page header actions within the header width', function () {
    $html = Blade::render('<x-lnx-ui::page-header title="Ficha"><x-slot:actions><button>Retirar</button></x-slot:actions></x-lnx-ui::page-header>');

    expect($html)->toContain('max-w-full shrink-0 flex-wrap');
});
