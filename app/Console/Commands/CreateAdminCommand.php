<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
                            {--email= : Email address of the admin account}
                            {--promote-only : Only promote an existing account, never create one}';

    protected $description = 'Create a new admin account or promote an existing user to admin';

    public function handle(): int
    {
        $email = $this->option('email') ?: $this->ask('Email address', 'meisamsalesi722@gmail.com');

        $validator = Validator::make(
            ['email' => $email],
            ['email' => 'required|string|email|max:255']
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first('email'));

            return 1;
        }

        $email = strtolower(trim($email));

        try {
            return DB::transaction(function () use ($email) {
                $user = User::where('email', $email)->lockForUpdate()->first();

                if ($user) {
                    if ((int) $user->user_type === 1) {
                        $this->info("{$email} is already an admin. Nothing to do.");

                        return 0;
                    }

                    $user->user_type = 1;

                    if (! $user->save()) {
                        throw new RuntimeException('Could not update the existing user.');
                    }

                    $this->info("Promoted existing user {$email} to admin.");

                    return 0;
                }

                if ($this->option('promote-only')) {
                    $this->error("No user found for {$email}. Nothing was created in promote-only mode.");

                    return 1;
                }

                $password = $this->secret('Password');

                if (! is_string($password) || strlen($password) < 8) {
                    $this->error('Password must be at least 8 characters.');

                    return 1;
                }

                if ($password !== $this->secret('Confirm password')) {
                    $this->error('Passwords do not match.');

                    return 1;
                }

                User::create([
                    'email' => $email,
                    'password' => Hash::make($password),
                    'user_type' => 1,
                    'activation' => 1,
                    'status' => 1,
                    'email_verified_at' => now(),
                ]);

                $this->info("Created admin account {$email}.");

                return 0;
            });
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Failed to create or promote the admin account: '.$exception->getMessage());

            return 1;
        }
    }
}
