<?php

declare(strict_types=1);

use App\Writing\Writing;
use Carbon\Carbon;
use Prezet\Prezet\Models\Document;

function publishPost(string $slug, string $date, array $frontmatter = [], array $attributes = []): void
{
    $createdAt = Carbon::parse($date);

    Document::factory()->create([
        'slug' => $slug,
        'filepath' => "content/articles/01-{$slug}/index.md",
        'category' => null,
        'draft' => false,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
        'frontmatter' => array_merge([
            'title' => "Title of {$slug}: the long part",
            'excerpt' => 'An excerpt.',
            'category' => null,
            'tags' => ['php'],
            'draft' => false,
            'date' => $createdAt->toIso8601String(),
        ], $frontmatter),
        ...$attributes,
    ]);
}

beforeEach(function () {
    publishPost('first', '2025-11-02', ['cover' => '$people = PersonData::factory()->make();'], ['category' => 'Testing']);
    publishPost('second', '2025-11-08', ['cover' => '$ composer require acme/thing --dev']);
    publishPost('third', '2025-11-12');
    publishPost('a-draft', '2025-11-20', [], ['draft' => true]);
});

it('lists published posts newest first, numbered by publication order', function () {
    $posts = app(Writing::class)->latest(3);

    expect($posts->pluck('number')->all())->toBe([3, 2, 1])
        ->and($posts->first()->date->format('Y-m-d'))->toBe('2025-11-12')
        ->and(app(Writing::class)->count())->toBe(3);
});

it('limits the number of posts', function () {
    expect(app(Writing::class)->latest(2))->toHaveCount(2);
});

it('splits a shell cover into the command and a shell flag', function () {
    $second = app(Writing::class)->latest(3)->firstWhere('number', 2);

    expect($second->shell)->toBeTrue()
        ->and($second->code)->toBe('composer require acme/thing --dev');
});

it('keeps a code cover as is', function () {
    $first = app(Writing::class)->latest(3)->firstWhere('number', 1);

    expect($first->shell)->toBeFalse()
        ->and($first->code)->toBe('$people = PersonData::factory()->make();');
});

it('falls back to cat of the file when a post has no cover', function () {
    $third = app(Writing::class)->latest(3)->first();

    expect($third->shell)->toBeTrue()
        ->and($third->code)->toBe('cat ~/writing/third.md');
});

it('derives the path, short title and tag', function () {
    $posts = app(Writing::class)->latest(3);
    $first = $posts->firstWhere('number', 1);

    expect($first->path)->toBe('~/writing/first.md')
        ->and($first->shortTitle)->toBe('Title of first')
        ->and($first->tag)->toBe('testing')
        ->and($posts->first()->tag)->toBe('php')
        ->and($first->coverTag())->toBe('#001 · testing');
});
