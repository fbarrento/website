<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

it('renders every home section in order', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder([
            'whoami',
            '<h1 class="om-name">Francisco<br />Barrento',
            'fastfetch',
            'id="about"',
            'cat about.txt',
            'id="writing"',
            '~/writing',
            'all posts →',
            'tail -f now.log',
            'id="projects"',
            'ls -la ~/projects',
            'id="subscribe"',
            '<footer',
            'ls ~/elsewhere',
            'inspired by',
        ], false);
});

it('lists the site under ls ~', function (): void {
    $this->get('/')
        ->assertSeeInOrder([
            'ls ~',
            'href="'.route('prezet.index').'"', 'writing/',
            'href="'.route('projects').'"', 'projects/',
            'href="'.route('prezet.page', 'about').'"', 'about.md',
            'href="'.route('prezet.page', 'sponsor').'"', 'sponsor.md',
            'href="'.route('prezet.page', 'subscribe').'"', 'subscribe*',
            'fastfetch',
        ], false);
});

it('lists the latest posts once, in the writing window', function (): void {
    $this->get('/')
        ->assertSee('href="'.route('prezet.index').'">all posts →</a>', false)
        ->assertDontSee('| head -');
});

it('shows the facts, now.log and projects from config/home.php', function (): void {
    config()->set('home.facts', ['os' => 'Testland']);
    config()->set('home.now', [['home', 'a true line']]);
    config()->set('home.projects', [
        ['name' => 'thing', 'href' => 'https://example.com/thing', 'description' => 'does stuff', 'external' => true],
        ['name' => 'local', 'href' => '/local', 'description' => 'lives here', 'wip' => true],
    ]);

    $this->get('/')
        ->assertSeeInOrder(['<dt>os</dt>', '<dd>Testland</dd>'], false)
        ->assertSee('a true line')
        ->assertSeeInOrder(['lrwxr-xr-x', 'thing ↗', '-&gt; does stuff'], false)
        ->assertSeeInOrder(['drwxr-xr-x', 'local/', 'lives here', '[wip]'], false);
});

it('shows the about text and elsewhere links from config/home.php', function (): void {
    config()->set('home.about', ['A short and **true** about line.', 'See [this](https://example.com/x).']);
    config()->set('home.elsewhere', ['github' => 'https://github.com/someone']);

    $this->get('/')
        ->assertSee('<p>A short and <strong>true</strong> about line.</p>', false)
        ->assertSee('<a href="https://example.com/x">this</a>', false)
        ->assertSee('href="https://github.com/someone"', false)
        ->assertSee('github/ ↗');
});

it('has a single title tag', function (): void {
    expect(mb_substr_count($this->get('/')->getContent(), '<title>'))->toBe(1);
});

it('renders the barrento os subscribe form', function (): void {
    Livewire::test('newsletter.subscribe', ['variant' => 'os'])
        ->assertSee('email&gt;', false)
        ->assertSee('[ enter ]')
        ->assertSee('class="om-input', false);
});

function fakeBrevo(): void
{
    config()->set('services.brevo.url', 'https://brevo.test');
    config()->set('services.brevo.api_key', 'test-key');
    Http::fake();
}

it('keeps the thank-you message and variant after subscribing', function (): void {
    fakeBrevo();

    // Needs network: the email rule checks the domain's DNS.
    Livewire::test('newsletter.subscribe', ['variant' => 'os'])
        ->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertHasNoErrors()
        ->assertSet('subscribed', true)
        ->assertSet('variant', 'os')
        ->assertSet('email', '')
        ->assertSee('subscribed. check your inbox to confirm.');

    Http::assertSent(fn ($request): bool => $request['email'] === 'someone@laravel.com');
});

it('ignores bots that fill the honeypot', function (): void {
    fakeBrevo();

    Livewire::test('newsletter.subscribe')
        ->set('honeypot', 'i am a bot')
        ->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertSet('subscribed', false);

    Http::assertNothingSent();
});
