<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use Pest\Browser\Api\AwaitableWebpage;
use Pest\Browser\Api\On;
use Pest\Browser\Api\PendingAwaitablePage;
use Pest\Browser\Api\Webpage;
use Prezet\Prezet\Models\Document;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function (): void {
        Str::createRandomStringsNormally();
        Str::createUuidsNormally();
        Http::preventStrayRequests();
        Process::preventStrayProcesses();
        Sleep::fake();

        $this->freezeTime();

        $this->artisan('migrate', [
            '--database' => 'prezet',
            '--path' => base_path('vendor/prezet/prezet/database/migrations'),
            '--realpath' => true,
            '--no-interaction' => true,
        ]);
    })
    ->in('Browser', 'Feature', 'Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', fn () => $this->toBe(1));

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something(): void
{
    // ..
}

/** Seed a published (or, via $attributes, draft) Prezet article. */
function publishPost(string $slug, string $date, array $frontmatter = [], array $attributes = []): void
{
    $createdAt = Date::parse($date);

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

/**
 * Write a markdown document to the (faked) prezet disk and index it.
 *
 * @param  array<string, mixed>  $frontmatter
 * @param  array<string, mixed>  $attributes
 */
function writeDocument(string $slug, string $filepath, array $frontmatter, string $body = '', array $attributes = []): Document
{
    $frontmatter = array_merge([
        'title' => "Title of {$slug}",
        'excerpt' => 'An excerpt.',
        'date' => '2025-01-01T00:00:00+00:00',
        'contentType' => 'article',
        'author' => 'francisco',
        'draft' => false,
        'tags' => [],
    ], $frontmatter);

    Storage::disk('prezet')->put(
        $filepath,
        "---\n".Yaml::dump($frontmatter)."---\n\n".$body,
    );

    return Document::factory()->create([
        'slug' => $slug,
        'filepath' => $filepath,
        'content_type' => $frontmatter['contentType'],
        'category' => null,
        'draft' => $frontmatter['draft'],
        'frontmatter' => $frontmatter,
        ...$attributes,
    ]);
}

/**
 * Wait (up to 3s) until the JavaScript condition holds, e.g. until Alpine has finished opening an overlay.
 */
function waitUntil(AwaitableWebpage|On|PendingAwaitablePage|Webpage $page, string $condition): AwaitableWebpage|On|PendingAwaitablePage|Webpage
{
    $label = json_encode($condition, JSON_THROW_ON_ERROR);

    $page->script(<<<JS
        new Promise((resolve, reject) => {
            const deadline = Date.now() + 3000;
            const check = () => {
                if ({$condition}) return resolve(true);
                if (Date.now() > deadline) return reject(new Error('Timed out waiting for: ' + {$label}));
                requestAnimationFrame(check);
            };
            check();
        })
    JS);

    return $page;
}

/** Click ⌕ in the bar and wait until the launcher has focused its search field. */
function openLauncher(AwaitableWebpage|On|PendingAwaitablePage|Webpage $page): AwaitableWebpage|On|PendingAwaitablePage|Webpage
{
    return waitUntil($page->click('button.om-bar-btn[aria-label="Search"]'), "document.activeElement?.id === 'om-launcher-q'");
}

/** Click ◐ in the bar and wait until the theme picker has focused the current theme's card. */
function openThemePicker(AwaitableWebpage|On|PendingAwaitablePage|Webpage $page): AwaitableWebpage|On|PendingAwaitablePage|Webpage
{
    return waitUntil($page->click('button.om-bar-btn[aria-haspopup="dialog"]:not([aria-label="Search"])'), "document.activeElement?.matches('.om-slide.is-current')");
}
