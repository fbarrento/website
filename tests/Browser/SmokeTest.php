<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');

    $pixel = imagecreatetruecolor(4, 4);
    ob_start();
    imagewebp($pixel);
    Storage::disk('prezet')->put('images/pages-sponsor.webp', (string) ob_get_clean());

    writeDocument('hello', 'content/articles/hello.md', ['title' => 'Hello browser', 'tags' => ['php']], "## A section\n\n```php\necho 'hi';\n```\n");
    writeDocument('sponsor', 'content/pages/sponsor.md', ['title' => 'Sponsor my work', 'contentType' => 'page', 'image' => 'pages-sponsor.webp'], 'Thanks for reading.');
});

it('loads every page without javascript errors or console output', function (): void {
    visit(['/', '/blog', '/blog?tag=php', '/blog/hello', '/sponsor'])->assertNoSmoke();
});

it('loads every page on a phone', function (): void {
    visit(['/', '/blog', '/blog/hello'])->on()->mobile()->assertNoSmoke();
});

it('loads every page in dark mode', function (): void {
    visit(['/', '/blog', '/blog/hello'])->inDarkMode()->assertNoSmoke();
});
