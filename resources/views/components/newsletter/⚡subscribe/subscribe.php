<?php

declare(strict_types=1);

use App\Actions\SubscribeNewsletter;
use App\Enums\LivewireEvents;
use App\Rules\UnauthorizedEmailDomains;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    public string $email = '';

    public string $honeypot = '';

    public bool $subscribed = false;

    /** 'default' for the classic card, 'os' for the Barrento OS Subscribe box. */
    #[Locked]
    public string $variant = 'default';

    private SubscribeNewsletter $subscribeNewsletter;

    public function boot(SubscribeNewsletter $subscribeNewsletter): void
    {
        $this->subscribeNewsletter = $subscribeNewsletter;
    }

    public function mount(): void
    {
        $this->subscribed = Session::get('newsletter_subscribed') === true;
    }

    public function subscribe(): void
    {
        $this->resetErrorBag();

        $key = 'newsletter:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('email', "Too many subscription attempts. Please try again in {$seconds} seconds.");

            return;
        }

        RateLimiter::hit($key, 60);

        if ($this->honeypot !== '') {
            return;
        }

        $this->validate();

        try {
            $this->subscribeNewsletter->handle($this->email);
        } catch (ConnectionException|RequestException $exception) {
            report($exception);
            $this->addError('email', 'We could not subscribe you right now. Please try again later.');

            return;
        }

        $this->subscribed = true;

        Session::put('newsletter_subscribed', true);

        $this->dispatch(LivewireEvents::NewsletterSubscribed->value, [
            'source' => request()->path(),
            'track' => app()->environment('production'),
        ]);

        // Only clear the inputs: reset() would also wipe $subscribed and $variant.
        $this->reset('email', 'honeypot');
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc,dns', new UnauthorizedEmailDomains],
        ];
    }
};
