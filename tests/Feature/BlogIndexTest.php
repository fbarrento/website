<?php

declare(strict_types=1);

// Every page carries all post titles in the launcher's index, so listing checks look for the card title markup.
function listed(string $title): string
{
    return '<span class="om-card-title">'.$title.'</span>';
}

beforeEach(function (): void {
    publishPost('arrays', '2024-06-02', ['title' => 'Stop writing arrays', 'tags' => ['factories']], ['category' => 'Testing']);
    publishPost('cloud-sdk', '2025-11-08', ['title' => 'A Laravel Cloud SDK', 'tags' => ['laravel', 'sdk']]);
    publishPost('a-draft', '2025-11-20', ['title' => 'Unfinished'], ['draft' => true]);
});

it('lists every published post grouped by year, newest first', function (): void {
    $this->get('/blog')
        ->assertOk()
        ->assertSeeInOrder(['ls -t ~/writing', 'Writing', '2 posts', '2025', 'A Laravel Cloud SDK', '2024', 'Stop writing arrays'])
        ->assertSee('An excerpt.')
        ->assertDontSee(listed('Unfinished'), false);
});

it('uses the barrento os layout with workspace 2 active', function (): void {
    $this->get('/blog')
        ->assertSeeInOrder(['aria-label="2 writing"', 'aria-current="page"'], false)
        ->assertSee('id="om-config"', false)
        ->assertSee('NORMAL');
});

it('shows categories as a tree and tags with counts', function (): void {
    $this->get('/blog')
        ->assertSeeInOrder(['tree -d ~/writing', '~/writing', 'testing/', 'ls ~/writing --tags', 'factories', 'laravel', 'sdk'])
        ->assertSee(route('prezet.index', ['category' => 'testing']), false)
        ->assertSee(route('prezet.index', ['tag' => 'sdk']), false);
});

it('filters by category, case-insensitively, and names the filter in the prompt', function (): void {
    $this->get('/blog?category=Testing')
        ->assertOk()
        ->assertSee('--category=testing')
        ->assertSee('1 of 2 posts')
        ->assertSee('clear filter')
        ->assertSee(listed('Stop writing arrays'), false)
        ->assertDontSee(listed('A Laravel Cloud SDK'), false);
});

it('filters by tag', function (): void {
    $this->get('/blog?tag=sdk')
        ->assertSee('--tag=sdk')
        ->assertSee(listed('A Laravel Cloud SDK'), false)
        ->assertDontSee(listed('Stop writing arrays'), false);
});

it('says so when nothing matches', function (): void {
    $this->get('/blog?tag=nope')
        ->assertOk()
        ->assertSee('ls: no posts with --tag=nope.');
});
