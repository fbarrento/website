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
