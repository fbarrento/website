<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

/** Writes a post to the faked prezet disk and indexes it, as `prezet:index` would. */
function writeArticle(string $slug, string $date, string $title, string $body, array $extra = []): void
{
    $filepath = "content/articles/01-{$slug}/index.md";
    $frontmatter = array_merge([
        'title' => $title,
        'date' => $date,
        'excerpt' => "Excerpt of {$slug}.",
        'image' => '/img/og.webp',
        'author' => 'francisco',
        'category' => 'testing',
        'tags' => ['factories', 'php'],
        'slug' => $slug,
        'cover' => '$ composer require acme/'.$slug,
    ], $extra);

    $yaml = collect($frontmatter)->map(fn ($value, $key): string => is_array($value)
        ? "{$key}:\n".collect($value)->map(fn ($v): string => "  - {$v}")->implode("\n")
        : "{$key}: ".json_encode($value, JSON_UNESCAPED_SLASHES))->implode("\n");

    Storage::disk('prezet')->put($filepath, "---\n{$yaml}\n---\n\n{$body}\n");

    publishPost($slug, $date, $frontmatter, ['filepath' => $filepath, 'category' => $frontmatter['category']]);
}

beforeEach(function (): void {
    Storage::fake('prezet');

    writeArticle('older-post', '2025-10-01', 'An older post', 'Older body.');
    writeArticle('stop-writing-arrays', '2025-11-02', 'Stop writing arrays: factories for data', <<<'MD'
        Intro with a [link](https://example.com) and `inline code`.

        ## What a factory gives you

        Some text.

        ```php
        $people = PersonData::factory()->count(54)->make();
        ```

        ### A smaller heading

        > If the setup is louder than the assertion, the test is hiding what it checks.
        MD);
});

it('opens the post as a neovim buffer on workspace 2', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertOk()
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false)
        ->assertSee('nvim ~/writing/stop-writing-arrays.md')
        ->assertSeeInOrder(['class="om-tabs"', 'stop-writing-arrays.md', '~/writing'], false)
        ->assertSee('<span class="om-accent">:wq</span> · made in portugal', false);
});

it('shows the front matter block, the split title and the lede', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSeeInOrder(['---', 'date:', '2025-11-02', 'author:', 'francisco barrento', 'category:', 'testing', 'tags:', 'factories', 'php', 'read:', '1 min', '---'])
        ->assertSeeInOrder(['# </span>Stop writing arrays:', '<span class="om-accent">factories for data</span>'], false)
        ->assertSee('Excerpt of stop-writing-arrays.');
});

it('shows the cover line as a figure', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSeeInOrder(['om-article-cover', '~/writing/stop-writing-arrays.md', '<span class="om-muted">$</span>', 'composer require acme/stop-writing-arrays'], false);
});

it('wraps code blocks in a code window with a yank button', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSeeInOrder(['<figure class="om-code om-code-block" x-data="omYank">', '<span>php</span>', 'x-on:click="yank"', '<pre class="phiki'], false);
});

it('lists the outline, the author and subscribe in the side column', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSeeInOrder(['outline', 'What a factory gives you', '###', 'A smaller heading'])
        ->assertSee('finger francisco')
        ->assertSee('https://github.com/fbarrento/website/blob/main/prezet/content/articles/01-stop-writing-arrays/index.md', false)
        ->assertSee('Liked this one? Get the next in your inbox.');
});

it('tracks the scroll position in the status line', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSeeInOrder(['NORMAL', 'stop-writing-arrays.md', 'markdown', 'utf-8', 'x-text="position"'], false);
});

it('lists the other posts under the article', function (): void {
    $this->get('/blog/stop-writing-arrays')
        ->assertSee('| grep -v stop-writing-arrays')
        ->assertSee('<span class="om-card-title">An older post</span>', false)
        ->assertDontSee('<span class="om-card-title">Stop writing arrays: factories for data</span>', false);
});
