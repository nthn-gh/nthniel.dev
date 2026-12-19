<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Create (or update) the portfolio owner account.
// Run: php artisan portfolio:owner
Artisan::command('portfolio:owner', function () {
    $email = config('portfolio.owner_email');

    if (! $email) {
        $this->error('Set PORTFOLIO_OWNER_EMAIL in .env first.');

        return;
    }

    $name = $this->ask('Your name', 'Nathaniel Abarca');
    $password = $this->secret('New password (at least 12 characters)');

    if (strlen($password) < 12) {
        $this->error('The password must be at least 12 characters.');

        return;
    }

    // Find the account by email, or start a new one
    $user = User::where('email', $email)->first() ?? new User;
    $user->name = $name;
    $user->email = $email;
    $user->password = $password; // hashed automatically by the User model
    $user->email_verified_at = now();
    $user->save();

    $this->info('Owner account is ready: '.$email);
})->purpose('Create or update the portfolio owner account');
