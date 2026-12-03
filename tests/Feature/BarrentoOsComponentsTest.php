<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

it('renders a focused window with its label', function (): void {
    $this->blade('<x-os.window label="Terminal" focused>hi</x-os.window>')
        ->assertSee('class="om-window is-focused"', false)
        ->assertSee('aria-label="Terminal"', false)
        ->assertSee('hi');
});

it('renders a side window without focus', function (): void {
    $this->blade('<x-os.window label="Side" sm>x</x-os.window>')
        ->assertSee('class="om-window om-window-sm"', false)
        ->assertDontSee('is-focused');
});

it('renders a prompt without typing the glyph', function (): void {
    $this->blade('<x-os.prompt>whoami</x-os.prompt>')
        ->assertSee('<span class="om-prompt">whoami</span>', false)
        ->assertDontSee('❯');
});

it('marks the current workspace in the waybar', function (): void {
    $this->blade('<x-os.waybar :current="2" />')
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false)
        ->assertSee('· Portugal')
        ->assertSee('tokyo-night');
});

it('renders the status line with an optional end slot', function (): void {
    $this->blade('<x-os.status-line file="~/writing" filetype="dir"><x-slot:end>all posts →</x-slot:end></x-os.status-line>')
        ->assertSeeInOrder(['NORMAL', '~/writing', 'dir', 'all posts →']);

    $this->blade('<x-os.status-line file="post.md" />')
        ->assertDontSee('class="end"', false);
});

it('renders the component preview page', function (): void {
    $this->view('design.preview')->assertSee('om-tiles')->assertSee('om-bar');
});

it('only serves the component preview locally', function (): void {
    $this->get('/_design')->assertNotFound();
});

it('renders the name with its cursor', function (): void {
    $this->blade('<x-os.name>Francisco</x-os.name>')
        ->assertSee('<span class="om-name">Francisco<span class="om-cursor" aria-hidden="true"></span>', false);
});

it('renders the barrento os layout with the waybar and overlays', function (): void {
    $this->view('design.preview')
        ->assertSee('data-theme="tokyo-night"', false)
        ->assertSee('class="om-bar sticky top-0 z-30"', false)
        ->assertSee('id="om-config"', false)
        ->assertSee('class="om-launcher', false);
});

it('puts the waybar on the home page with workspace 1 active', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('class="om-bar sticky top-0 z-30"', false)
        ->assertSeeInOrder(['aria-label="1 home"', 'aria-current="page"', 'aria-label="2 writing"'], false);
});

it('marks workspace 2 on the blog', function (): void {
    $this->get('/blog')
        ->assertOk()
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false);
});

it('leaves every workspace inactive outside home and blog', function (): void {
    $this->blade('<x-os.waybar />')->assertDontSee('aria-current', false);
});

it('renders fastfetch with a masked portrait, facts and swatches', function (): void {
    $this->blade('<x-os.fetch :facts="[\'os\' => \'Portugal\', \'role\' => \'Engineer\']" />')
        ->assertSee('role="img"', false)
        ->assertSee("mask-image: url('".asset('images/portrait-mask.png')."')", false)
        ->assertSeeInOrder(['<dt>os</dt>', '<dd>Portugal</dd>', '<dt>role</dt>', '<dd>Engineer</dd>'], false)
        ->assertSeeInOrder(['var(--accent)', 'var(--accent-2)', 'var(--green)', 'var(--yellow)', 'var(--text)', 'var(--text-muted)', 'var(--border)', 'var(--bg)'], false)
        ->assertDontSee('<img', false);
});

it('pads now.log tags to the same width', function (): void {
    $this->blade('<x-os.now-log :lines="[[\'lead\', \'the team\'], [\'build\', \'a thing\']]" />')
        ->assertSee('tail -f now.log')
        ->assertSee('<span class="t-lead">[lead]&nbsp;</span> the team', false)
        ->assertSee('<span class="t-build">[build]</span> a thing', false);
});

