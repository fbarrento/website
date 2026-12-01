<?php

declare(strict_types=1);

use App\Writing\Writing;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');

    writeDocument('testing', 'content/testing/index.md', ['title' => 'Testing', 'contentType' => 'category', 'image' => '/img/og.webp'], 'Posts about [factories](https://example.com).', ['category' => 'Testing']);
    writeDocument('arrays', 'content/testing/arrays.md', ['title' => 'Stop writing arrays'], attributes: ['category' => 'Testing', 'created_at' => '2025-11-02']);
    writeDocument('cloud', 'content/articles/cloud.md', ['title' => 'A cloud SDK', 'tags' => ['sdk']], attributes: ['category' => 'Laravel', 'created_at' => '2025-11-08']);
});

function listedPost(string $title): string
{
    return '<span class="om-card-title">'.$title.'</span>';
}

it('opens the category as a directory listing on workspace 2', function (): void {
    $this->get('/blog/testing')
        ->assertOk()
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false)
        ->assertSeeInOrder(['cd ~/writing/testing', '&amp;&amp; ls -t', 'Testing', '1 post in testing/', 'ls ~/writing'], false)
        ->assertSee('NORMAL')
        ->assertSee('writing/testing/');
});

it('shows the category text as its readme', function (): void {
    $this->get('/blog/testing')
        ->assertSeeInOrder(['cat README.md', 'om-category-readme', 'Posts about', 'href="https://example.com"'], false);
});

it('lists only the posts in the category', function (): void {
    $this->get('/blog/testing')
        ->assertSee(listedPost('Stop writing arrays'), false)
        ->assertDontSee(listedPost('A cloud SDK'), false);
});

it('marks the category as current in the tree', function (): void {
    $this->get('/blog/testing')
        ->assertSeeInOrder(['tree -d ~/writing', 'href="'.route('prezet.show', 'testing').'"', 'aria-current="page"', 'testing/'], false);
});

it('leaves out the readme when the category has no text', function (): void {
    writeDocument('laravel', 'content/laravel/index.md', ['title' => 'Laravel', 'contentType' => 'category', 'image' => '/img/og.webp'], '', ['category' => 'Laravel']);

    $this->get('/blog/laravel')
        ->assertOk()
        ->assertSee(listedPost('A cloud SDK'), false)
        ->assertDontSee('cat README.md');
});

it('says so when a category has no posts yet', function (): void {
    writeDocument('php', 'content/php/index.md', ['title' => 'PHP', 'contentType' => 'category', 'image' => '/img/og.webp'], 'Soon.', ['category' => 'PHP']);

    $this->get('/blog/php')
        ->assertOk()
        ->assertSee('0 posts in php/')
        ->assertSee('ls: no posts with --category=php.');
});

it('links tree entries to category pages where they exist', function (): void {
    expect(resolve(Writing::class)->categoryLinks())->toBe(['testing' => route('prezet.show', 'testing')]);

    $this->get('/blog')
        ->assertSee('href="'.route('prezet.show', 'testing').'"', false)
        ->assertSee('href="'.route('prezet.index', ['category' => 'laravel']).'"', false);
});

it('ignores draft category pages', function (): void {
    writeDocument('drafty', 'content/drafty/index.md', ['title' => 'Drafty', 'contentType' => 'category', 'draft' => true], '', ['category' => 'Laravel', 'draft' => true]);

    expect(resolve(Writing::class)->categoryLinks())->not->toHaveKey('laravel');
});
