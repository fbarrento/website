<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');
});

it('renders an article with its headings, author and linked data', function (): void {
    writeDocument('hello', 'content/articles/hello.md', ['title' => 'Hello world post'], "## First section\n\nSome body text.\n");

    $this->get(route('prezet.show', ['slug' => 'hello']))
        ->assertOk()
        ->assertSee('Hello world post')
        ->assertSee('First section')
        ->assertSee('Some body text.')
        ->assertViewHas('author', config('prezet.authors.francisco'))
        ->assertViewHas('headings', fn (array $headings): bool => $headings[0]['title'] === 'First section')
        ->assertSee('application/ld+json', false);
});

it('renders a category with its published articles, newest first', function (): void {
    writeDocument('testing', 'content/testing/index.md', ['title' => 'All about testing', 'contentType' => 'category'], 'Category intro.', ['category' => 'Testing']);
    writeDocument('older', 'content/testing/older.md', ['title' => 'Older testing post'], attributes: ['category' => 'Testing', 'created_at' => '2024-01-01']);
    writeDocument('newer', 'content/testing/newer.md', ['title' => 'Newer testing post'], attributes: ['category' => 'Testing', 'created_at' => '2025-01-01']);
    writeDocument('unfinished', 'content/testing/unfinished.md', ['title' => 'Unfinished testing post', 'draft' => true], attributes: ['category' => 'Testing']);
    writeDocument('elsewhere', 'content/other/elsewhere.md', ['title' => 'Post in another category'], attributes: ['category' => 'Other']);

    $this->get(route('prezet.show', ['slug' => 'testing']))
        ->assertOk()
        ->assertViewIs('prezet.category')
        ->assertSee('Category intro.')
        ->assertViewHas('name', 'testing')
        ->assertViewHas('currentCategory', 'testing')
        ->assertViewHas('postCount', 2)
        ->assertViewHas('postsByYear', fn (Collection $years): bool => $years->flatten()->pluck('title')->all() === ['Newer testing post', 'Older testing post']);
});

it('returns not found for an unknown slug', function (): void {
    $this->get(route('prezet.show', ['slug' => 'missing']))->assertNotFound();
});