it('renders a post cover with a muted shell prompt', function (): void {
    $this->blade('<x-os.post-cover code="composer require x" path="~/writing/x.md" tag="#001 · testing" shell />')
        ->assertSeeInOrder(['~/writing/x.md', '<span class="om-muted">$</span> composer require x', '#001 · testing'], false);
});

it('renders the small post cover as code only', function (): void {
    $this->blade('<x-os.post-cover code="Foo::bar()" path="~/writing/x.md" tag="#001" sm />')
        ->assertSee('class="om-cover is-sm"', false)
        ->assertSee('Foo::bar()')
        ->assertDontSee('~/writing/x.md')
        ->assertDontSee('#001');
});

it('renders a post card as one link with an iso date', function (): void {
    $this->blade('<x-os.post-card href="/blog/x" title="A title" :date="now()->setDate(2025, 11, 2)" code="x()" />')
        ->assertSee('<a href="/blog/x" class="om-card">', false)
        ->assertSee('<time class="om-card-date" datetime="2025-11-02">2025-11-02</time>', false)
        ->assertSee('A title');
});

it('renders a post row with date and tag', function (): void {
    $this->blade('<x-os.post-row href="/blog/x" title="Short" date="2025-11-12" code="x()" tag="testing" />')
        ->assertSee('class="om-row"', false)
        ->assertSeeInOrder(['om-cover is-sm', 'Short', '2025-11-12', '· testing'], false);
});

it('renders the name as a heading when asked', function (): void {
    $this->blade('<x-os.name tag="h1">A<br />B</x-os.name>')
        ->assertSee('<h1 class="om-name">A<br />B<span class="om-cursor" aria-hidden="true"></span>', false);
});

it('gives a post row a phone title and file name when passed', function (): void {
    $this->blade('<x-os.post-row href="/x" title="Short" full-title="Short: and long" date="2025-11-12" code="x()" path="~/writing/x.md" />')
        ->assertSeeInOrder(['om-cover-path">x.md', 'om-row-short">Short', 'om-row-full">Short: and long'], false);
});

it('names the active theme in the footer', function (): void {
    $this->blade('<x-os.footer />')
        ->assertDontSee('id="about"', false)
        ->assertSee('theme: <span x-text="$store.os.theme">tokyo-night</span>', false)
        ->assertSee('inspired by');
});

it('lists elsewhere, the site and the stack in the footer', function (): void {
    config()->set('home.elsewhere', ['github' => 'https://github.com/someone', 'dev-null' => 'https://example.com/someone']);

    $this->blade('<x-os.footer exit=":wq" />')
        ->assertSeeInOrder(['ls ~/elsewhere', 'href="https://github.com/someone" rel="me noopener"', 'github/ ↗', 'dev-null/ ↗'], false)
        ->assertSeeInOrder([
            'ls ~',
            'href="'.route('prezet.index').'"', 'writing/',
            'href="'.route('projects').'"', 'projects/',
            'href="'.route('prezet.page', 'about').'"', 'about.md',
            'href="'.route('prezet.page', 'sponsor').'"', 'sponsor.md',
            'href="'.route('prezet.page', 'subscribe').'"', 'subscribe*',
        ], false)
        ->assertSeeInOrder(['uname -a', 'laravel · prezet · livewire', 'omarchy ↗', ':wq', 'made in portugal'], false);
});

it('lets a fastfetch fact link', function (): void {
    $this->blade('<x-os.fetch :facts="[\'host\' => \'[uScore](https://uscore.no)\', \'os\' => \'<b>x</b>\']" />')
        ->assertSee('<dd><a href="https://uscore.no">uScore</a></dd>', false)
        ->assertSee('&lt;b&gt;x&lt;/b&gt;', false);
});

it('opens the launcher and theme picker from the waybar', function (): void {
    $this->blade('<x-os.waybar />')
        ->assertSee('$store.os.openLauncher($el)', false)
        ->assertSee('$store.os.openPicker($el)', false);
});

