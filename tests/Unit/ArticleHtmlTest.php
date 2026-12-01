<?php

declare(strict_types=1);

use App\Writing\ArticleHtml;

it('wraps phiki code blocks with the language and a yank button', function (): void {
    $html = '<p>x</p><pre class="phiki language-php night-owl" data-language="php" style="color: red"><code>a</code></pre>';

    expect(ArticleHtml::decorate($html))
        ->toContain('<figure class="om-code om-code-block" x-data="omYank"><div class="om-code-head"><span>php</span>')
        ->toContain('<pre class="phiki language-php night-owl" data-language="php" style="color: red"><code>a</code></pre></figure>')
        ->toStartWith('<p>x</p>');
});

it('leaves html without code blocks alone', function (): void {
    expect(ArticleHtml::decorate('<p>plain</p>'))->toBe('<p>plain</p>');
});

it('estimates reading time without the front matter, at least one minute', function (): void {
    $words = implode(' ', array_fill(0, 660, 'word'));

    expect(ArticleHtml::readMinutes("---\ntitle: x\n---\n{$words}"))->toBe(3)
        ->and(ArticleHtml::readMinutes("---\ntitle: x\n---\nshort"))->toBe(1);
});
