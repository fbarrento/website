<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

const SEARCH_BUTTON = 'button.om-bar-btn[aria-label="Search"]';

beforeEach(function (): void {
    Storage::fake('prezet');

    writeDocument('hello', 'content/articles/hello.md', ['title' => 'Hello browser'], "## A section\n\nBody.\n");
    publishPost('factories', '2025-02-01', ['title' => 'Stop writing arrays: use factories']);
});

it('opens from the bar with the search field focused', function (): void {
    openLauncher(visit('/'))
        ->assertVisible('#om-launcher-q')
        ->assertNoJavaScriptErrors();
});

it('toggles with ctrl+k', function (): void {
    $page = visit('/');

    waitUntil(
        $page->keys('nav[aria-label="Workspaces"] a[aria-current="page"]', 'Control+k'),
        "document.activeElement?.id === 'om-launcher-q'",
    );

    $page->keys('#om-launcher-q', 'Control+k')
        ->assertMissing('#om-launcher-q');
});

it('gives focus back to the search button on escape', function (): void {
    $page = openLauncher(visit('/'))->keys('#om-launcher-q', 'Escape');

    waitUntil($page, "document.activeElement?.matches('".addslashes(SEARCH_BUTTON)."')")
        ->assertMissing('#om-launcher-q');
});

it('filters posts as you type and opens the selected one with enter', function (): void {
    openLauncher(visit('/'))
        ->type('#om-launcher-q', 'arrays')
        ->assertSeeIn('#om-launcher-hits', 'Stop writing arrays')
        ->assertDontSeeIn('#om-launcher-hits', 'Hello browser')
        ->keys('#om-launcher-q', 'Enter')
        ->assertPathIs('/blog/factories');
});

it('moves the selection with the arrow keys', function (): void {
    openLauncher(visit('/'))
        ->type('#om-launcher-q', 'post')
        ->assertAttribute('#om-hit-0', 'aria-selected', 'true')
        ->keys('#om-launcher-q', 'ArrowDown')
        ->assertAttribute('#om-hit-1', 'aria-selected', 'true')
        ->assertAttribute('#om-launcher-q', 'aria-activedescendant', 'om-hit-1')
        ->keys('#om-launcher-q', 'ArrowUp')
        ->assertAttribute('#om-hit-0', 'aria-selected', 'true');
});

it('says when nothing matches', function (): void {
    openLauncher(visit('/'))
        ->type('#om-launcher-q', 'zzzz')
        ->assertSee('no matches for “zzzz”');
});

it('opens the theme picker from the switch theme command', function (): void {
    $page = openLauncher(visit('/'))
        ->type('#om-launcher-q', 'switch theme')
        ->keys('#om-launcher-q', 'Enter');

    waitUntil($page, "document.activeElement?.matches('.om-slide.is-current')")
        ->assertMissing('#om-launcher-q')
        ->assertVisible('.om-carousel');
});
