<?php

namespace Database\Seeders\Voluntour;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('roles')->pluck('id', 'name');

        $users = [
            ['name' => 'Admin Voluntour', 'email' => 'admin@voluntour.test', 'role' => 'admin'],
            ['name' => 'Айдана Модератор', 'email' => 'moderator@voluntour.test', 'role' => 'moderator'],
            ['name' => 'Айнур Тулеген', 'email' => 'ainur@voluntour.test', 'role' => 'volunteer'],
            ['name' => 'Ерлан Гид', 'email' => 'guide@voluntour.test', 'role' => 'volunteer_guide'],
            ['name' => 'Мадина Батыр Ана', 'email' => 'madina@voluntour.test', 'role' => 'mother'],
            ['name' => 'Turkestan Travel', 'email' => 'partner@voluntour.test', 'role' => 'partner'],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role_id' => $roles[$user['role']] ?? null,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
