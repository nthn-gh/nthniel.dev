<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Run with: php artisan migrate --seed
    public function run(): void
    {
        // Never put demo accounts on the live website.
        // On the live site, use "php artisan portfolio:owner" instead.
        if (app()->isProduction()) {
            $this->command->error('Demo data is for your laptop only. Use: php artisan portfolio:owner');

            return;
        }

        // 1. The portfolio owner (password: "password")
        User::factory()->create([
            'name' => 'Nathaniel Abarca',
            'email' => config('portfolio.owner_email'),
        ]);

        // 2. A normal account, to show that non-owners are blocked (password: "password")
        User::factory()->create([
            'name' => 'Demo Visitor',
            'email' => 'visitor@example.com',
        ]);

        // 3. Sample projects (the last one created shows first on the portfolio)
        Project::create([
            'title' => 'Stream AI for Stroke Rehab Clinics',
            'description' => 'AI-assisted tool that helps rehab clinics track patient exercise sessions.',
            'category' => 'Web App',
        ]);

        Project::create([
            'title' => 'ReviewerHub',
            'description' => 'A study site where students share and take reviewers and practice quizzes.',
            'category' => 'Web App',
        ]);

        Project::create([
            'title' => 'Sari-Sari Store POS',
            'description' => 'A simple point of sale for neighborhood stores with inventory and daily sales.',
            'category' => 'Desktop App',
        ]);

        Project::create([
            'title' => 'School Attendance System',
            'description' => 'QR-based attendance logging with reports for teachers and advisers.',
            'category' => 'Web App',
        ]);

        Project::create([
            'title' => 'Salon POS',
            'description' => 'Appointments, services, and sales tracking for small salons.',
            'category' => 'Desktop App',
        ]);

        Project::create([
            'title' => 'CakeShop POS',
            'description' => 'Orders, custom cake requests, and pickup schedules for a bakery.',
            'category' => 'Desktop App',
        ]);

        Project::create([
            'title' => 'PrintShop POS Pro',
            'description' => 'Electron and Vue point of sale for Philippine print shops and business centers.',
            'category' => 'Desktop App',
        ]);

        // 4. One sample message for the Inbox
        Message::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'message' => 'Hi Nathaniel! I saw your POS projects. Are you open for a small website project?',
        ]);
    }
}
