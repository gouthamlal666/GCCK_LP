<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Create the first admin account from ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env, then run php artisan db:seed again.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => config('admin.name'), 'password' => $password, 'email_verified_at' => now()],
        );

        $this->command?->info("Admin account ready: {$email}");
    }
}
