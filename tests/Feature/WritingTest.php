<?php

declare(strict_types=1);

use App\Writing\Writing;

beforeEach(function (): void {
    publishPost('first', '2025-11-02', ['cover' => '$people = PersonData::factory()->make();'], ['category' => 'Testing']);
    publishPost('second', '2025-11-08', ['cover' => '$ composer require acme/thing --dev']);
    publishPost('third', '2025-11-12');
    publishPost('a-draft', '2025-11-20', [], ['draft' => true]);
});

it('lists published posts newest first, numbered by publication order', function (): void {
    $posts = resolve(Writing::class)->latest(3);

    expect($posts->pluck('number')->all())->toBe([3, 2, 1])
        ->and($posts->first()->date->format('Y-m-d'))->toBe('2025-11-12')
        ->and(resolve(Writing::class)->count())->toBe(3);
});

it('limits the number of posts', function (): void {
    expect(resolve(Writing::class)->latest(2))->toHaveCount(2);
});

it('splits a shell cover into the command and a shell flag', function (): void {
    $second = resolve(Writing::class)->latest(3)->firstWhere('number', 2);

    expect($second->shell)->toBeTrue()
        ->and($second->code)->toBe('composer require acme/thing --dev');
});

it('keeps a code cover as is', function (): void {
    $first = resolve(Writing::class)->latest(3)->firstWhere('number', 1);

    expect($first->shell)->toBeFalse()
        ->and($first->code)->toBe('$people = PersonData::factory()->make();');
});

it('falls back to cat of the file when a post has no cover', function (): void {
    $third = resolve(Writing::class)->latest(3)->first();

    expect($third->shell)->toBeTrue()
        ->and($third->code)->toBe('cat ~/writing/third.md');
});

it('derives the path, short title and tag', function (): void {
    $posts = resolve(Writing::class)->latest(3);
    $first = $posts->firstWhere('number', 1);

    expect($first->path)->toBe('~/writing/first.md')
        ->and($first->shortTitle)->toBe('Title of first')
        ->and($first->tag)->toBe('testing')
        ->and($posts->first()->tag)->toBe('php')
        ->and($first->coverTag())->toBe('#001 · testing');
});

it('filters by category and tag, ignoring case', function (): void {
    publishPost('fourth', '2025-12-01', ['tags' => ['Laravel', 'php']], ['category' => 'testing']);
    $writing = resolve(Writing::class);

    expect($writing->filter('TESTING')->pluck('number')->all())->toBe([4, 1])
        ->and($writing->filter(tag: 'laravel')->pluck('number')->all())->toBe([4])
        ->and($writing->filter('testing', 'laravel')->pluck('number')->all())->toBe([4])
        ->and($writing->filter('nope'))->toBeEmpty()
        ->and($writing->filter())->toHaveCount(4);
});

it('counts categories and tags, most used first, ties by name', function (): void {
    publishPost('fourth', '2025-12-01', ['tags' => ['Laravel', 'php']], ['category' => 'testing']);
    $writing = resolve(Writing::class);

    expect($writing->categories()->all())->toBe(['testing' => 2])
        ->and($writing->tags()->all())->toBe(['php' => 4, 'laravel' => 1]);
});

it('carries the excerpt, category and lowercase tags', function (): void {
    $first = resolve(Writing::class)->all()->firstWhere('number', 1);

    expect($first->excerpt)->toBe('An excerpt.')
        ->and($first->category)->toBe('testing')
        ->and($first->tags)->toBe(['php']);
});

it('names a post after its file when it is not an index file', function (): void {
    publishPost('flat', '2025-11-30', attributes: ['filepath' => 'content/articles/03-flat-file.md']);

    expect(resolve(Writing::class)->latest(1)->first()->path)->toBe('~/writing/flat-file.md');
});

it('finds a published post by slug and lists the others', function (): void {
    $writing = resolve(Writing::class);
    $second = $writing->find('second');

    expect($second?->number)->toBe(2)
        ->and($writing->find('a-draft'))->toBeNull()
        ->and($writing->find('missing'))->toBeNull()
        ->and($writing->others($second)->pluck('number')->all())->toBe([3, 1]);
});
