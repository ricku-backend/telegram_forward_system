<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateSuperAdmin extends Command
{
    protected $signature = 'admin:create {--name=} {--email=} {--password=}';

    protected $description = 'Create a super admin account';

    public function handle(): int
    {
        $name = trim((string) $this->option('name'));
        $email = trim((string) $this->option('email'));
        $password = (string) $this->option('password');

        if ($name === '') {
            $name = trim((string) $this->ask('Name'));
        }

        if ($email === '') {
            $email = trim((string) $this->ask('Email'));
        }

        if ($password === '') {
            $password = (string) $this->secret('Password');
        }

        if ($name === '' || $email === '' || $password === '') {
            $this->error('Name, email and password are required.');
            return self::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email format.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->warn('Account with this email already exists.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'super_admin',
            'email_verified_at' => now(),
            'registered_via' => 'email',
            'last_login_via' => 'email',
            'profile_completed_at' => now(),
            'agreed_to_terms_at' => now(),
        ]);

        $this->info('Super admin created successfully');

        return self::SUCCESS;
    }
}
