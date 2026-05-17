<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PosSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@pos.test'],
            [
                'name' => 'POS Admin',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'cashier@pos.test'],
            [
                'name' => 'POS Cashier',
                'role' => 'cashier',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
    }
}
