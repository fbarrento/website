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
    writeDocument('about', 'content/pages/about.md', ['title' => 'About', 'contentType' => 'page'], "Hello.\n");

    $this->get(route('prezet.page', ['slug' => 'about']))
        ->assertOk()
        ->assertSee('about.md')
        ->assertSee('Hello.')
        ->assertDontSee('Sponsor my open-source work.')
        ->assertDontSee('id="sponsor-title"', false);
});

it('lists the sponsor page in the launcher', function (): void {
    writeDocument('about', 'content/pages/about.md', ['title' => 'About', 'contentType' => 'page']);

    $this->get(route('prezet.page', ['slug' => 'about']))
        ->assertOk()
        ->assertSee(route('prezet.page', 'sponsor'), false)
        ->assertSee('github sponsors');
});