it('renders the launcher config with posts, projects, pages and the theme command', function (): void {
    publishPost('factories', '2025-11-02');

    $html = $this->blade('<x-os.overlays />');
    preg_match('#<script type="application/json" id="om-config">(.*?)</script>#s', (string) $html, $m);
    $config = json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);

    expect($config['themes'])->toBe(config('barrento-os.themes'))
        ->and($config['labels'])->toBe(['Tokyo Night', 'Catppuccin', 'Gruvbox', 'Everforest', 'Rose Pine', 'Kanagawa'])
        ->and($config['storageKey'])->toBe('theme')
        ->and($config['searchUrl'])->toBe(route('prezet.search'))
        ->and(collect($config['index'])->pluck('kind')->unique()->values()->all())->toBe(['post', 'project', 'page', 'command'])
        ->and(collect($config['index'])->firstWhere('kind', 'command'))->toMatchArray(['title' => 'switch theme', 'action' => 'theme']);
});

it('renders a carousel slide for every theme, painted in its own palette', function (): void {
    $html = $this->blade('<x-os.overlays />');

    foreach (config('barrento-os.themes') as $theme) {
        $html->assertSee('data-theme="'.$theme.'"', false);
    }

    $html->assertSee('x-data="omPicker"', false)
        ->assertSee('aria-label="Rose Pine"', false)
        ->assertSee('← → choose · enter apply · esc close')
        ->assertSee('role="combobox"', false)
        ->assertSee('x-trap.inert.noscroll', false);
});

it('renders the overlays on old prezet pages too', function (): void {
    $this->get('/blog')->assertOk()->assertSee('id="om-config"', false)->assertSee('om-carousel', false);
});

it('lets touch users swipe through the theme carousel', function (): void {
    $this->blade('<x-os.overlays />')
        ->assertSee('x-on:pointerdown="dragStart($event)"', false)
        ->assertSee('x-on:pointerup="dragEnd($event)"', false)
        ->assertSee('swipe to choose · tap to apply');
});

it('scrolls the theme carousel with the mouse wheel or trackpad', function (): void {
    $this->blade('<x-os.overlays />')->assertSee('x-on:wheel="wheel($event)"', false);
});

it('marks the bar glyphs so phones can size them up', function (): void {
    $this->blade('<x-os.waybar />')
        ->assertSee('<span class="om-bar-icon" aria-hidden="true">⌕</span>', false)
        ->assertSee('<span class="om-bar-icon" aria-hidden="true">◐</span>', false);
});

it('names each workspace inside its link', function (): void {
    $this->blade('<x-os.waybar />')
        ->assertSeeInOrder([
            'href="/"', '<span>1</span><span class="om-ws-label" aria-hidden="true">home</span>',
            'href="/blog"', 'writing',
            'href="/projects"', 'projects',
            'href="/sponsor"', 'sponsor',
            'href="/about"', 'about',
        ], false)
        ->assertDontSee('nvim');
});

it('shows the open file in the waybar', function (): void {
    $this->blade('<x-os.waybar file="~/sponsor.md" />')->assertSee('nvim ~/sponsor.md');
});

it('marks workspace 4 on the sponsor page', function (): void {
    Storage::fake('prezet');
    writeDocument('sponsor', 'content/pages/sponsor.md', ['slug' => 'sponsor', 'contentType' => 'page']);

    $this->get(route('prezet.page', ['slug' => 'sponsor']))
        ->assertOk()
        ->assertSeeInOrder(['aria-label="4 sponsor"', 'aria-current="page"'], false);
});

it('leaves the workspaces inactive on other pages', function (): void {
    Storage::fake('prezet');
    writeDocument('colophon', 'content/pages/colophon.md', ['slug' => 'colophon', 'contentType' => 'page']);

    $this->get(route('prezet.page', ['slug' => 'colophon']))
        ->assertOk()
        ->assertDontSee('aria-current="page"', false);
});
