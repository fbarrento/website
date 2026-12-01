<?php

declare(strict_types=1);

namespace App\Actions;

use App\Services\Brevo;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

final readonly class SubscribeNewsletter
{
    public function __construct(private Brevo $brevo) {}

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    public function handle(string $email): void
    {
        $this->brevo->createContact($email);

        info('Newsletter subscribed');
    }
}
