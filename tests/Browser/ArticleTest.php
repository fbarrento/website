<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;
use Prezet\Prezet\Models\Document;
use Prezet\Prezet\Models\Heading;

beforeEach(function (): void {
    Storage::fake('prezet');

    writeDocument('hello', 'content/articles/hello.md', ['title' => 'Hello browser'], "## A section\n\n```php\n\$greeting = 'hi';\necho \$greeting;\n```\n");
});

it('yanks a code block without the line numbers', function (): void {
    $page = visit('/blog/hello');

    $page->script(<<<'JS'
        Object.defineProperty(navigator, 'clipboard', {
            value: { writeText: async (text) => { window.yanked = text; } },
            configurable: true,
        })
    JS);

    $page->click('.om-code-block button[aria-label="Copy code"]')
        ->assertSeeIn('.om-code-block', 'yanked ✓')
        ->assertScript('window.yanked', "\$greeting = 'hi';\necho \$greeting;");
});

it('says when copying fails', function (): void {
    $page = visit('/blog/hello');

    $page->script(<<<'JS'
        Object.defineProperty(navigator, 'clipboard', {
            value: { writeText: async () => { throw new Error('denied'); } },
            configurable: true,
        })
    JS);

    $page->click('.om-code-block button[aria-label="Copy code"]')->assertSeeIn('.om-code-block', 'copy failed');
});

it('finds headings of the current post in the launcher', function (): void {
    Heading::query()->create([
        'document_id' => Document::query()->where('slug', 'hello')->value('id'),
        'text' => 'A section',
        'level' => 2,
        'section' => 1,
    ]);

    openLauncher(visit('/blog/hello'))
        ->type('#om-launcher-q', 'section')
        ->assertSeeIn('#om-launcher-hits', 'in this post');
});
