<?php

namespace Tests\Concerns;

use App\Models\User;

trait CreatesCompleteUsers
{
    private static int $nationalCodeSequence = 0;

    protected function createCompleteUser(array $overrides = []): User
    {
        self::$nationalCodeSequence++;

        return User::factory()->create(array_merge([
            'first_name' => 'Test',
            'last_name' => 'User',
            'national_code' => '04993708'.str_pad((string) self::$nationalCodeSequence, 2, '0', STR_PAD_LEFT),
            'email_verified_at' => now(),
        ], $overrides));
    }
}
