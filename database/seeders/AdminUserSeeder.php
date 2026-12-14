<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Admin account for local development. Log in with username "admin" and password "admin".
     * Change this password before going live.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email' => 'admin@bluecurrent.local',
                'password' => 'admin',
                'role_id' => Role::ADMIN,
                'email_verified_at' => now(),
            ],
        );
    }
}
