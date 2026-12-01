<?php

declare(strict_types=1);

use App\Enums\LivewireEvents;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;

beforeEach(function (): void {
    config()->set('services.brevo.url', 'https://brevo.test');
    config()->set('services.brevo.api_key', 'test-key');
});

/*
 * Tests that reach the Brevo call need network: the email rule checks the domain's DNS.
 */

it('creates or updates the contact in brevo', function (): void {
    Http::fake();

    Livewire::test('newsletter.subscribe')
        ->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertHasNoErrors()
        ->assertSet('subscribed', true);

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://brevo.test/contacts'
        && $request->method() === 'POST'
        && $request->hasHeader('api-key', 'test-key')
        && $request->data() === ['email' => 'someone@laravel.com', 'updateEnabled' => true]);
});

it('remembers the subscription for the rest of the session', function (): void {
    Http::fake();

    Livewire::test('newsletter.subscribe')
        ->set('email', 'someone@laravel.com')
        ->call('subscribe');

    expect(Session::get('newsletter_subscribed'))->toBeTrue();

    Livewire::test('newsletter.subscribe')
        ->assertSet('subscribed', true)
        ->assertSee('Thanks for subscribing!');
});

it('ignores a session flag that is not a boolean', function (): void {
    Session::put('newsletter_subscribed', 'yes');

    Livewire::test('newsletter.subscribe')->assertSet('subscribed', false);
});

it('tells analytics where the signup happened without sending the email', function (): void {
    Http::fake();

    Livewire::test('newsletter.subscribe')
        ->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertDispatched(
            LivewireEvents::NewsletterSubscribed->value,
            fn (string $event, array $params): bool => array_keys($params[0]) === ['source', 'track']
                && $params[0]['track'] === false,
        );
});

it('rejects invalid emails without calling brevo', function (string $email, string $rule): void {
    Http::fake();

    Livewire::test('newsletter.subscribe')
        ->set('email', $email)
        ->call('subscribe')
        ->assertHasErrors(['email' => $rule])
        ->assertSet('subscribed', false);

    Http::assertNothingSent();
})->with([
    'empty' => ['', 'required'],
    'malformed' => ['not-an-email', 'email'],
]);

it('rejects disposable email domains', function (): void {
    Http::fake();

    Livewire::test('newsletter.subscribe')
        ->set('email', 'someone@0815.ru')
        ->call('subscribe')
        ->assertHasErrors('email')
        ->assertSet('subscribed', false);

    Http::assertNothingSent();
});

it('shows an error instead of a thank-you when brevo fails', function (Closure $response, string $exception): void {
    Exceptions::fake();
    Http::fake(['brevo.test/*' => $response]);

    Livewire::test('newsletter.subscribe')
        ->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertHasErrors('email')
        ->assertSee('We could not subscribe you right now. Please try again later.')
        ->assertSet('subscribed', false)
        ->assertSet('email', 'someone@laravel.com');

    expect(Session::has('newsletter_subscribed'))->toBeFalse();
    Exceptions::assertReported($exception);
})->with([
    'server error' => [fn (): Closure => fn () => Http::response(['message' => 'down'], 500), RequestException::class],
    'unauthorized' => [fn (): Closure => fn () => Http::response(['code' => 'unauthorized'], 401), RequestException::class],
    'connection failure' => [fn (): Closure => fn () => Http::failedConnection(), ConnectionException::class],
]);

it('limits each visitor to three attempts a minute', function (): void {
    Http::fake();

    $component = Livewire::test('newsletter.subscribe');

    foreach (range(1, 3) as $attempt) {
        $component->set('email', '')->call('subscribe');
    }

    $component->set('email', 'someone@laravel.com')
        ->call('subscribe')
        ->assertHasErrors('email')
        ->assertSee('Too many subscription attempts. Please try again in 60 seconds.')
        ->assertSet('subscribed', false);

    Http::assertNothingSent();
});

it('counts honeypot submissions towards the rate limit', function (): void {
    Http::fake();

    $component = Livewire::test('newsletter.subscribe')->set('honeypot', 'i am a bot');

    foreach (range(1, 3) as $attempt) {
        $component->call('subscribe')->assertHasNoErrors();
    }

    $component->call('subscribe')->assertHasErrors('email');

    Http::assertNothingSent();
});
