<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default admin account.
     *
     * Credentials can be overridden via .env (ADMIN_EMAIL / ADMIN_PASSWORD).
     * The default password MUST be changed after first login in production.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@tutorsaathi.test');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'TutorSaathi Admin',
                'role' => UserRole::Admin,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe@123')),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
