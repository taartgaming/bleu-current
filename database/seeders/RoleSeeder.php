<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['id' => Role::ADMIN, 'name' => 'admin'],
            ['id' => Role::SUPPORTER, 'name' => 'supporter'],
        ]);
    }
}
