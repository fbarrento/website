<?php

declare(strict_types=1);

it('renders a focused window with its label', function () {
    $this->blade('<x-os.window label="Terminal" focused>hi</x-os.window>')
        ->assertSee('class="om-window is-focused"', false)
        ->assertSee('aria-label="Terminal"', false)
        ->assertSee('hi');
});

it('renders a side window without focus', function () {
    $this->blade('<x-os.window label="Side" sm>x</x-os.window>')
        ->assertSee('class="om-window om-window-sm"', false)
        ->assertDontSee('is-focused');
});

it('renders a prompt without typing the glyph', function () {
    $this->blade('<x-os.prompt>whoami</x-os.prompt>')
        ->assertSee('<span class="om-prompt">whoami</span>', false)
        ->assertDontSee('❯');
});

it('marks the current workspace in the waybar', function () {
    $this->blade('<x-os.waybar :current="2" />')
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false)
        ->assertSee('· Portugal')
        ->assertSee('tokyo-night');
});

it('renders the status line with an optional end slot', function () {
    $this->blade('<x-os.status-line file="~/writing" filetype="dir"><x-slot:end>all posts →</x-slot:end></x-os.status-line>')
        ->assertSeeInOrder(['NORMAL', '~/writing', 'dir', 'all posts →']);

    $this->blade('<x-os.status-line file="post.md" />')
        ->assertDontSee('class="end"', false);
});

it('renders the component preview page', function () {
    $this->view('design.preview')->assertSee('om-tiles')->assertSee('om-bar');
});

it('only serves the component preview locally', function () {
    $this->get('/_design')->assertNotFound();
});

it('renders the name with its cursor', function () {
    $this->blade('<x-os.name>Francisco</x-os.name>')
        ->assertSee('<span class="om-name">Francisco<span class="om-cursor" aria-hidden="true"></span>', false);
});

it('renders the barrento os layout with the waybar and search palette', function () {
    $this->view('design.preview')
        ->assertSee('data-theme="tokyo-night"', false)
        ->assertSee('class="om-bar sticky top-0 z-30"', false)
        ->assertSee('searchOpen', false);
});
