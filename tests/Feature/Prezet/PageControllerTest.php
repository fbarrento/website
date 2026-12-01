<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');
});

it('renders a published page', function (): void {
    writeDocument('sponsor', 'content/pages/sponsor.md', ['title' => 'Sponsor my work', 'contentType' => 'page', 'image' => 'pages-sponsor.webp'], "Thanks for **reading**.\n");

    $this->get(route('prezet.page', ['slug' => 'sponsor']))
        ->assertOk()
        ->assertSee('Sponsor my work')
        ->assertSee('<strong>reading</strong>', false)
        ->assertSee(route('prezet.image', ['path' => 'pages-sponsor.webp']), false);
});

it('does not render draft pages', function (): void {
    writeDocument('secret', 'content/pages/secret.md', ['contentType' => 'page', 'draft' => true]);

    $this->get(route('prezet.page', ['slug' => 'secret']))->assertNotFound();
});

it('does not render other content types as pages', function (): void {
    writeDocument('an-article', 'content/articles/an-article.md', ['contentType' => 'article']);

    $this->get(route('prezet.page', ['slug' => 'an-article']))->assertNotFound();
});

it('renders the sponsor page with its aside', function (): void {
    writeDocument('sponsor', 'content/pages/sponsor.md', ['title' => 'Sponsor', 'slug' => 'sponsor', 'contentType' => 'page', 'excerpt' => 'Sponsoring pays for that time.']);

    $this->get(route('prezet.page', ['slug' => 'sponsor']))
        ->assertOk()
        ->assertSee('nvim ~/sponsor.md')
        ->assertSee('Sponsoring pays for that time.')
        ->assertSee('Sponsor my open-source work.')
        ->assertSee(config('home.sponsor.github'), false)
        ->assertSee(config('home.sponsor.phpdevkits'), false)
        ->assertSee('ls -la ~/projects');
});

it('renders other pages without an aside', function (): void {
    writeDocument('colophon', 'content/pages/colophon.md', ['title' => 'Colophon', 'slug' => 'colophon', 'contentType' => 'page'], "Hello.\n");

    $this->get(route('prezet.page', ['slug' => 'colophon']))
        ->assertOk()
        ->assertSee('colophon.md')
        ->assertSee('Hello.')
        ->assertDontSee('Sponsor my open-source work.')
        ->assertDontSee('id="sponsor-title"', false)
        ->assertDontSee('tail -f now.log');
});

it('lists the sponsor page in the launcher', function (): void {
    writeDocument('about', 'content/pages/about.md', ['title' => 'About', 'contentType' => 'page']);

    $this->get(route('prezet.page', ['slug' => 'about']))
        ->assertOk()
        ->assertSee(route('prezet.page', 'sponsor'), false)
        ->assertSee('github sponsors');
});

it('renders the about page with fastfetch and now.log beside it', function (): void {
    config()->set('home.facts', ['os' => 'Testland']);
    config()->set('home.now', [['home', 'a true line']]);
    writeDocument('about', 'content/pages/about.md', ['title' => 'About', 'slug' => 'about', 'contentType' => 'page'], "I build **things**.\n");

    $this->get(route('prezet.page', ['slug' => 'about']))
        ->assertOk()
        ->assertSeeInOrder(['aria-label="5 about"', 'aria-current="page"'], false)
        ->assertSee('nvim ~/about.md')
        ->assertSee('<strong>things</strong>', false)
        ->assertSeeInOrder(['fastfetch', '<dt>os</dt>', '<dd>Testland</dd>', 'tail -f now.log', 'a true line'], false)
        ->assertDontSee('id="sponsor-title"', false);
});

it('lists the about page in the launcher', function (): void {
    writeDocument('about', 'content/pages/about.md', ['title' => 'About', 'slug' => 'about', 'contentType' => 'page']);

    $this->get(route('prezet.page', ['slug' => 'about']))
        ->assertSee('cat ~/about.md');
});
