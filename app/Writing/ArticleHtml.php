<?php

declare(strict_types=1);

namespace App\Writing;

/**
 * Dresses Prezet's rendered article HTML for the Barrento OS buffer.
 */
final class ArticleHtml
{
    /**
     * Wraps each Phiki code block in a code window: a head with the language and a "yank" (copy) button.
     * The block's own colours are remapped to the theme in CSS (resources/css/barrento-os.css).
     */
    public static function decorate(string $html): string
    {
        return (string) preg_replace_callback(
            '#<pre class="phiki[^"]*" data-language="([^"]*)"[^>]*>.*?</pre>#s',
            fn (array $match): string => sprintf(
                '<figure class="om-code om-code-block" x-data="omYank">'
                .'<div class="om-code-head"><span>%s</span>'
                .'<button type="button" x-on:click="yank" x-text="label" aria-label="Copy code">yank</button>'
                .'</div>%s</figure>',
                e($match[1]),
                $match[0],
            ),
            $html,
        );
    }

    /** Minutes to read at 220 words a minute, at least one. Code counts as words too: it gets read. */
    public static function readMinutes(string $markdown): int
    {
        $text = (string) preg_replace('/^---.*?---/s', '', $markdown);

        return max(1, (int) ceil(str_word_count(strip_tags($text)) / 220));
    }
}
