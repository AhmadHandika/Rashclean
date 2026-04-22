<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // ── Super Admin ──────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_SUPER_ADMIN,
            ]
        );

        // ── Admin ────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_ADMIN,
            ]
        );

        // ── Customer ─────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name'     => 'Customer',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_CUSTOMER,
            ]
        );
    }
}