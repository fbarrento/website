<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('hashes the password and hides secrets when serialized', function (): void {
    $user = User::factory()->create(['password' => 'secret-password']);

    expect(Hash::check('secret-password', $user->password))->toBeTrue()
        ->and($user->toArray())->not->toHaveKeys(['password', 'remember_token'])
        ->and($user->email_verified_at)->toBeInstanceOf(DateTimeInterface::class);
});

it('can be created unverified', function (): void {
    expect(User::factory()->unverified()->create()->email_verified_at)->toBeNull();
});
