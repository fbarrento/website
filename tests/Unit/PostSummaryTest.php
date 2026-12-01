<?php

declare(strict_types=1);

use App\Writing\PostSummary;
use Illuminate\Support\Facades\Date;

function postSummary(int $number, ?string $tag): PostSummary
{
    return new PostSummary('T', 'T', Date::parse('2025-11-02'), '/blog/t', '~/writing/t.md', 'x()', false, $number, $tag);
}

it('builds the cover tag with a zero-padded number', function (): void {
    expect(postSummary(3, 'testing')->coverTag())->toBe('#003 · testing')
        ->and(postSummary(12, null)->coverTag())->toBe('#012');
});
