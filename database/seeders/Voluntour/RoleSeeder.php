<?php

namespace Database\Seeders\Voluntour;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['user', 'mother', 'volunteer', 'volunteer_guide', 'partner', 'moderator', 'admin'] as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
