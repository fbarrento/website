<?php

declare(strict_types=1);

const THEME_BUTTON = 'button.om-bar-btn[aria-haspopup="dialog"]:not([aria-label="Search"])';

it('applies the theme chosen with the arrow keys and enter, and remembers it', function (): void {
    $page = visit('/');

    openThemePicker($page)
        ->assertVisible('.om-carousel')
        ->assertSeeIn('.om-carousel-name', 'Tokyo Night')
        ->keys('.om-slide.is-current', 'ArrowRight')
        ->assertSeeIn('.om-carousel-name', 'Catppuccin')
        ->keys('.om-slide.is-current', 'Enter')
        ->assertMissing('.om-carousel')
        ->assertScript('document.documentElement.dataset.theme', 'catppuccin')
        ->assertScript("localStorage.getItem('theme')", 'catppuccin')
        ->assertSeeIn(THEME_BUTTON, 'catppuccin');

    $page->refresh()
        ->assertScript('document.documentElement.dataset.theme', 'catppuccin')
        ->assertNoJavaScriptErrors();
});

it('closes on escape without changing the theme', function (): void {
    $page = openThemePicker(visit('/'))
        ->keys('.om-slide.is-current', 'ArrowRight')
        ->keys('.om-slide.is-current', 'Escape');

    waitUntil($page, "document.activeElement?.matches('".addslashes(THEME_BUTTON)."')")
        ->assertMissing('.om-carousel')
        ->assertScript('document.documentElement.dataset.theme', 'tokyo-night');
});

it('wraps around and jumps with home and end', function (): void {
    openThemePicker(visit('/'))
        ->keys('.om-slide.is-current', 'ArrowLeft')
        ->assertSeeIn('.om-carousel-name', 'Kanagawa')
        ->keys('.om-slide.is-current', 'Home')
        ->assertSeeIn('.om-carousel-name', 'Tokyo Night')
        ->keys('.om-slide.is-current', 'End')
        ->assertSeeIn('.om-carousel-name', 'Kanagawa');
});

it('moves with the mouse wheel or trackpad', function (): void {
    $page = openThemePicker(visit('/'));

    $page->script("document.querySelector('.om-carousel-track').dispatchEvent(new WheelEvent('wheel', { deltaY: 100, bubbles: true, cancelable: true }))");

    $page->assertSeeIn('.om-carousel-name', 'Catppuccin');
});

it('moves with a sideways swipe without applying the theme', function (): void {
    $page = openThemePicker(visit('/')->on()->mobile());

    $page->script(<<<'JS'
        (() => {
            const track = document.querySelector('.om-carousel-track');
            const at = (type, x) => track.dispatchEvent(new PointerEvent(type, { pointerId: 1, button: 0, clientX: x, clientY: 300, bubbles: true }));
            at('pointerdown', 300);
            at('pointermove', 250);
            at('pointermove', 150);
            at('pointerup', 150);
        })()
    JS);

    $page->assertSeeIn('.om-carousel-name', 'Catppuccin')
        ->assertVisible('.om-carousel')
        ->assertScript('document.documentElement.dataset.theme', 'tokyo-night');
});
