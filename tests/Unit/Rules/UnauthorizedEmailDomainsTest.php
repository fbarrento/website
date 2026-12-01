<?php

declare(strict_types=1);

use App\Rules\UnauthorizedEmailDomains;
use Illuminate\Support\Facades\Validator;

function validateEmail(mixed $email): array
{
    return Validator::make(['email' => $email], ['email' => [new UnauthorizedEmailDomains]])
        ->errors()
        ->get('email');
}

it('accepts emails from allowed domains', function (): void {
    expect(validateEmail('jane@example.com'))->toBeEmpty();
});

it('rejects disposable email domains', function (): void {
    expect(validateEmail('jane@0815.ru'))->toBe(['The email domain is not allowed for registration.']);
});

it('rejects values without an email address', function (mixed $value): void {
    expect(validateEmail($value))->toBe(["The email doesn't contain a valid email address."]);
})->with([
    'no at sign' => ['jane.example.com'],
    'a number' => [42],
    'an array' => [['jane@example.com']],
]);

it('accepts a custom blocklist', function (): void {
    $errors = Validator::make(
        ['email' => 'jane@blocked.test'],
        ['email' => [new UnauthorizedEmailDomains(['blocked.test'])]],
    )->errors()->get('email');

    expect($errors)->toBe(['The email domain is not allowed for registration.']);
});
