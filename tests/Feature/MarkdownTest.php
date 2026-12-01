<?php

declare(strict_types=1);

use Prezet\Prezet\Prezet;

it('highlights fenced code blocks with phiki', function (): void {
    $html = Prezet::parseMarkdown("```php\necho 'hello';\n```")->getContent();

    expect($html)
        ->toContain('class="phiki')
        ->toContain('hello');
});

it('adds permalinks to headings', function (): void {
    $html = Prezet::parseMarkdown("## A heading\n\nBody text.")->getContent();

    expect($html)
        ->toContain('prezet-heading')
        ->toContain('id="content-a-heading"');
});
