<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        $cashierPassword = env('SEED_CASHIER_PASSWORD');

        if (! $adminPassword || ! $cashierPassword) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD and SEED_CASHIER_PASSWORD in .env before seeding.');
        }

        User::create([
            'name' => 'Admin',
            'email' => 'admin@mawlana.com',
            'password' => Hash::make($adminPassword),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'كاشير',
            'email' => 'cashier@mawlana.com',
            'password' => Hash::make($cashierPassword),
            'role' => 'cashier',
        ]);
    }
}
